<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\BatchSchedule;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\Faculty;
use App\Models\GoogleMeetLink;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use App\Models\TuitionSubjectSchedule;
use App\Models\User;
use App\Services\StudentMonthlySummaryService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StudentDashboardMonthlySummaryTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_student_monthly_summary_and_dashboard_render_accurately(): void
    {
        // Freeze time to Wednesday, 2026-12-09
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0));

        $facultyUser = User::create([
            'name'     => 'Prof. Euler',
            'email'    => 'euler@radiclestudy.test',
            'password' => bcrypt('password123'),
            'usertype' => 'faculty',
            'status'   => 'active',
        ]);

        $faculty = Faculty::create([
            'user_id'         => $facultyUser->id,
            'faculty_code'    => 'FAC-DASH-01',
            'phone'           => '9876500099',
            'curriculum'      => 'CBSE',
            'grade'           => '10',
            'subjects'        => 'Mathematics, Physics',
            'available_slots' => [],
            'status'          => 'active',
        ]);

        $student = StudentDetail::create([
            'enrollment_number' => 'RSENR-9990001',
            'student_name'      => 'Ananya Rao',
            'parent_name'       => 'Mr. Rao',
            'phone_number'      => '9876543211',
            'email'             => 'ananya@radiclestudy.test',
            'status'            => 'active',
        ]);

        $studentUser = $student->studentAuth->user;

        // 1. 1-on-1 Subject: Mondays & Wednesdays in Dec 2026 (2 hrs each)
        // Dec 2026 Mondays: 7, 14, 21, 28 (4 days)
        // Dec 2026 Wednesdays: 2, 9, 16, 23, 30 (5 days)
        // Joined 2026-12-01 -> 9 regular sessions * 2h = 18.0 regular hours
        $oneToOne = TuitionSubject::create([
            'student_detail_id' => $student->id,
            'faculty_id'        => $faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'course_type'       => '1-on-1',
            'subjects'          => 'Mathematics',
            'hourly_fee'        => 500.00,
            'monthly_fee'       => 0.00,
            'joined_date'       => '2026-12-01',
            'status'            => 'active',
            'schedules'         => [
                ['day' => 'Monday', 'time_slot' => '16:00 - 18:00', 'start_time' => '16:00', 'end_time' => '18:00'],
                ['day' => 'Wednesday', 'time_slot' => '16:00 - 18:00', 'start_time' => '16:00', 'end_time' => '18:00'],
            ],
        ]);
        TuitionSubjectSchedule::create([
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Monday',
            'time_slot'          => '16:00 - 18:00',
            'start_time'         => '16:00',
            'end_time'           => '18:00',
        ]);
        TuitionSubjectSchedule::create([
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Wednesday',
            'time_slot'          => '16:00 - 18:00',
            'start_time'         => '16:00',
            'end_time'           => '18:00',
        ]);

        // 2. Batch Subject: Fridays in Dec 2026 (1 hr each: Dec 4, 11, 18, 25 = 4 sessions * 1h = 4.0 regular hours)
        $batch = Batch::create([
            'batch_code'   => 'BAT-PHY-01',
            'batch_name'   => 'Physics Grade 10',
            'start_date'   => '2026-12-01',
            'curriculum'   => 'CBSE',
            'grade'        => '10',
            'subject'      => 'Physics',
            'faculty_id'   => $faculty->id,
            'max_students' => 10,
            'status'       => 'open',
            'schedules'    => [
                ['day' => 'Friday', 'time_slot' => '18:00 - 19:00', 'start_time' => '18:00', 'end_time' => '19:00'],
            ],
        ]);
        BatchSchedule::create([
            'batch_id'   => $batch->id,
            'day'        => 'Friday',
            'time_slot'  => '18:00 - 19:00',
            'start_time' => '18:00',
            'end_time'   => '19:00',
        ]);

        $batchTuition = TuitionSubject::create([
            'student_detail_id' => $student->id,
            'faculty_id'        => $faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'course_type'       => 'Batch',
            'subjects'          => 'Physics',
            'hourly_fee'        => 300.00,
            'monthly_fee'       => 0.00,
            'joined_date'       => '2026-12-01',
            'status'            => 'active',
        ]);
        DB::table('batch_students')->insert([
            'batch_id'           => $batch->id,
            'student_detail_id'  => $student->id,
            'tuition_subject_id' => $batchTuition->id,
            'assigned_date'      => '2026-12-01',
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        // Sessions up to Dec 9:
        // Dec 2 (Wed, 2h, 1-on-1) -> Present
        $s1 = DailyClassSession::create([
            'session_date'       => '2026-12-02',
            'faculty_id'         => $faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Wednesday',
            'time_slot'          => '16:00 - 18:00',
            'start_time'         => '16:00',
            'end_time'           => '18:00',
            'subject'            => 'Mathematics',
            'status'             => 'completed',
            'attendance_taken'   => true,
        ]);
        DailyClassSessionStudent::create([
            'daily_class_session_id' => $s1->id,
            'student_detail_id'      => $student->id,
            'attendance_status'      => 'present',
        ]);

        // Dec 4 (Fri, 1h, Batch) -> Late (counts as attended)
        $s2 = DailyClassSession::create([
            'session_date'     => '2026-12-04',
            'faculty_id'       => $faculty->id,
            'class_type'       => 'batch',
            'batch_id'         => $batch->id,
            'day'              => 'Friday',
            'time_slot'        => '18:00 - 19:00',
            'start_time'       => '18:00',
            'end_time'         => '19:00',
            'subject'          => 'Physics',
            'status'           => 'completed',
            'attendance_taken' => true,
        ]);
        DailyClassSessionStudent::create([
            'daily_class_session_id' => $s2->id,
            'student_detail_id'      => $student->id,
            'attendance_status'      => 'late',
        ]);

        // Dec 7 (Mon, 2h, 1-on-1) -> Absent
        $s3 = DailyClassSession::create([
            'session_date'       => '2026-12-07',
            'faculty_id'         => $faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Monday',
            'time_slot'          => '16:00 - 18:00',
            'start_time'         => '16:00',
            'end_time'           => '18:00',
            'subject'            => 'Mathematics',
            'status'             => 'completed',
            'attendance_taken'   => true,
        ]);
        DailyClassSessionStudent::create([
            'daily_class_session_id' => $s3->id,
            'student_detail_id'      => $student->id,
            'attendance_status'      => 'absent',
        ]);

        // Dec 9 (Wed, 2h, 1-on-1, today) -> Synced upcoming
        DailyClassSession::create([
            'session_date'       => '2026-12-09',
            'faculty_id'         => $faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Wednesday',
            'time_slot'          => '16:00 - 18:00',
            'start_time'         => '16:00',
            'end_time'           => '18:00',
            'subject'            => 'Mathematics',
            'status'             => 'available',
            'attendance_taken'   => false,
        ]);

        // Extra Hour Session on Dec 12 (Sat, 1.5h, upcoming)
        DailyClassSession::create([
            'session_date'       => '2026-12-12',
            'faculty_id'         => $faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Saturday',
            'time_slot'          => '10:00 - 11:30',
            'start_time'         => '10:00',
            'end_time'           => '11:30',
            'subject'            => 'Mathematics',
            'status'             => 'available',
            'is_extra_hour'      => true,
            'attendance_taken'   => false,
        ]);

        // Dec 14 (Mon, 2h, 1-on-1) -> Cancelled
        DailyClassSession::create([
            'session_date'       => '2026-12-14',
            'faculty_id'         => $faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $oneToOne->id,
            'day'                => 'Monday',
            'time_slot'          => '16:00 - 18:00',
            'start_time'         => '16:00',
            'end_time'           => '18:00',
            'subject'            => 'Mathematics',
            'status'             => 'cancelled',
            'attendance_taken'   => false,
        ]);

        // Verify summary totals:
        // Regular: Math (9*2 = 18h) + Physics (4*1 = 4h) = 22.0h, 13 classes
        // Extra: Sat Dec 12 (1.5h, 1 class) -> Total = 23.5h, 14 classes
        // Attended: Dec 2 (2h present) + Dec 4 (1h late) = 2 classes, 3.0h
        // Absent: Dec 7 (2h) = 1 class, 2.0h
        // Cancelled: Dec 14 (2h) = 1 class, 2.0h
        // Upcoming: Math (Dec 9, 16, 21, 23, 28, 30 = 6*2=12h) + Physics (Dec 11, 18, 25 = 3*1=3h) + Extra (Dec 12 = 1.5h) = 10 classes, 16.5h
        $summary = app(StudentMonthlySummaryService::class)->getSummary($student, '2026-12');

        $this->assertEquals(23.5, $summary['hours']['total_hours']);
        $this->assertEquals(22.0, $summary['hours']['regular_hours']);
        $this->assertEquals(1.5, $summary['hours']['extra_hours']);
        $this->assertEquals(3.0, $summary['hours']['attended_hours']);
        $this->assertEquals(16.5, $summary['hours']['upcoming_hours']);
        $this->assertEquals(2.0, $summary['hours']['absent_hours']);
        $this->assertEquals(2.0, $summary['hours']['cancelled_hours']);

        $this->assertEquals(14, $summary['counts']['total_classes']);
        $this->assertEquals(2, $summary['counts']['attended_count']);
        $this->assertEquals(1, $summary['counts']['present_count']);
        $this->assertEquals(1, $summary['counts']['late_count']);
        $this->assertEquals(1, $summary['counts']['absent_count']);
        $this->assertEquals(10, $summary['counts']['upcoming_count']);
        $this->assertEquals(1, $summary['counts']['cancelled_count']);
        $this->assertEquals(1, $summary['counts']['extra_hour_count']);
        $this->assertEquals(66.7, $summary['counts']['attendance_rate']);
        $this->assertCount(2, $summary['subjects']);
        $this->assertCount(6, $summary['upcoming_list']);

        // Verify authenticated student dashboard page renders cleanly
        $response = $this->actingAs($studentUser)->get(route('student.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Monthly Class & Hours Overview', false);
        $response->assertSee('23.5', false);
        $response->assertSee('December 2026', false);
        $response->assertSee('Mathematics', false);
        $response->assertSee('Physics', false);
        $response->assertDontSee('Recent Fee Payments & Invoices', false);
        $response->assertDontSee('Student Portal Hub', false);
        $response->assertDontSee('remaining in December 2026', false);
    }

    public function test_student_dashboard_handles_empty_student_gracefully(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0));

        $student = StudentDetail::create([
            'enrollment_number' => 'RSENR-9990002',
            'student_name'      => 'Empty Student',
            'parent_name'       => 'Parent',
            'phone_number'      => '9876543212',
            'email'             => 'empty@radiclestudy.test',
            'status'            => 'active',
        ]);

        $response = $this->actingAs($student->studentAuth->user)->get(route('student.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('No Hours Scheduled', false);
        $response->assertSee('No remaining sessions in December 2026', false);
        $response->assertDontSee('Recent Fee Payments & Invoices', false);
        $response->assertDontSee('Student Portal Hub', false);
    }

    public function test_student_meetings_list_view_renders_cleanly(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 9, 10, 0, 0));

        $facultyUser = User::create([
            'name'     => 'Prof. Gauss',
            'email'    => 'gauss@radiclestudy.test',
            'password' => bcrypt('password123'),
            'usertype' => 'faculty',
            'status'   => 'active',
        ]);

        $faculty = Faculty::create([
            'user_id'         => $facultyUser->id,
            'faculty_code'    => 'FAC-MEET-01',
            'phone'           => '9876500088',
            'curriculum'      => 'CBSE',
            'grade'           => '10',
            'subjects'        => 'Mathematics',
            'available_slots' => [],
            'status'          => 'active',
        ]);

        $student = StudentDetail::create([
            'enrollment_number' => 'RSENR-9990003',
            'student_name'      => 'Meera Nair',
            'parent_name'       => 'Mr. Nair',
            'phone_number'      => '9876543213',
            'email'             => 'meera@radiclestudy.test',
            'status'            => 'active',
        ]);

        $ts = TuitionSubject::create([
            'student_detail_id' => $student->id,
            'faculty_id'        => $faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'course_type'       => '1-on-1',
            'subjects'          => 'Mathematics',
            'joined_date'       => '2026-12-01',
            'status'            => 'active',
            'schedules'         => [
                ['day' => 'Monday', 'time_slot' => '16:00 - 17:00', 'start_time' => '16:00', 'end_time' => '17:00'],
            ],
        ]);

        GoogleMeetLink::create([
            'meeting_type'       => 'one_to_one',
            'meet_code'          => 'abc-defg-hij',
            'meet_link'          => 'https://meet.google.com/abc-defg-hij',
            'is_real'            => true,
            'faculty_id'         => $faculty->id,
            'student_detail_id'  => $student->id,
            'tuition_subject_id' => $ts->id,
            'subject'            => 'Mathematics',
            'curriculum'         => 'CBSE',
            'grade'              => '10',
            'validity_months'    => 6,
            'valid_from'         => now(),
            'valid_until'        => now()->addMonths(6),
            'status'             => 'active',
        ]);

        $response = $this->actingAs($student->studentAuth->user)->get(route('student.meetings.index'));
        $response->assertStatus(200);
        $response->assertSee('classroomsTable', false);
        $response->assertSee('Mathematics', false);
        $response->assertSee('abc-defg-hij', false);
        $response->assertSee('Join Class', false);

        $tuitionsResponse = $this->actingAs($student->studentAuth->user)->get(route('student.tuitions'));
        $tuitionsResponse->assertStatus(200);
        $tuitionsResponse->assertSee('tuitionsTable', false);
        $tuitionsResponse->assertSee('Mathematics', false);
        $tuitionsResponse->assertSee('abc-defg-hij', false);
        $tuitionsResponse->assertSee('Join Class', false);
    }
}
