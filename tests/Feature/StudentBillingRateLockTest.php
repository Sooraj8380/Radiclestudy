<?php

namespace Tests\Feature;

use App\Models\Faculty;
use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Models\TuitionPayment;
use App\Models\TuitionSubject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentBillingRateLockTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected Faculty $faculty;
    protected StudentDetail $student;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::create([
            'name'     => 'Admin',
            'email'    => 'ratelock-admin@radiclestudy.test',
            'password' => bcrypt('password123'),
            'usertype' => 'admin',
            'status'   => 'active',
        ]);

        $facultyUser = User::create([
            'name'     => 'Prof. Rate',
            'email'    => 'ratelock-faculty@radiclestudy.test',
            'password' => bcrypt('password123'),
            'usertype' => 'faculty',
            'status'   => 'active',
        ]);

        $this->faculty = Faculty::create([
            'user_id'         => $facultyUser->id,
            'faculty_code'    => 'FAC-RATE-01',
            'phone'           => '9876500002',
            'curriculum'      => 'CBSE',
            'grade'           => '10',
            'subjects'        => 'Chemistry',
            'available_slots' => [],
            'status'          => 'active',
        ]);

        $this->student = StudentDetail::create([
            'enrollment_number' => 'RS-RATE-0001',
            'student_name'      => 'Jasna',
            'parent_name'       => 'Parent',
            'phone_number'      => '9876543211',
            'email'             => 'jasna@radiclestudy.test',
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'status'            => 'active',
        ]);
    }

    protected function createSubject(string $name = 'Chemistry', float $hourlyFee = 500.00): TuitionSubject
    {
        $schedules = [
            ['day' => 'Monday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
            ['day' => 'Wednesday', 'time_slot' => '10:00 - 11:00', 'start_time' => '10:00', 'end_time' => '11:00'],
        ];

        $ts = TuitionSubject::create([
            'student_detail_id' => $this->student->id,
            'faculty_id'        => $this->faculty->id,
            'curriculum'        => 'CBSE',
            'grade'             => '10',
            'course_type'       => '1-on-1',
            'subjects'          => $name,
            'hourly_fee'        => $hourlyFee,
            'monthly_fee'       => 0.00,
            'days'              => ['Monday', 'Wednesday'],
            'time_slots'        => ['10:00 - 11:00'],
            'schedules'         => $schedules,
            'joined_date'       => '2026-12-01',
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

    public function test_rate_can_be_updated_before_payment_and_is_locked_once_invoice_is_paid(): void
    {
        $subject = $this->createSubject('Chemistry', 500.00);
        $month = 'December 2026';

        // Unpaid invoice exists -> Edit Rate should be enabled and update should succeed
        $invoice = TuitionInvoice::create([
            'invoice_number'    => 'INV-202612-0032',
            'invoice_type'      => 'monthly_advance',
            'student_detail_id' => $this->student->id,
            'billing_month'     => $month,
            'due_date'          => '2026-12-01',
            'total_hours'       => 9.00,
            'total_amount'      => 4500.00,
            'paid_amount'       => 0.00,
            'balance_amount'    => 4500.00,
            'status'            => 'unpaid',
        ]);

        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.student', ['id' => $this->student->id, 'month' => $month]))
            ->assertOk()
            ->assertSee('btn-edit-rate', false)
            ->assertSee('Edit Rate')
            ->assertDontSee('Rate Locked');

        $this->actingAs($this->adminUser)
            ->patch(route('admin.payments.update_rate', $subject->id), [
                'hourly_fee'  => 600.00,
                'joined_date' => '2026-12-01',
                'month'       => $month,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(600.00, (float) $subject->fresh()->hourly_fee);

        // Once invoice is paid -> Edit Rate is replaced with Rate Locked and PATCH is blocked
        $invoice->update([
            'status'         => 'paid',
            'paid_amount'    => 4500.00,
            'balance_amount' => 0.00,
            'paid_at'        => now(),
        ]);

        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.student', ['id' => $this->student->id, 'month' => $month]))
            ->assertOk()
            ->assertSee('Rate Locked')
            ->assertDontSee('<i class="ti ti-edit me-1"></i> Edit Rate', false)
            ->assertDontSee('btn btn-sm btn-outline-secondary btn-edit-rate', false);

        $this->actingAs($this->adminUser)
            ->patch(route('admin.payments.update_rate', $subject->id), [
                'hourly_fee'  => 700.00,
                'joined_date' => '2026-12-01',
                'month'       => $month,
            ])
            ->assertSessionHas('error');

        $this->assertEquals(600.00, (float) $subject->fresh()->hourly_fee);

        // Future unpaid month remains editable
        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.student', ['id' => $this->student->id, 'month' => 'January 2027']))
            ->assertOk()
            ->assertSee('btn-edit-rate', false);
    }

    public function test_subject_specific_payment_locks_only_paid_subject_and_full_payment_locks_month(): void
    {
        $chem = $this->createSubject('Chemistry', 500.00);
        $phys = $this->createSubject('Physics', 500.00);
        $month = 'December 2026';

        TuitionPayment::create([
            'student_detail_id'  => $this->student->id,
            'tuition_subject_id' => $chem->id,
            'payment_type'       => 'individual',
            'payment_month'      => $month,
            'amount'             => 4500.00,
            'paid_date'          => now(),
            'payment_method'     => 'Cash',
            'transaction_id'     => 'TXN-CHEM-1',
            'payment_status'     => 'paid',
        ]);

        // Chemistry is locked, Physics is still editable
        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.student', ['id' => $this->student->id, 'month' => $month]))
            ->assertOk()
            ->assertSee('Rate Locked')
            ->assertSee('btn-edit-rate', false);

        $this->actingAs($this->adminUser)
            ->patch(route('admin.payments.update_rate', $chem->id), [
                'hourly_fee'  => 800.00,
                'joined_date' => '2026-12-01',
                'month'       => $month,
            ])
            ->assertSessionHas('error');
        $this->assertEquals(500.00, (float) $chem->fresh()->hourly_fee);

        $this->actingAs($this->adminUser)
            ->patch(route('admin.payments.update_rate', $phys->id), [
                'hourly_fee'  => 650.00,
                'joined_date' => '2026-12-01',
                'month'       => $month,
            ])
            ->assertSessionHas('success');
        $this->assertEquals(650.00, (float) $phys->fresh()->hourly_fee);

        // Once Physics is also paid (full month cleared via general payment), Physics is also locked
        TuitionPayment::create([
            'student_detail_id' => $this->student->id,
            'payment_month'     => $month,
            'amount'            => 5850.00,
            'paid_date'         => now(),
            'payment_method'    => 'Cash',
            'transaction_id'    => 'TXN-FULL-1',
            'payment_status'    => 'paid',
        ]);

        $this->actingAs($this->adminUser)
            ->get(route('admin.payments.student', ['id' => $this->student->id, 'month' => $month]))
            ->assertOk()
            ->assertSee('Rate Locked')
            ->assertDontSee('<i class="ti ti-edit me-1"></i> Edit Rate', false)
            ->assertDontSee('btn btn-sm btn-outline-secondary btn-edit-rate', false);

        $this->actingAs($this->adminUser)
            ->patch(route('admin.payments.update_rate', $phys->id), [
                'hourly_fee'  => 900.00,
                'joined_date' => '2026-12-01',
                'month'       => $month,
            ])
            ->assertSessionHas('error');
        $this->assertEquals(650.00, (float) $phys->fresh()->hourly_fee);
    }
}
