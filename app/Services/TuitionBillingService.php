<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TuitionBillingService
{
    /**
     * Compute full prorated regular advance billing + separate previous-month extra hours
     * for a student for a specific billing month.
     *
     * @param StudentDetail $student
     * @param string $billingMonth E.g. "February 2027"
     * @param array $options ['invoice_type' => 'monthly_advance'|'registration', 'invoice' => ?TuitionInvoice]
     * @return array
     */
    public function calculateStudentBilling(StudentDetail $student, string $billingMonth, array $options = []): array
    {
        $monthDate  = Carbon::createFromFormat('F Y', $billingMonth)->startOfMonth();
        $monthStart = $monthDate->copy()->startOfMonth();
        $monthEnd   = $monthDate->copy()->endOfMonth();

        $existingInvoice = $options['invoice'] ?? TuitionInvoice::where('student_detail_id', $student->id)
            ->where('billing_month', $billingMonth)
            ->first();

        $invoiceType = $options['invoice_type']
            ?? ($existingInvoice?->invoice_type ?: 'monthly_advance');

        $coursesBreakdown = [];
        $regularHours     = 0.00;
        $regularClasses   = 0;
        $regularPayable   = 0.00;
        $earliestJoinDate = null;

        // Ensure relations loaded
        $student->loadMissing([
            'tuitionSubjects.batches.batchSchedules',
            'tuitionSubjects.tuitionSchedules',
            'tuitionSubjects.faculty.user',
            'tuitionPayments' => function ($q) use ($billingMonth) {
                $q->where('payment_month', $billingMonth);
            },
        ]);

        foreach ($student->tuitionSubjects as $subject) {
            // If dropped before the billing month started, student was not active this month
            if ($subject->status === 'dropped') {
                $dropDate = $subject->dropped_date
                    ? Carbon::parse($subject->dropped_date)->startOfDay()
                    : ($subject->updated_at ? $subject->updated_at->copy()->startOfDay() : null);

                if ($dropDate && $dropDate->lt($monthStart)) {
                    continue;
                }
            }

            // If completed before the billing month started, student was not active this month
            if ($subject->status === 'completed') {
                $compDate = $subject->completed_date
                    ? Carbon::parse($subject->completed_date)->startOfDay()
                    : ($subject->updated_at ? $subject->updated_at->copy()->startOfDay() : null);

                if ($compDate && $compDate->lt($monthStart)) {
                    continue;
                }
            }

            if ($subject->joined_date) {
                $jd = Carbon::parse($subject->joined_date)->startOfDay();
                if ($jd->betweenIncluded($monthStart, $monthEnd)) {
                    if ($earliestJoinDate === null || $jd->lt($earliestJoinDate)) {
                        $earliestJoinDate = $jd->copy();
                    }
                }
            }

            $subjectCalculation = $this->calculateSubjectHoursAndAmount($subject, $monthStart, $monthEnd);
            $coursesBreakdown[] = $subjectCalculation;

            $regularHours   += $subjectCalculation['billed_hours'];
            $regularClasses += $subjectCalculation['billed_classes'];
            $regularPayable += $subjectCalculation['amount'];
        }

        // Determine due date:
        // - Advance monthly invoice: 1st of the billing month (before classes begin)
        // - Registration invoice (mid-month join): joining date (before first class)
        if ($invoiceType === 'registration') {
            $dueDate = $earliestJoinDate ?: $monthStart->copy();
        } else {
            $dueDate = $monthStart->copy();
        }

        // Previous month(s) unbilled Extra Hours (never merged into regular hours)
        $extraCalculation = $invoiceType === 'registration'
            ? ['items' => [], 'total_classes' => 0, 'total_hours' => 0.00, 'total_amount' => 0.00, 'session_ids' => []]
            : $this->calculatePreviousExtraHours($student, $monthStart, $existingInvoice);

        $extraBreakdown  = $extraCalculation['items'];
        $extraClasses    = $extraCalculation['total_classes'];
        $extraHours      = $extraCalculation['total_hours'];
        $extraPayable    = $extraCalculation['total_amount'];
        $extraSessionIds = $extraCalculation['session_ids'];

        $totalClasses = $regularClasses + $extraClasses;
        $totalHours   = round($regularHours + $extraHours, 2);
        $totalPayable = round($regularPayable + $extraPayable, 2);

        // Payments already recorded for this month
        $monthPayments = $student->tuitionPayments->filter(fn($p) => $p->payment_month === $billingMonth);
        $totalPaid     = (float) $monthPayments->where('payment_status', 'paid')->sum('amount');
        $totalPending  = (float) $monthPayments->where('payment_status', 'pending')->sum('amount');

        $remainingDue = max(0.00, round($totalPayable - $totalPaid, 2));

        $status = 'unpaid';
        if ($totalPayable <= 0) {
            $status = (count($coursesBreakdown) > 0 || count($extraBreakdown) > 0) ? 'paid' : 'no_courses';
        } elseif ($totalPaid >= $totalPayable) {
            $status = 'paid';
        } elseif ($totalPaid > 0) {
            $status = 'partial';
        } elseif ($totalPending > 0) {
            $status = 'pending';
        }

        return [
            'student_id'            => $student->id,
            'student_name'          => $student->student_name,
            'enrollment_no'         => $student->enrollment_number,
            'phone'                 => $student->phone_number,
            'billing_month'         => $billingMonth,
            'invoice_type'          => $invoiceType,
            'month_start'           => $monthStart->toDateString(),
            'month_end'             => $monthEnd->toDateString(),
            'due_date'              => $dueDate->toDateString(),
            'due_date_formatted'    => $dueDate->format('d M Y'),
            'courses'               => $coursesBreakdown,
            'previous_extra_hours'  => $extraBreakdown,
            'extra_session_ids'     => $extraSessionIds,
            'regular_classes'       => $regularClasses,
            'regular_hours'         => round($regularHours, 2),
            'regular_payable'       => round($regularPayable, 2),
            'extra_classes'         => $extraClasses,
            'extra_hours'           => round($extraHours, 2),
            'extra_payable'         => round($extraPayable, 2),
            'total_classes'         => $totalClasses,
            'total_hours'           => $totalHours,
            'total_payable'         => $totalPayable,
            'total_paid'            => round($totalPaid, 2),
            'remaining_due'         => $remainingDue,
            'payment_status'        => $status,
        ];
    }

    /**
     * Gather previous month(s) non-cancelled extra hours for a student as separate line items.
     */
    protected function calculatePreviousExtraHours(
        StudentDetail $student,
        Carbon $monthStart,
        ?TuitionInvoice $existingInvoice = null
    ): array {
        $subjectMap = $student->tuitionSubjects->keyBy('id');
        if ($subjectMap->isEmpty()) {
            return ['items' => [], 'total_classes' => 0, 'total_hours' => 0.00, 'total_amount' => 0.00, 'session_ids' => []];
        }

        $query = DailyClassSession::whereIn('tuition_subject_id', $subjectMap->keys()->all())
            ->where('is_extra_hour', true)
            ->where('status', '!=', 'cancelled')
            ->whereDate('session_date', '<', $monthStart->toDateString())
            ->orderBy('session_date')
            ->orderBy('start_time');

        if ($existingInvoice && $existingInvoice->status === 'paid') {
            $query->where('billed_in_invoice_id', $existingInvoice->id);
        } elseif ($existingInvoice) {
            $query->where(function ($q) use ($existingInvoice) {
                $q->whereNull('billed_in_invoice_id')
                  ->orWhere('billed_in_invoice_id', $existingInvoice->id);
            });
        } else {
            $query->whereNull('billed_in_invoice_id');
        }

        $sessions = $query->get();
        if ($sessions->isEmpty()) {
            return ['items' => [], 'total_classes' => 0, 'total_hours' => 0.00, 'total_amount' => 0.00, 'session_ids' => []];
        }

        $grouped      = [];
        $totalClasses = 0;
        $totalHours   = 0.00;
        $totalAmount  = 0.00;
        $sessionIds   = [];

        foreach ($sessions as $session) {
            $subject = $subjectMap->get($session->tuition_subject_id);
            if (!$subject) {
                continue;
            }

            $refMonth = $session->session_date->format('F Y');
            $groupKey = $subject->id . '|' . $refMonth;
            $duration = $this->calculateSlotDurationHours(
                $session->time_slot,
                $session->start_time,
                $session->end_time
            );

            if (!isset($grouped[$groupKey])) {
                $batch      = $subject->assigned_batch;
                $isIndiv    = $subject->is_individual;
                $hourlyRate = (float) ($subject->hourly_fee ?? 0);

                $grouped[$groupKey] = [
                    'subject_id'       => $subject->id,
                    'subject_name'     => $subject->subjects,
                    'reference_month'  => $refMonth,
                    'description'      => "{$refMonth} Extra Hours - {$subject->subjects}",
                    'course_type'      => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
                    'is_individual'    => $isIndiv,
                    'batch'            => $batch,
                    'joined_date'      => $subject->joined_date ? $subject->joined_date->toDateString() : null,
                    'joined_formatted' => $subject->joined_date ? $subject->joined_date->format('d M Y') : 'N/A',
                    'billed_classes'   => 0,
                    'billed_hours'     => 0.00,
                    'hourly_rate'      => $hourlyRate,
                    'amount'           => 0.00,
                    'sessions'         => [],
                ];
            }

            $grouped[$groupKey]['billed_classes']++;
            $grouped[$groupKey]['billed_hours'] = round($grouped[$groupKey]['billed_hours'] + $duration, 2);
            $grouped[$groupKey]['sessions'][]   = [
                'id'    => $session->id,
                'date'  => $session->session_date->format('Y-m-d'),
                'day'   => $session->day ?: $session->session_date->format('l'),
                'hours' => $duration,
                'slot'  => $session->time_slot,
            ];

            $totalClasses++;
            $totalHours += $duration;
            $sessionIds[] = $session->id;
        }

        $items = [];
        foreach ($grouped as $item) {
            $item['amount'] = round($item['billed_hours'] * $item['hourly_rate'], 2);
            $totalAmount   += $item['amount'];
            $items[]        = $item;
        }

        return [
            'items'         => $items,
            'total_classes' => $totalClasses,
            'total_hours'   => round($totalHours, 2),
            'total_amount'  => round($totalAmount, 2),
            'session_ids'   => $sessionIds,
        ];
    }

    /**
     * Create or update a consolidated TuitionInvoice with separate regular and extra-hour line items,
     * link carried-forward extra-hour sessions, and create/refresh the Razorpay Payment Link.
     */
    public function generateOrUpdateInvoice(
        StudentDetail $student,
        string $billingMonth,
        array $options = []
    ): array {
        $invoiceType        = $options['invoice_type'] ?? 'monthly_advance';
        $createRazorpayLink = $options['create_razorpay_link'] ?? true;
        $refreshOnChange    = $options['refresh_razorpay_if_amount_changed'] ?? true;

        $existingInvoice = TuitionInvoice::where('student_detail_id', $student->id)
            ->where('billing_month', $billingMonth)
            ->first();

        // Keep original invoice_type if invoice already exists unless explicitly converting
        if ($existingInvoice && empty($options['force_invoice_type'])) {
            $invoiceType = $existingInvoice->invoice_type ?: $invoiceType;
        }

        $billingData = $this->calculateStudentBilling($student, $billingMonth, [
            'invoice_type' => $invoiceType,
            'invoice'      => $existingInvoice,
        ]);

        if ($billingData['total_payable'] <= 0 && $billingData['total_paid'] <= 0) {
            return [
                'success'      => false,
                'skipped'      => true,
                'invoice'      => $existingInvoice,
                'billing_data' => $billingData,
                'link_created' => false,
                'error'        => 'Total payable fee is ₹0.00.',
            ];
        }

        if ($existingInvoice && $existingInvoice->status === 'paid') {
            return [
                'success'      => true,
                'skipped'      => true,
                'invoice'      => $existingInvoice->load('items'),
                'billing_data' => $billingData,
                'link_created' => false,
                'error'        => null,
            ];
        }

        $previousBalance = $existingInvoice ? (float) $existingInvoice->balance_amount : null;

        $invoice = DB::transaction(function () use ($student, $billingMonth, $invoiceType, $billingData, $existingInvoice) {
            $invoiceNumber = $existingInvoice?->invoice_number
                ?: TuitionInvoice::generateInvoiceNumber($billingMonth, $student->id);

            $invoice = TuitionInvoice::updateOrCreate(
                [
                    'student_detail_id' => $student->id,
                    'billing_month'     => $billingMonth,
                ],
                [
                    'invoice_number' => $invoiceNumber,
                    'invoice_type'   => $invoiceType,
                    'due_date'       => $billingData['due_date'],
                    'total_hours'    => $billingData['total_hours'],
                    'total_amount'   => $billingData['total_payable'],
                    'paid_amount'    => $billingData['total_paid'],
                    'balance_amount' => $billingData['remaining_due'],
                    'status'         => $billingData['payment_status'],
                ]
            );

            // Rebuild itemized breakdown keeping regular classes and previous extra hours strictly separate
            $invoice->items()->delete();

            foreach ($billingData['courses'] as $course) {
                $invoice->items()->create([
                    'item_type'          => 'regular',
                    'reference_month'    => $billingMonth,
                    'tuition_subject_id' => $course['subject_id'],
                    'batch_id'           => $course['batch']?->id,
                    'course_name'        => $course['subject_name'],
                    'description'        => "{$billingMonth} Regular Class Fees",
                    'course_type'        => $course['is_individual'] ? 'individual' : 'batch',
                    'joined_date'        => $course['joined_date'],
                    'billed_classes'     => $course['billed_classes'],
                    'billed_hours'       => $course['billed_hours'],
                    'hourly_rate'        => $course['hourly_rate'],
                    'subtotal'           => $course['amount'],
                ]);
            }

            foreach ($billingData['previous_extra_hours'] as $extraItem) {
                $invoice->items()->create([
                    'item_type'          => 'extra_hour',
                    'reference_month'    => $extraItem['reference_month'],
                    'tuition_subject_id' => $extraItem['subject_id'],
                    'batch_id'           => $extraItem['batch']?->id,
                    'course_name'        => $extraItem['subject_name'],
                    'description'        => $extraItem['description'],
                    'course_type'        => $extraItem['is_individual'] ? 'individual' : 'batch',
                    'joined_date'        => $extraItem['joined_date'],
                    'billed_classes'     => $extraItem['billed_classes'],
                    'billed_hours'       => $extraItem['billed_hours'],
                    'hourly_rate'        => $extraItem['hourly_rate'],
                    'subtotal'           => $extraItem['amount'],
                ]);
            }

            // Sync billed_in_invoice_id on extra hour sessions so each extra hour is billed once
            DailyClassSession::where('billed_in_invoice_id', $invoice->id)
                ->when(!empty($billingData['extra_session_ids']), function ($q) use ($billingData) {
                    $q->whereNotIn('id', $billingData['extra_session_ids']);
                })
                ->update(['billed_in_invoice_id' => null]);

            if (!empty($billingData['extra_session_ids'])) {
                DailyClassSession::whereIn('id', $billingData['extra_session_ids'])
                    ->update(['billed_in_invoice_id' => $invoice->id]);
            }

            return $invoice->fresh('items');
        });

        $linkCreated = false;
        $linkError   = null;
        $dueAmount   = $billingData['remaining_due'] > 0 ? $billingData['remaining_due'] : $billingData['total_payable'];

        $amountChanged = $previousBalance !== null
            && round($previousBalance, 2) !== round((float) $invoice->balance_amount, 2);

        $needsLink = $createRazorpayLink
            && $dueAmount > 0
            && (empty($invoice->payment_url) || ($refreshOnChange && $amountChanged));

        if ($needsLink) {
            /** @var RazorpayService $razorpayService */
            $razorpayService = $options['razorpay_service'] ?? app(RazorpayService::class);
            $label = $invoiceType === 'registration'
                ? "Radicle Study Registration Tuition Fee - {$billingMonth} - {$student->student_name}"
                : "Radicle Study Tuition Fee - {$billingMonth} - {$student->student_name}";

            $linkResult = $razorpayService->createPaymentLink(
                $dueAmount,
                $label,
                [
                    'name'    => $student->student_name,
                    'contact' => $student->phone_number,
                    'email'   => $student->email,
                ],
                $invoice->invoice_number,
                [
                    'student_id'    => (string) $student->id,
                    'invoice_id'    => (string) $invoice->id,
                    'billing_month' => $billingMonth,
                    'invoice_type'  => $invoiceType,
                ],
                route('payment.razorpay.callback')
            );

            if (!empty($linkResult['success'])) {
                $invoice->update([
                    'razorpay_link_id' => $linkResult['id'],
                    'payment_url'      => $linkResult['short_url'],
                ]);
                $linkCreated = true;
            } else {
                $linkError = $linkResult['error'] ?? 'Failed to generate Razorpay payment link';
                Log::error("Tuition Invoice Link Generation Failed [Invoice #{$invoice->id}]: {$linkError}");
            }
        }

        return [
            'success'      => $linkError === null,
            'skipped'      => false,
            'invoice'      => $invoice->fresh('items'),
            'billing_data' => $billingData,
            'link_created' => $linkCreated,
            'error'        => $linkError,
        ];
    }

    /**
     * Calculate billed regular hours, classes, and amount for a single subject
     * from its joined date to month end (excluding extra hours, which carry forward to next month).
     */
    public function calculateSubjectHoursAndAmount(TuitionSubject $subject, Carbon $monthStart, Carbon $monthEnd): array
    {
        $joinedDate = $subject->joined_date ? Carbon::parse($subject->joined_date)->startOfDay() : null;
        $batch      = $subject->assigned_batch;
        $isIndiv    = $subject->is_individual;
        $isDropped  = ($subject->status === 'dropped');
        $droppedDate = $isDropped
            ? ($subject->dropped_date
                ? Carbon::parse($subject->dropped_date)->startOfDay()
                : ($subject->updated_at ? $subject->updated_at->copy()->startOfDay() : null))
            : null;

        $isCompleted = ($subject->status === 'completed');
        $completedDate = $isCompleted
            ? ($subject->completed_date
                ? Carbon::parse($subject->completed_date)->startOfDay()
                : ($subject->updated_at ? $subject->updated_at->copy()->startOfDay() : null))
            : null;

        // If joined date is in a future month, 0 hours billed this month
        if ($joinedDate && $joinedDate->gt($monthEnd)) {
            return $this->emptySubjectCalculation($subject, $batch, $joinedDate, $isDropped, $droppedDate, $isCompleted, $completedDate, 'Joining in future month');
        }

        // If dropped before this month started, 0 hours billed this month
        if ($isDropped && $droppedDate && $droppedDate->lt($monthStart)) {
            return $this->emptySubjectCalculation($subject, $batch, $joinedDate, true, $droppedDate, false, null, 'Dropped before this month');
        }

        // If completed before this month started, 0 hours billed this month
        if ($isCompleted && $completedDate && $completedDate->lt($monthStart)) {
            return $this->emptySubjectCalculation($subject, $batch, $joinedDate, false, null, true, $completedDate, 'Completed before this month');
        }

        // Effective calculation start: max(month_start, joined_date)
        $effectiveStart = ($joinedDate && $joinedDate->gt($monthStart)) ? $joinedDate->copy() : $monthStart->copy();

        // Effective calculation end: if dropped or completed this month, calculate UP TO that date; otherwise monthEnd
        $effectiveEnd = $monthEnd->copy();
        if ($isDropped && $droppedDate && $droppedDate->lte($monthEnd)) {
            $effectiveEnd = $droppedDate->copy();
        } elseif ($isCompleted && $completedDate && $completedDate->lte($monthEnd)) {
            $effectiveEnd = $completedDate->copy();
        }

        if ($effectiveStart->gt($effectiveEnd)) {
            $note = $isDropped
                ? 'Dropped before active classes in this month'
                : ($isCompleted ? 'Completed before active classes in this month' : 'No billable period in this month');

            return $this->emptySubjectCalculation(
                $subject,
                $batch,
                $joinedDate,
                $isDropped,
                $droppedDate,
                $isCompleted,
                $completedDate,
                $note,
                $effectiveStart->format('d M Y'),
                $effectiveEnd->format('d M Y')
            );
        }

        // Extract scheduled days and session durations (regular scheduled classes ONLY)
        $scheduleSlots  = $this->resolveScheduleSlots($subject, $batch);
        $regularClasses = 0;
        $regularHours   = 0.00;
        $classesDates   = [];

        if (!empty($scheduleSlots)) {
            $period = CarbonPeriod::create($effectiveStart, $effectiveEnd);
            foreach ($period as $date) {
                $dayName = $date->format('l');
                foreach ($scheduleSlots as $slot) {
                    if (strcasecmp($slot['day'], $dayName) === 0) {
                        $regularClasses++;
                        $regularHours += $slot['duration_hours'];
                        $classesDates[] = [
                            'date'     => $date->format('Y-m-d'),
                            'day'      => $dayName,
                            'hours'    => $slot['duration_hours'],
                            'slot'     => $slot['time_slot'],
                            'is_extra' => false,
                        ];
                    }
                }
            }
        }

        $billedClasses = $regularClasses;
        $billedHours   = round($regularHours, 2);
        $hourlyRate    = (float) ($subject->hourly_fee ?? 0);
        $amount        = 0.00;

        if ($hourlyRate > 0) {
            $amount = round($billedHours * $hourlyRate, 2);
        } elseif (!empty($subject->monthly_fee) && floatval($subject->monthly_fee) > 0) {
            $totalDaysInMonth  = $monthStart->daysInMonth;
            $activeDaysInMonth = $effectiveEnd->diffInDays($effectiveStart) + 1;
            $amount = round((floatval($subject->monthly_fee) / $totalDaysInMonth) * $activeDaysInMonth, 2);
        }

        $statusNote = null;
        if ($isDropped && $droppedDate) {
            $statusNote = 'Dropped on ' . $droppedDate->format('d M Y') . ' (Fee calculated up to dropped date)';
        } elseif ($isCompleted && $completedDate) {
            $statusNote = 'Completed on ' . $completedDate->format('d M Y') . ' (Fee calculated up to completed date)';
        }

        return [
            'subject_id'          => $subject->id,
            'subject_name'        => $subject->subjects,
            'status'              => $subject->status,
            'is_dropped'          => $isDropped,
            'dropped_date'        => $droppedDate?->toDateString(),
            'dropped_formatted'   => $droppedDate ? $droppedDate->format('d M Y') : null,
            'is_completed'        => $isCompleted,
            'completed_date'      => $completedDate?->toDateString(),
            'completed_formatted' => $completedDate ? $completedDate->format('d M Y') : null,
            'course_type'         => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
            'is_individual'       => $isIndiv,
            'batch'               => $batch,
            'joined_date'         => $joinedDate ? $joinedDate->toDateString() : null,
            'joined_formatted'    => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
            'schedule_string'     => $subject->formatted_schedule ?: ($batch?->formatted_schedule ?? 'Schedule not set'),
            'effective_start'     => $effectiveStart->format('d M Y'),
            'effective_end'       => $effectiveEnd->format('d M Y'),
            'regular_classes'     => $regularClasses,
            'regular_hours'       => round($regularHours, 2),
            'extra_classes'       => 0,
            'extra_hours'         => 0.00,
            'billed_classes'      => $billedClasses,
            'billed_hours'        => $billedHours,
            'hourly_rate'         => $hourlyRate,
            'amount'              => $amount,
            'status_note'         => $statusNote,
            'class_sessions'      => $classesDates,
        ];
    }

    /**
     * Build zeroed calculation payload for subjects inactive during the target billing window.
     */
    protected function emptySubjectCalculation(
        TuitionSubject $subject,
        ?Batch $batch,
        ?Carbon $joinedDate,
        bool $isDropped,
        ?Carbon $droppedDate,
        bool $isCompleted,
        ?Carbon $completedDate,
        string $statusNote,
        ?string $effectiveStart = null,
        ?string $effectiveEnd = null
    ): array {
        $isIndiv = $subject->is_individual;

        return [
            'subject_id'          => $subject->id,
            'subject_name'        => $subject->subjects,
            'status'              => $subject->status,
            'is_dropped'          => $isDropped,
            'dropped_date'        => $droppedDate?->toDateString(),
            'dropped_formatted'   => $droppedDate ? $droppedDate->format('d M Y') : null,
            'is_completed'        => $isCompleted,
            'completed_date'      => $completedDate?->toDateString(),
            'completed_formatted' => $completedDate ? $completedDate->format('d M Y') : null,
            'course_type'         => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
            'is_individual'       => $isIndiv,
            'batch'               => $batch,
            'joined_date'         => $joinedDate ? $joinedDate->toDateString() : null,
            'joined_formatted'    => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
            'schedule_string'     => $subject->formatted_schedule,
            'effective_start'     => $effectiveStart,
            'effective_end'       => $effectiveEnd,
            'regular_classes'     => 0,
            'regular_hours'       => 0.00,
            'extra_classes'       => 0,
            'extra_hours'         => 0.00,
            'billed_classes'      => 0,
            'billed_hours'        => 0.00,
            'hourly_rate'         => (float) ($subject->hourly_fee ?? 0),
            'amount'              => 0.00,
            'status_note'         => $statusNote,
            'class_sessions'      => [],
        ];
    }

    /**
     * Resolve schedule slots and duration per session in hours.
     */
    protected function resolveScheduleSlots(TuitionSubject $subject, ?Batch $batch): array
    {
        $slots = [];

        if ($subject->tuitionSchedules && $subject->tuitionSchedules->isNotEmpty()) {
            foreach ($subject->tuitionSchedules as $sched) {
                $duration = $this->calculateSlotDurationHours($sched->time_slot, $sched->start_time, $sched->end_time);
                $slots[] = [
                    'day'            => $sched->day,
                    'time_slot'      => $sched->time_slot,
                    'duration_hours' => $duration,
                ];
            }
            return $slots;
        }

        if (!empty($subject->schedules) && is_array($subject->schedules)) {
            foreach ($subject->schedules as $sched) {
                $day  = $sched['day'] ?? '';
                $slot = $sched['time_slot'] ?? '';
                if ($day) {
                    $duration = $this->calculateSlotDurationHours($slot);
                    $slots[] = [
                        'day'            => $day,
                        'time_slot'      => $slot,
                        'duration_hours' => $duration,
                    ];
                }
            }
            return $slots;
        }

        if (!empty($subject->days) && is_array($subject->days)) {
            $timeSlot = !empty($subject->time_slots) && is_array($subject->time_slots) ? $subject->time_slots[0] : '';
            $duration = $this->calculateSlotDurationHours($timeSlot);
            foreach ($subject->days as $d) {
                $slots[] = [
                    'day'            => $d,
                    'time_slot'      => $timeSlot,
                    'duration_hours' => $duration,
                ];
            }
            return $slots;
        }

        if ($batch && $batch->batchSchedules && $batch->batchSchedules->isNotEmpty()) {
            foreach ($batch->batchSchedules as $bs) {
                $duration = $this->calculateSlotDurationHours($bs->time_slot, $bs->start_time, $bs->end_time);
                $slots[] = [
                    'day'            => $bs->day,
                    'time_slot'      => $bs->time_slot,
                    'duration_hours' => $duration,
                ];
            }
            return $slots;
        }

        return $slots;
    }

    /**
     * Calculate duration of a session in decimal hours (e.g. "07:00 - 08:00" = 1.0 hr, "10:00 - 11:30" = 1.5 hr).
     */
    protected function calculateSlotDurationHours(?string $slot, ?string $start = null, ?string $end = null): float
    {
        if ($start && $end) {
            try {
                $startDt = Carbon::parse($start);
                $endDt   = Carbon::parse($end);
                $minutes = $endDt->diffInMinutes($startDt);
                if ($minutes > 0) {
                    return round($minutes / 60, 2);
                }
            } catch (\Exception $e) {
                // Ignore parse error
            }
        }

        if (!empty($slot)) {
            $parsed = Batch::parseSlotTimes($slot);
            if ($parsed && !empty($parsed['start_minutes']) && !empty($parsed['end_minutes'])) {
                $minutes = $parsed['end_minutes'] - $parsed['start_minutes'];
                if ($minutes > 0) {
                    return round($minutes / 60, 2);
                }
            }
        }

        return 1.00;
    }
}
