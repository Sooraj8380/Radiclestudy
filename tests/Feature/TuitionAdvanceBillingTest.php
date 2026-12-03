<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\DailyClassSession;
use App\Models\Faculty;
use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Models\TuitionSubject;
use App\Models\User;
use App\Services\TuitionBillingService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TuitionAdvanceBillingTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Faculty $faculty;
    protected StudentDetail $student;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.razorpay.key'             => 'rzp_test_key',
            'services.razorpay.secret'          => 'rzp_test_secret',
            'services.msg91.auth_key'           => 'msg91_test_auth',
            'services.msg91.integrated_number'  => '919900000000',
            'services.msg91.whatsapp_namespace' => 'test_ns',
        ]);

        $this->adminUser = User::create([
            'name'     => 'Admin',
            'email'    => 'billing-admin@radiclestudy.test',
            'password' => bcrypt('password123'),
            'usertype' => 'admin',
            'status'   => 'active',
        ]);

        $facultyUser = User::create([
            'name'     => 'Prof. Billing',
            'email'    => 'billing-faculty@radiclestudy.test',
            'password' => bcrypt('password123'),
            'usertype' => 'faculty',
            'status'   => 'active',
        ]);

        $this->faculty = Faculty::create([
            'user_id'         => $facultyUser->id,
            'faculty_code'    => 'FAC-BILL-01',
            'phone'           => '9876500001',
            'curriculum'      => 'CBSE',
            'grade'           => '10',
            'subjects'        => 'Mathematics',
            'available_slots' => [],
            'status'          => 'active',
        ]);

        $this->student = StudentDetail::create([
            'enrollment_number' => 'RS-BILL-0001',
            'student_name'      => 'Aarav Sharma',
            'parent_name'       => 'Mr. Sharma',
            'phone_number'      => '9876543210',
            'email'             => 'aarav@radiclestudy.test',
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'status'            => 'active',
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    protected function createDailyTwoHourSubject(string $joinedDate, float $hourlyRate = 500.00): TuitionSubject
    {
        // Every day 10:00 - 12:00 (2 hrs/day) -> Jan 15-31 = 17*2=34h, Feb 2027 (28 days) = 28*2=56h
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $schedules = array_map(fn($d) => [
            'day'        => $d,
            'time_slot'  => '10:00 - 12:00',
            'start_time' => '10:00',
            'end_time'   => '12:00',
        ], $days);

        $ts = TuitionSubject::create([
            'student_detail_id' => $this->student->id,
            'faculty_id'        => $this->faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'course_type'       => '1-on-1',
            'subjects'          => 'Mathematics',
            'hourly_fee'        => $hourlyRate,
            'monthly_fee'       => 0.00,
            'days'              => $days,
            'time_slots'        => ['10:00 - 12:00'],
            'schedules'         => $schedules,
            'joined_date'       => $joinedDate,
            'status'            => 'active',
        ]);

        foreach ($schedules as $s) {
            $ts->tuitionSchedules()->create([
                'faculty_id' => $this->faculty->id,
                'day'        => $s['day'],
                'start_time' => $s['start_time'],
                'end_time'   => $s['end_time'],
                'time_slot'  => $s['time_slot'],
            ]);
        }

        return $ts;
    }

    public function test_registration_invoice_and_separate_carry_forward_extra_hours(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/payment_links' => Http::response([
                'id'        => 'plink_test_001',
                'short_url' => 'https://rzp.io/i/test001',
                'status'    => 'created',
            ], 200),
        ]);

        $ts = $this->createDailyTwoHourSubject('2027-01-15', 500.00);
        $billingService = app(TuitionBillingService::class);

        // 1. Registration invoice on 15 Jan (prorated Jan 15-31 = 17 days * 2 hrs = 34 hrs * 500 = 17,000)
        $regResult = $billingService->generateOrUpdateInvoice($this->student, 'January 2027', [
            'invoice_type' => 'registration',
        ]);

        $this->assertTrue($regResult['success']);
        $regInvoice = $regResult['invoice'];
        $this->assertEquals('registration', $regInvoice->invoice_type);
        $this->assertEquals('2027-01-15', $regInvoice->due_date->toDateString());
        $this->assertEquals(34.00, (float) $regInvoice->total_hours);
        $this->assertEquals(17000.00, (float) $regInvoice->total_amount);
        $this->assertEquals('https://rzp.io/i/test001', $regInvoice->payment_url);

        // 2. Add 3 extra hours in January (2 hrs + 1 hr) + 1 cancelled extra hour (excluded)
        $extra1 = DailyClassSession::create([
            'session_date'       => '2027-01-20',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Wednesday',
            'time_slot'          => '15:00 - 17:00',
            'start_time'         => '15:00',
            'end_time'           => '17:00',
            'subject'            => 'Mathematics (Extra)',
            'status'             => 'completed',
            'is_extra_hour'      => true,
        ]);
        $extra2 = DailyClassSession::create([
            'session_date'       => '2027-01-24',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Sunday',
            'time_slot'          => '16:00 - 17:00',
            'start_time'         => '16:00',
            'end_time'           => '17:00',
            'subject'            => 'Mathematics (Extra)',
            'status'             => 'available',
            'is_extra_hour'      => true,
        ]);
        DailyClassSession::create([
            'session_date'       => '2027-01-26',
            'faculty_id'         => $this->faculty->id,
            'class_type'         => 'one_to_one',
            'tuition_subject_id' => $ts->id,
            'day'                => 'Tuesday',
            'time_slot'          => '16:00 - 17:00',
            'start_time'         => '16:00',
            'end_time'           => '17:00',
            'subject'            => 'Mathematics (Extra Cancelled)',
            'status'             => 'cancelled',
            'is_extra_hour'      => true,
        ]);

        // 3. February 2027 Advance Invoice: 56 regular hrs (₹28,000) + 3 Jan extra hrs (₹1,500) = 59 hrs (₹29,500), due Feb 1
        $febResult = $billingService->generateOrUpdateInvoice($this->student, 'February 2027', [
            'invoice_type' => 'monthly_advance',
        ]);

        $this->assertTrue($febResult['success']);
        $febInvoice = $febResult['invoice'];
        $this->assertEquals('monthly_advance', $febInvoice->invoice_type);
        $this->assertEquals('2027-02-01', $febInvoice->due_date->toDateString());
        $this->assertEquals(59.00, (float) $febInvoice->total_hours);
        $this->assertEquals(29500.00, (float) $febInvoice->total_amount);

        // Verify separate line items (never merged)
        $regularItems = $febInvoice->items->where('item_type', 'regular')->values();
        $extraItems   = $febInvoice->items->where('item_type', 'extra_hour')->values();
        $this->assertCount(1, $regularItems);
        $this->assertCount(1, $extraItems);
        $this->assertEquals(56.00, (float) $regularItems[0]->billed_hours);
        $this->assertEquals(28000.00, (float) $regularItems[0]->subtotal);
        $this->assertEquals('January 2027', $extraItems[0]->reference_month);
        $this->assertEquals(3.00, (float) $extraItems[0]->billed_hours);
        $this->assertEquals(1500.00, (float) $extraItems[0]->subtotal);

        // Verify extra sessions are linked so March 2027 does NOT double-bill January extra hours
        $this->assertEquals($febInvoice->id, $extra1->fresh()->billed_in_invoice_id);
        $this->assertEquals($febInvoice->id, $extra2->fresh()->billed_in_invoice_id);

        $marBilling = $billingService->calculateStudentBilling($this->student, 'March 2027');
        $this->assertEquals(0.00, $marBilling['extra_payable']);

        // Verify Public Invoice page renders regular and previous extra hours transparently
        $this->get(route('invoice.public_view', $febInvoice->secure_token))
            ->assertOk()
            ->assertSee('February 2027 Regular Class Fees')
            ->assertSee('Previous Month Extra Hours (Billed Separately)')
            ->assertSee('January 2027 Extra Hours')
            ->assertSee('29,500.00')
            ->assertDontSee('(Month-End)');
    }

    public function test_scheduler_runs_month_end_generation_with_first_reminder_and_5_7_reminders(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/payment_links' => Http::response([
                'id'        => 'plink_sched_001',
                'short_url' => 'https://rzp.io/i/sched001',
                'status'    => 'created',
            ], 200),
            'https://api.msg91.com/api/v5/whatsapp/*' => Http::response([
                'status' => 'success',
                'data'   => ['id' => 'wa_msg_001'],
            ], 200),
        ]);

        $this->createDailyTwoHourSubject('2027-01-01', 500.00);

        // 1. Last day of January (31st) -> generates February 2027 advance invoice & sends 1st reminder
        Carbon::setTestNow(Carbon::create(2027, 1, 31, 10, 0, 0, 'Asia/Kolkata'));
        $this->artisan('tuition:send-payment-reminders --type=auto')->assertSuccessful();

        $febInvoice = TuitionInvoice::where('student_detail_id', $this->student->id)
            ->where('billing_month', 'February 2027')
            ->first();
        $this->assertNotNull($febInvoice);
        $this->assertEquals('https://rzp.io/i/sched001', $febInvoice->payment_url);
        $this->assertNotNull($febInvoice->first_reminder_sent_at);
        $this->assertNull($febInvoice->second_reminder_sent_at);
        $this->assertNull($febInvoice->final_reminder_sent_at);

        // 2. 5th of February -> 2nd reminder
        Carbon::setTestNow(Carbon::create(2027, 2, 5, 10, 0, 0, 'Asia/Kolkata'));
        $this->artisan('tuition:send-payment-reminders --type=auto')->assertSuccessful();
        $this->assertNotNull($febInvoice->fresh()->second_reminder_sent_at);
        $this->assertNull($febInvoice->fresh()->final_reminder_sent_at);

        // 3. 7th of February -> Final reminder
        Carbon::setTestNow(Carbon::create(2027, 2, 7, 10, 0, 0, 'Asia/Kolkata'));
        $this->artisan('tuition:send-payment-reminders --type=auto')->assertSuccessful();
        $this->assertNotNull($febInvoice->fresh()->final_reminder_sent_at);

        // 4. 8th of February -> Flagged on Admin Payment Notifications Defaulter Desk
        Carbon::setTestNow(Carbon::create(2027, 2, 8, 10, 0, 0, 'Asia/Kolkata'));
        $this->actingAs($this->adminUser)
            ->get(route('admin.notifications.payment', ['month' => 'February 2027']))
            ->assertOk()
            ->assertSee($febInvoice->invoice_number);

        // 5. Last day of February (non-leap 2027-02-28) -> generates March 2027 invoice & sends 1st reminder
        Carbon::setTestNow(Carbon::create(2027, 2, 28, 10, 0, 0, 'Asia/Kolkata'));
        $this->artisan('tuition:send-payment-reminders --type=auto')->assertSuccessful();
        $march2027Invoice = TuitionInvoice::where('student_detail_id', $this->student->id)
            ->where('billing_month', 'March 2027')
            ->first();
        $this->assertNotNull($march2027Invoice);
        $this->assertNotNull($march2027Invoice->first_reminder_sent_at);

        // 6. Leap year February (2028-02-28 should skip, 2028-02-29 should generate March 2028 invoice & send 1st reminder)
        Carbon::setTestNow(Carbon::create(2028, 2, 28, 10, 0, 0, 'Asia/Kolkata'));
        $this->artisan('tuition:send-payment-reminders --type=auto')->assertSuccessful();
        $this->assertNull(
            TuitionInvoice::where('student_detail_id', $this->student->id)
                ->where('billing_month', 'March 2028')
                ->first()
        );

        Carbon::setTestNow(Carbon::create(2028, 2, 29, 10, 0, 0, 'Asia/Kolkata'));
        $this->artisan('tuition:send-payment-reminders --type=auto')->assertSuccessful();
        $march2028Invoice = TuitionInvoice::where('student_detail_id', $this->student->id)
            ->where('billing_month', 'March 2028')
            ->first();
        $this->assertNotNull($march2028Invoice);
        $this->assertNotNull($march2028Invoice->first_reminder_sent_at);
    }

    public function test_application_conversion_generates_initial_registration_invoice_before_first_class(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/payment_links' => Http::response([
                'id'        => 'plink_reg_001',
                'short_url' => 'https://rzp.io/i/reg001',
                'status'    => 'created',
            ], 200),
            'https://api.msg91.com/api/v5/whatsapp/*' => Http::response([
                'status' => 'success',
                'data'   => ['id' => 'wa_reg_001'],
            ], 200),
        ]);

        Carbon::setTestNow(Carbon::create(2027, 1, 15, 9, 0, 0, 'Asia/Kolkata'));

        $application = Application::create([
            'application_code' => 'RSAPP-TEST-001',
            'student_name'     => 'Riya Verma',
            'parent_name'      => 'Mrs. Verma',
            'phone_number'     => '9811112222',
            'email'            => 'riya@radiclestudy.test',
            'curriculum'       => 'CBSE',
            'grade'            => '10',
            'location'         => 'Mumbai',
            'country'          => 'India',
            'course_type'      => '1-on-1',
            'subjects'         => 'Mathematics',
            'status'           => 'new',
            'payment_status'   => 'unpaid',
        ]);

        $this->actingAs($this->adminUser)
            ->post(route('admin.application.convert_tuition', $application->id), [
                'subjects_data' => [
                    'Mathematics' => [
                        'faculty_id' => $this->faculty->id,
                        'hourly_fee' => 500,
                        'batch_id'   => 'individual',
                        'schedules'  => [
                            ['day' => 'Friday', 'time_slot' => '10:00 - 12:00'],
                            ['day' => 'Sunday', 'time_slot' => '10:00 - 12:00'],
                        ],
                    ],
                ],
            ])
            ->assertRedirect(route('admin.application.show', $application->id));

        $application->refresh();
        $this->assertEquals('joined', $application->status);

        $regInvoice = TuitionInvoice::where('student_detail_id', $application->student_detail_id)
            ->where('billing_month', 'January 2027')
            ->first();

        $this->assertNotNull($regInvoice);
        $this->assertEquals('registration', $regInvoice->invoice_type);
        $this->assertEquals('2027-01-15', $regInvoice->due_date->toDateString());
        $this->assertGreaterThan(0, (float) $regInvoice->total_amount);
        $this->assertEquals('https://rzp.io/i/reg001', $regInvoice->payment_url);
        $this->assertNotNull($regInvoice->first_reminder_sent_at);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.msg91.com/api/v5/whatsapp')
                && data_get($request->data(), 'payload.template.name') === 'monthly_payment_reminder_first_reminder'
                && data_get($request->data(), 'payload.template.to_and_components.0.to.0') === '919811112222';
        });
    }

    public function test_single_subject_conversion_auto_sends_first_whatsapp_reminder(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/payment_links' => Http::response([
                'id'        => 'plink_subj_001',
                'short_url' => 'https://rzp.io/i/subj001',
                'status'    => 'created',
            ], 200),
            'https://api.msg91.com/api/v5/whatsapp/*' => Http::response([
                'status' => 'success',
                'data'   => ['id' => 'wa_subj_001'],
            ], 200),
        ]);

        Carbon::setTestNow(Carbon::create(2027, 1, 15, 11, 0, 0, 'Asia/Kolkata'));

        $application = Application::create([
            'application_code' => 'RSAPP-TEST-002',
            'student_name'     => 'Aman Gupta',
            'parent_name'      => 'Mr. Gupta',
            'phone_number'     => '9822223333',
            'email'            => 'aman@radiclestudy.test',
            'curriculum'       => 'CBSE',
            'grade'            => '10',
            'location'         => 'Delhi',
            'country'          => 'India',
            'course_type'      => '1-on-1',
            'subjects'         => 'Physics',
            'status'           => 'new',
            'payment_status'   => 'unpaid',
        ]);

        $this->actingAs($this->adminUser)
            ->post(route('admin.application.subject_convert_tuition', $application->id), [
                'subject'    => 'Physics',
                'faculty_id' => $this->faculty->id,
                'hourly_fee' => 600,
                'batch_id'   => 'individual',
                'schedules'  => [
                    ['day' => 'Friday', 'time_slot' => '10:00 - 12:00'],
                ],
            ])
            ->assertRedirect(route('admin.application.show', $application->id));

        $application->refresh();
        $regInvoice = TuitionInvoice::where('student_detail_id', $application->student_detail_id)
            ->where('billing_month', 'January 2027')
            ->first();

        $this->assertNotNull($regInvoice);
        $this->assertEquals('https://rzp.io/i/subj001', $regInvoice->payment_url);
        $this->assertNotNull($regInvoice->first_reminder_sent_at);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.msg91.com/api/v5/whatsapp')
                && data_get($request->data(), 'payload.template.name') === 'monthly_payment_reminder_first_reminder'
                && data_get($request->data(), 'payload.template.to_and_components.0.to.0') === '919822223333';
        });
    }

    public function test_last_day_of_month_conversion_without_same_day_class_sends_next_month_first_reminder(): void
    {
        Http::fake([
            'https://api.razorpay.com/v1/payment_links' => Http::response([
                'id'        => 'plink_eom_001',
                'short_url' => 'https://rzp.io/i/eom001',
                'status'    => 'created',
            ], 200),
            'https://api.msg91.com/api/v5/whatsapp/*' => Http::response([
                'status' => 'success',
                'data'   => ['id' => 'wa_eom_001'],
            ], 200),
        ]);

        // 2027-01-31 is a Sunday (last day of January). Schedule is Monday/Wednesday, so Jan has ₹0 due.
        Carbon::setTestNow(Carbon::create(2027, 1, 31, 15, 0, 0, 'Asia/Kolkata'));

        $application = Application::create([
            'application_code' => 'RSAPP-TEST-003',
            'student_name'     => 'Neha Nair',
            'parent_name'      => 'Mrs. Nair',
            'phone_number'     => '9833334444',
            'email'            => 'neha@radiclestudy.test',
            'curriculum'       => 'CBSE',
            'grade'            => '10',
            'location'         => 'Kochi',
            'country'          => 'India',
            'course_type'      => '1-on-1',
            'subjects'         => 'Chemistry',
            'status'           => 'new',
            'payment_status'   => 'unpaid',
        ]);

        $this->actingAs($this->adminUser)
            ->post(route('admin.application.convert_tuition', $application->id), [
                'subjects_data' => [
                    'Chemistry' => [
                        'faculty_id' => $this->faculty->id,
                        'hourly_fee' => 500,
                        'batch_id'   => 'individual',
                        'schedules'  => [
                            ['day' => 'Monday', 'time_slot' => '10:00 - 12:00'],
                            ['day' => 'Wednesday', 'time_slot' => '10:00 - 12:00'],
                        ],
                    ],
                ],
            ])
            ->assertRedirect(route('admin.application.show', $application->id));

        $application->refresh();
        $febInvoice = TuitionInvoice::where('student_detail_id', $application->student_detail_id)
            ->where('billing_month', 'February 2027')
            ->first();

        $this->assertNotNull($febInvoice);
        $this->assertEquals('monthly_advance', $febInvoice->invoice_type);
        $this->assertEquals('https://rzp.io/i/eom001', $febInvoice->payment_url);
        $this->assertNotNull($febInvoice->first_reminder_sent_at);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), 'api.msg91.com/api/v5/whatsapp')
                && data_get($request->data(), 'payload.template.name') === 'monthly_payment_reminder_first_reminder'
                && data_get($request->data(), 'payload.template.to_and_components.0.to.0') === '919833334444';
        });
    }
}
