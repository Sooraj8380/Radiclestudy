<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\BatchSchedule;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\ExtraHourAssignment;
use App\Models\Faculty;
use App\Models\StudentAuth;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use App\Models\TuitionSubjectSchedule;
use App\Models\User;
use App\Services\ClassRescheduleService;
use App\Services\Msg91WhatsAppService;
use App\Services\TuitionBillingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Tests\TestCase;

class AutomatedAcademyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $facultyUser;
    protected Faculty $faculty;
    protected StudentDetail $student;
    protected User $studentUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Register MySQL DATE_FORMAT compatibility for SQLite in-memory tests
        $pdo = DB::connection()->getPdo();
        if ($pdo->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'sqlite') {
            $pdo->sqliteCreateFunction('DATE_FORMAT', function ($date, $format) {
                if (!$date) {
                    return null;
                }
                $phpFormat = str_replace(['%Y', '%m', '%d'], ['Y', 'm', 'd'], $format);
                return Carbon::parse($date)->format($phpFormat);
            }, 2);
        }

        // Mock external WhatsApp notifications so tests run fast and offline
        $waMock = Mockery::mock(Msg91WhatsAppService::class);
        $waMock->shouldReceive('sendFacultyUnavailableUpdate')->andReturn(['success' => true]);
        $waMock->shouldReceive('sendMeetingCancelledNotification')->andReturn(['success' => true]);
        $waMock->shouldReceive('sendStudent3HourReminder')->andReturn(['success' => true]);
        $waMock->shouldReceive('sendFaculty3HourReminder')->andReturn(['success' => true]);
        $waMock->shouldReceive('sendStudentUnavailableUpdateToFaculty')->andReturn(['success' => true]);
        $this->app->instance(Msg91WhatsAppService::class, $waMock);

        // Seed core actors: Admin, Faculty, Student
        $this->adminUser = User::create([
            'name'     => 'Test Admin',
            'email'    => 'admin@radicle.test',
            'password' => Hash::make('password'),
            'usertype' => 'admin',
        ]);

        $this->facultyUser = User::create([
            'name'     => 'Prof. Alan Turing',
            'email'    => 'faculty@radicle.test',
            'password' => Hash::make('password'),
            'usertype' => 'faculty',
        ]);

        $this->faculty = Faculty::create([
            'user_id'         => $this->facultyUser->id,
            'faculty_code'    => 'FAC-0001',
            'phone'           => '9876543210',
            'address'         => '123 Academy Lane',
            'country'         => 'India',
            'timezone'        => 'Asia/Kolkata',
            'qualification'   => 'M.Sc Mathematics',
            'curriculums'     => ['CBSE'],
            'grades'          => ['Grade 10'],
            'subjects'        => ['Mathematics'],
            'experience'      => '5 Years',
            'status'          => 'active',
            'available_slots' => [],
        ]);

        $this->student = StudentDetail::create([
            'student_name'  => 'Ada Lovelace',
            'parent_name'   => 'Lord Byron',
            'phone_number'  => '9123456780',
            'email'         => 'student@radicle.test',
            'country'       => 'India',
            'timezone'      => 'Asia/Kolkata',
            'status'        => 'active',
        ]);

        $studentAuth = StudentAuth::where('student_detail_id', $this->student->id)->firstOrFail();
        $this->studentUser = User::findOrFail($studentAuth->user_id);
    }

    /**
     * Helper to create a 1-on-1 TuitionSubject with 2 classes/week (Monday & Wednesday 10:00 - 11:00).
     */
    protected function createTwoClassesPerWeekSubject(
        string $joinedDate,
        float $hourlyFee = 500.00,
        string $status = 'active',
        ?string $droppedDate = null,
        ?string $completedDate = null
    ): TuitionSubject {
        $ts = TuitionSubject::create([
            'student_detail_id' => $this->student->id,
            'faculty_id'        => $this->faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => 'Grade 10',
            'course_type'       => '1-on-1 Tuition',
            'subjects'          => 'Mathematics',
            'hourly_fee'        => $hourlyFee,
            'monthly_fee'       => 0,
            'days'              => ['Monday', 'Wednesday'],
            'time_slots'        => ['10:00 - 11:00'],
            'schedules'         => [
                ['day' => 'Monday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
                ['day' => 'Wednesday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
            ],
            'joined_date'    => $joinedDate,
            'status'         => $status,
            'dropped_date'   => $droppedDate,
            'completed_date' => $completedDate,
        ]);

        TuitionSubjectSchedule::create([
            'tuition_subject_id' => $ts->id,
            'day'                => 'Monday',
            'time_slot'          => '10:00 - 11:00',
            'start_time'         => '10:00',
            'end_time'           => '11:00',
        ]);

        TuitionSubjectSchedule::create([
            'tuition_subject_id' => $ts->id,
            'day'                => 'Wednesday',
            'time_slot'          => '10:00 - 11:00',
            'start_time'         => '10:00',
            'end_time'           => '11:00',
        ]);

        return $ts;
    }

    /**
     * Flow A: Staff Availability Assignment & Conflict Guards (Admin + Faculty Panels).
     */
    public function test_flow_a_staff_availability_and_conflict_guards(): void
    {
        // A1: Faculty toggles slots available
        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.schedule.availability.toggle'), [
                'slot_key' => 'Friday_14:00 - 15:00',
                'status'   => 'available',
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'status' => 'available']);

        // Admin also toggles a slot for this faculty
        $this->actingAs($this->adminUser)
            ->postJson(route('admin.faculty.availability.toggle', $this->faculty->id), [
                'slot_key' => 'Saturday_11:00 - 12:00',
                'status'   => 'available',
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'status' => 'available']);

        $this->faculty->refresh();
        $this->assertContains('Friday_14:00 - 15:00', $this->faculty->available_slots);
        $this->assertContains('Saturday_11:00 - 12:00', $this->faculty->available_slots);

        // A2: Conflict guard — assign a 2-classes/week subject on Monday & Wednesday 10:00 - 11:00
        $this->createTwoClassesPerWeekSubject(Carbon::now()->startOfMonth()->toDateString());

        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.schedule.availability.toggle'), [
                'slot_key' => 'Monday_10:00 - 11:00',
                'status'   => 'available',
            ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // A3: Bulk availability update by faculty
        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.schedule.availability.bulk'), [
                'action' => 'set_slots',
                'slots'  => ['Friday_14:00 - 15:00', 'Saturday_11:00 - 12:00', 'Thursday_16:00 - 17:00'],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->faculty->refresh();
        $this->assertCount(3, $this->faculty->available_slots);
    }

    /**
     * Flow B & D1-D3: 2 Classes/Week Registration, Proration, Extra Hours Fee Addition, and Cancelled Non-Deduction.
     */
    public function test_flow_b_and_d_student_fee_calculation_with_two_classes_per_week_extra_hours_and_cancellations(): void
    {
        // Use a deterministic month: November 2026 (Nov 1 is Sunday; Mondays: 2,9,16,23,30 = 5; Wednesdays: 4,11,18,25 = 4 -> Total 9 classes)
        $billingMonth = 'November 2026';
        $ts = $this->createTwoClassesPerWeekSubject('2026-11-01', 500.00);

        $billingService = app(TuitionBillingService::class);
        $result = $billingService->calculateStudentBilling($this->student, $billingMonth);

        $this->assertEquals(9, $result['total_classes']);
        $this->assertEquals(9.0, $result['total_hours']);
        $this->assertEquals(4500.00, $result['total_payable']); // 9 hrs * 500 = 4500

        // D3: Cancel one regular Monday session -> Student fee MUST NOT be reduced
        $cancelledRegular = DailyClassSession::create([
            'session_date'       => '2026-11-02',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Monday',
            'time_slot'          => '10:00 - 11:00',
            'start_time'         => '10:00',
            'end_time'           => '11:00',
            'subject'            => 'Mathematics',
            'status'             => 'cancelled',
            'reason'             => 'Faculty unavailable',
        ]);

        $afterCancel = $billingService->calculateStudentBilling($this->student, $billingMonth);
        $this->assertEquals(4500.00, $afterCancel['total_payable'], 'Cancelled regular class must not reduce student fee.');

        // D2: Add 2 Extra Hour sessions (1 hr each, non-cancelled) in November 2026 -> +1000 => 5500
        DailyClassSession::create([
            'session_date'       => '2026-11-06',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Friday',
            'time_slot'          => '14:00 - 15:00',
            'start_time'         => '14:00',
            'end_time'           => '15:00',
            'subject'            => 'Mathematics (Extra Hour)',
            'status'             => 'available',
            'is_extra_hour'      => true,
        ]);

        DailyClassSession::create([
            'session_date'       => '2026-11-13',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Friday',
            'time_slot'          => '14:00 - 15:00',
            'start_time'         => '14:00',
            'end_time'           => '15:00',
            'subject'            => 'Mathematics (Extra Hour)',
            'status'             => 'completed',
            'is_extra_hour'      => true,
            'attendance_taken'   => true,
        ]);

        // Add a cancelled extra hour session -> should NOT be billed
        DailyClassSession::create([
            'session_date'       => '2026-11-20',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Friday',
            'time_slot'          => '14:00 - 15:00',
            'start_time'         => '14:00',
            'end_time'           => '15:00',
            'subject'            => 'Mathematics (Extra Hour)',
            'status'             => 'cancelled',
            'is_extra_hour'      => true,
        ]);

        $withExtra = $billingService->calculateStudentBilling($this->student, $billingMonth);
        // Same-month extra hours are NOT billed in November; they carry forward separately to December
        $this->assertEquals(9, $withExtra['total_classes']);
        $this->assertEquals(9.0, $withExtra['total_hours']);
        $this->assertEquals(4500.00, $withExtra['total_payable']);

        // December 2026 advance billing (Dec 1 is Tuesday -> Mondays: 7,14,21,28 = 4; Wednesdays: 2,9,16,23,30 = 5 -> 9 regular + 2 carried-forward Nov extra = 11)
        $decBilling = $billingService->calculateStudentBilling($this->student, 'December 2026');
        $this->assertEquals(9, $decBilling['regular_classes']);
        $this->assertEquals(2, $decBilling['extra_classes']);
        $this->assertEquals(11, $decBilling['total_classes']);
        $this->assertEquals(11.0, $decBilling['total_hours']);
        $this->assertEquals(4500.00, $decBilling['regular_payable']);
        $this->assertEquals(1000.00, $decBilling['extra_payable']);
        $this->assertEquals(5500.00, $decBilling['total_payable']);
        $this->assertCount(1, $decBilling['previous_extra_hours']);
        $this->assertEquals('November 2026', $decBilling['previous_extra_hours'][0]['reference_month']);

        // Verify Admin Payments list, Admin Payments detail, and Student Fees view all match ₹4,500 for November
        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.index', ['payment_month' => $billingMonth]))
            ->assertOk()
            ->assertViewHas('students', function ($paginator) {
                $row = collect($paginator->items())->firstWhere('id', $this->student->id);
                return $row && (float) $row->expected_monthly_fee === 4500.00;
            });

        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.student', ['id' => $this->student->id, 'month' => $billingMonth]))
            ->assertOk()
            ->assertViewHas('billingData', fn($bd) => (float) $bd['total_payable'] === 4500.00);

        $this->actingAs($this->studentUser)
            ->get(route('student.fees', ['month' => $billingMonth]))
            ->assertOk()
            ->assertViewHas('billingData', fn($bd) => (float) $bd['total_payable'] === 4500.00);

        // B2 & B3: Mid-month joining (Nov 16 -> Mondays: 16,23,30 = 3; Wednesdays: 18,25 = 2 -> 5 classes) & dropped on Nov 23 (Mondays: 16,23 = 2; Wed: 18 = 1 -> 3 classes)
        $tsProrated = $this->createTwoClassesPerWeekSubject('2026-11-16', 500.00, 'dropped', '2026-11-23');
        $proratedCalc = $billingService->calculateSubjectHoursAndAmount(
            $tsProrated,
            Carbon::createFromFormat('F Y', $billingMonth)->startOfMonth(),
            Carbon::createFromFormat('F Y', $billingMonth)->endOfMonth()
        );
        $this->assertEquals(3, $proratedCalc['regular_classes']);
        $this->assertEquals(1500.00, $proratedCalc['amount']);
    }

    /**
     * Flow C & D4: Staff Attendance Marking & Staff Hours Worked Calculation (Admin + Faculty Panels).
     */
    public function test_flow_c_and_d4_staff_attendance_and_hours_worked_calculation(): void
    {
        $ts = $this->createTwoClassesPerWeekSubject(Carbon::now()->startOfMonth()->toDateString(), 500.00);

        $today = Carbon::today();
        $session1 = DailyClassSession::create([
            'session_date'       => $today->toDateString(),
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => $today->format('l'),
            'time_slot'          => '10:00 - 11:00',
            'start_time'         => '10:00',
            'end_time'           => '11:00',
            'subject'            => 'Mathematics',
            'status'             => 'available',
        ]);

        $session2 = DailyClassSession::create([
            'session_date'       => $today->toDateString(),
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => $today->format('l'),
            'time_slot'          => '14:00 - 15:00',
            'start_time'         => '14:00',
            'end_time'           => '15:00',
            'subject'            => 'Mathematics (Extra Hour)',
            'status'             => 'available',
            'is_extra_hour'      => true,
        ]);

        // Cancelled session without attendance should NOT count toward hours worked
        DailyClassSession::create([
            'session_date'       => $today->toDateString(),
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => $today->format('l'),
            'time_slot'          => '16:00 - 17:00',
            'start_time'         => '16:00',
            'end_time'           => '17:00',
            'subject'            => 'Mathematics',
            'status'             => 'cancelled',
        ]);

        // C1: Faculty marks attendance for session1 (regular) and session2 (extra)
        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.attendance.session.store', $session1->id), [
                'attendance'     => [$this->student->id => 'present'],
                'remarks'        => [$this->student->id => 'Good participation'],
                'topics_covered' => 'Quadratic Equations',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.attendance.session.store', $session2->id), [
                'attendance'     => [$this->student->id => 'late'],
                'topics_covered' => 'Extra Problem Solving',
            ])
            ->assertOk();

        // C2: Verify DB state
        $session1->refresh();
        $this->assertTrue($session1->attendance_taken);
        $this->assertEquals('completed', $session1->status);
        $this->assertDatabaseHas('daily_class_session_students', [
            'daily_class_session_id' => $session1->id,
            'student_detail_id'      => $this->student->id,
            'attendance_status'      => 'present',
        ]);

        // C3: Cross-panel visibility (Student & Admin Attendance)
        $this->actingAs($this->studentUser)
            ->get(route('student.attendance.index'))
            ->assertOk();

        $this->actingAs($this->adminUser)
            ->get(route('admin.attendance.index'))
            ->assertOk();

        // C4: Cross-faculty authorization guard
        $otherFacultyUser = User::create([
            'name'     => 'Other Faculty',
            'email'    => 'other@radicle.test',
            'password' => Hash::make('password'),
            'usertype' => 'faculty',
        ]);
        Faculty::create([
            'user_id'       => $otherFacultyUser->id,
            'faculty_code'  => 'FAC-0002',
            'phone'         => '9876543211',
            'address'       => 'Other Addr',
            'qualification' => 'B.Ed',
            'experience'    => '2 Years',
            'status'        => 'active',
        ]);
        $this->actingAs($otherFacultyUser)
            ->postJson(route('faculty.attendance.session.store', $session1->id), [
                'attendance' => [$this->student->id => 'absent'],
            ])
            ->assertNotFound();

        // D4: Verify Staff Hours Calculation on Faculty Timesheet & Admin Attendance Hours
        $this->actingAs($this->facultyUser)
            ->get(route('faculty.timesheet', ['preset' => 'all_time']))
            ->assertOk()
            ->assertViewHas('committedHours', 2.0)
            ->assertViewHas('totalConducted', 2)
            ->assertViewHas('regularHours', 1.0)
            ->assertViewHas('extraHours', 1.0)
            ->assertViewHas('totalHours', 2.0);

        $this->actingAs($this->adminUser)
            ->get(route('admin.faculty.attendance_hours', ['id' => $this->faculty->id, 'preset' => 'all_time']))
            ->assertOk()
            ->assertViewHas('committedHours', 2.0)
            ->assertViewHas('totalConducted', 2)
            ->assertViewHas('regularHours', 1.0)
            ->assertViewHas('extraHours', 1.0)
            ->assertViewHas('totalHours', 2.0);
    }

    /**
     * Flow E: Extra Hours Assignment (Once & Recurring), Guard Rails, and Cancellation.
     */
    public function test_flow_e_extra_hours_assignment_guards_and_cancellation(): void
    {
        $this->faculty->update([
            'available_slots' => ['Friday_14:00 - 15:00', 'Saturday_11:00 - 12:00'],
        ]);

        $ts = $this->createTwoClassesPerWeekSubject(Carbon::now()->startOfMonth()->toDateString(), 500.00);

        // E1: Assign one-off extra hour on Friday 14:00 - 15:00
        $this->actingAs($this->adminUser)
            ->post(route('admin.extra_hours.store', $ts->id), [
                'assignment_type' => 'once',
                'schedules'       => [
                    ['day' => 'Friday', 'time_slot' => '14:00 - 15:00'],
                ],
                'notes' => 'Exam prep extra hour',
            ])
            ->assertRedirect(route('admin.extra_hours.assign', $ts->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('extra_hour_assignments', [
            'tuition_subject_id' => $ts->id,
            'assignment_type'    => 'once',
            'total_hours'        => 1,
            'status'             => 'active',
        ]);

        $extraSession = DailyClassSession::where('tuition_subject_id', $ts->id)
            ->where('is_extra_hour', true)
            ->firstOrFail();

        // E3a: Reject faculty unavailable slot (Thursday 15:00 - 16:00 is not in available_slots)
        $this->actingAs($this->adminUser)
            ->post(route('admin.extra_hours.store', $ts->id), [
                'assignment_type' => 'once',
                'schedules'       => [
                    ['day' => 'Thursday', 'time_slot' => '15:00 - 16:00'],
                ],
            ])
            ->assertSessionHas('error');

        // E3b: Reject student recurring clash (Monday 10:00 - 11:00 already occupied)
        $this->actingAs($this->adminUser)
            ->post(route('admin.extra_hours.store', $ts->id), [
                'assignment_type' => 'once',
                'schedules'       => [
                    ['day' => 'Monday', 'time_slot' => '10:00 - 11:00'],
                ],
            ])
            ->assertSessionHas('error');

        // E2: Recurring extra hour on Saturday 11:00 - 12:00 creates 12-week rolling sessions
        $this->actingAs($this->adminUser)
            ->post(route('admin.extra_hours.store', $ts->id), [
                'assignment_type' => 'recurring',
                'schedules'       => [
                    ['day' => 'Saturday', 'time_slot' => '11:00 - 12:00'],
                ],
            ])
            ->assertRedirect(route('admin.extra_hours.assign', $ts->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('extra_hour_assignments', [
            'tuition_subject_id' => $ts->id,
            'assignment_type'    => 'recurring',
            'total_hours'        => 12,
            'status'             => 'active',
        ]);

        // E4: Admin cancels the one-off extra hour session -> assignment marks cancelled
        $this->actingAs($this->adminUser)
            ->post(route('admin.extra_hours.cancel_session', $extraSession->id))
            ->assertSessionHas('success');

        $extraSession->refresh();
        $this->assertEquals('cancelled', $extraSession->status);
        $this->assertEquals('cancelled', $extraSession->extraHourAssignment->fresh()->status);

        // E3c: Guard rejects batch-assigned tuition subject
        $batch = Batch::create([
            'batch_code'   => 'BATCH-01',
            'batch_name'   => 'Grade 10 Math Batch',
            'faculty_id'   => $this->faculty->id,
            'curriculum'   => 'CBSE',
            'grade'        => 'Grade 10',
            'subject'      => 'Mathematics',
            'start_date'   => Carbon::today()->toDateString(),
            'status'       => 'open',
            'max_students' => 10,
        ]);
        $batchTs = TuitionSubject::create([
            'student_detail_id' => $this->student->id,
            'faculty_id'        => $this->faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => 'Grade 10',
            'course_type'       => 'Batch',
            'subjects'          => 'Science',
            'status'            => 'active',
        ]);
        $batchTs->batches()->attach($batch->id, [
            'student_detail_id' => $this->student->id,
            'assigned_date'     => Carbon::today()->toDateString(),
        ]);

        $this->actingAs($this->adminUser)
            ->post(route('admin.extra_hours.store', $batchTs->id), [
                'assignment_type' => 'once',
                'schedules'       => [['day' => 'Friday', 'time_slot' => '14:00 - 15:00']],
            ])
            ->assertRedirect(route('admin.extra_hours.index'))
            ->assertSessionHas('error');
    }

    /**
     * Flow F: Class Cancellation (by Student & by Faculty) and Reassignment / Rescheduling Lifecycle.
     */
    public function test_flow_f_class_cancellation_by_student_and_faculty_and_rescheduling(): void
    {
        $this->faculty->update([
            'available_slots' => ['Friday_14:00 - 15:00', 'Monday_10:00 - 11:00'],
        ]);

        $ts = $this->createTwoClassesPerWeekSubject(Carbon::now()->startOfMonth()->toDateString(), 500.00);

        $nextMonday = Carbon::now()->next(Carbon::MONDAY);
        $nextFriday = $nextMonday->copy()->next(Carbon::FRIDAY);

        $session = DailyClassSession::create([
            'session_date'       => $nextMonday->toDateString(),
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Monday',
            'time_slot'          => '10:00 - 11:00',
            'start_time'         => '10:00',
            'end_time'           => '11:00',
            'subject'            => 'Mathematics',
            'status'             => 'available',
        ]);

        // F1: Student marks themselves unavailable (Student Cancellation)
        $this->actingAs($this->studentUser)
            ->patchJson(route('student.daily_classes.status', $session->id), [
                'status' => 'unavailable',
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'status' => 'unavailable']);

        $this->assertDatabaseHas('daily_class_session_students', [
            'daily_class_session_id' => $session->id,
            'student_detail_id'      => $this->student->id,
            'status'                 => 'unavailable',
        ]);

        // F2: Faculty cancels the class session
        $this->actingAs($this->facultyUser)
            ->patchJson(route('faculty.daily_classes.status', $session->id), [
                'status'        => 'cancelled',
                'reason'        => 'Student unavailable — will reschedule',
                'send_whatsapp' => false,
            ])
            ->assertOk()
            ->assertJson(['success' => true, 'status' => 'cancelled']);

        // Visible in Cancelled Classes across Admin, Faculty, and Student panels
        $this->actingAs($this->adminUser)->get(route('admin.cancelled_classes.index'))->assertOk();
        $this->actingAs($this->facultyUser)->get(route('faculty.cancelled_classes.index'))->assertOk();
        $this->actingAs($this->studentUser)->get(route('student.cancelled_classes.index'))->assertOk();

        // F3a: Attempt reschedule to an unavailable slot (Thursday 15:00 - 16:00) -> rejected
        $nextThursday = $nextMonday->copy()->next(Carbon::THURSDAY);
        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.cancelled_classes.reschedule', $session->id), [
                'target_date' => $nextThursday->toDateString(),
                'time_slot'   => '15:00 - 16:00',
                'reason'      => 'Invalid slot test',
            ])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        // F3b: Reschedule to mutually available slot (Friday 14:00 - 15:00) -> succeeds
        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.cancelled_classes.reschedule', $session->id), [
                'target_date' => $nextFriday->toDateString(),
                'time_slot'   => '14:00 - 15:00',
                'reason'      => 'Makeup session on Friday',
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $session->refresh();
        $this->assertEquals('cancelled', $session->status);
        $this->assertNotNull($session->rescheduled_to_session_id);

        $makeupSession = DailyClassSession::findOrFail($session->rescheduled_to_session_id);
        $this->assertEquals('available', $makeupSession->status);
        $this->assertTrue($makeupSession->is_rescheduled);
        $this->assertEquals($session->id, $makeupSession->rescheduled_from_session_id);
        $this->assertEquals('rescheduled_upcoming', $session->reschedule_stage);

        // F4: Faculty marks attendance on makeup session -> lifecycle moves to completed_after_reschedule
        $this->actingAs($this->facultyUser)
            ->postJson(route('faculty.attendance.session.store', $makeupSession->id), [
                'attendance'     => [$this->student->id => 'present'],
                'topics_covered' => 'Makeup Calculus Review',
            ])
            ->assertOk();

        $this->assertEquals('completed_after_reschedule', $session->fresh()->reschedule_stage);

        // F5: Restore an un-rescheduled cancelled session
        $otherCancelled = DailyClassSession::create([
            'session_date'       => $nextMonday->copy()->addWeek()->toDateString(),
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Monday',
            'time_slot'          => '10:00 - 11:00',
            'start_time'         => '10:00',
            'end_time'           => '11:00',
            'subject'            => 'Mathematics',
            'status'             => 'cancelled',
        ]);

        $this->actingAs($this->adminUser)
            ->post(route('admin.cancelled_classes.restore', $otherCancelled->id))
            ->assertSessionHas('success');

        $this->assertEquals('available', $otherCancelled->fresh()->status);
    }
}
