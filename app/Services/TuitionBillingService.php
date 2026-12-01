<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class TuitionBillingService
{
    /**
     * Compute full prorated billing breakdown for a student for a specific month.
     *
     * @param StudentDetail $student
     * @param string $billingMonth E.g. "October 2026"
     * @return array
     */
    public function calculateStudentBilling(StudentDetail $student, string $billingMonth): array
    {
        $monthDate = Carbon::createFromFormat('F Y', $billingMonth)->startOfMonth();
        $monthStart = $monthDate->copy()->startOfMonth();
        $monthEnd   = $monthDate->copy()->endOfMonth(); // Full month class calculation window
        $dueDate    = $monthDate->copy()->day(10);      // Tuition fee due on 10th of the month

        $coursesBreakdown = [];
        $totalHours = 0.00;
        $totalClasses = 0;
        $totalPayable = 0.00;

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

            $subjectCalculation = $this->calculateSubjectHoursAndAmount($subject, $monthStart, $monthEnd);
            $coursesBreakdown[] = $subjectCalculation;

            $totalHours   += $subjectCalculation['billed_hours'];
            $totalClasses += $subjectCalculation['billed_classes'];
            $totalPayable += $subjectCalculation['amount'];
        }

        // Payments already recorded for this month
        $monthPayments = $student->tuitionPayments->filter(fn($p) => $p->payment_month === $billingMonth);
        $totalPaid = (float) $monthPayments->where('payment_status', 'paid')->sum('amount');
        $totalPending = (float) $monthPayments->where('payment_status', 'pending')->sum('amount');

        $remainingDue = max(0.00, round($totalPayable - $totalPaid, 2));

        $status = 'unpaid';
        if ($totalPayable <= 0) {
            $status = count($coursesBreakdown) > 0 ? 'paid' : 'no_courses';
        } elseif ($totalPaid >= $totalPayable) {
            $status = 'paid';
        } elseif ($totalPaid > 0) {
            $status = 'partial';
        } elseif ($totalPending > 0) {
            $status = 'pending';
        }

        return [
            'student_id'       => $student->id,
            'student_name'     => $student->student_name,
            'enrollment_no'    => $student->enrollment_number,
            'phone'            => $student->phone_number,
            'billing_month'    => $billingMonth,
            'month_start'      => $monthStart->toDateString(),
            'month_end'        => $monthEnd->toDateString(),
            'due_date'         => $dueDate->toDateString(),
            'due_date_formatted' => $dueDate->format('d M Y'),
            'courses'          => $coursesBreakdown,
            'total_classes'    => $totalClasses,
            'total_hours'      => round($totalHours, 2),
            'total_payable'    => round($totalPayable, 2),
            'total_paid'       => round($totalPaid, 2),
            'remaining_due'    => $remainingDue,
            'payment_status'   => $status,
        ];
    }

    /**
     * Calculate billed hours, classes, and amount for a single subject from its joined date to month end.
     */
    public function calculateSubjectHoursAndAmount(TuitionSubject $subject, Carbon $monthStart, Carbon $monthEnd): array
    {
        $joinedDate = $subject->joined_date ? Carbon::parse($subject->joined_date)->startOfDay() : null;
        $batch = $subject->assigned_batch;
        $isIndiv = $subject->is_individual;
        $isDropped = ($subject->status === 'dropped');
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
            return [
                'subject_id'       => $subject->id,
                'subject_name'     => $subject->subjects,
                'status'           => $subject->status,
                'is_dropped'       => $isDropped,
                'dropped_date'     => $droppedDate?->toDateString(),
                'is_completed'     => $isCompleted,
                'completed_date'   => $completedDate?->toDateString(),
                'course_type'      => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
                'is_individual'    => $isIndiv,
                'batch'            => $batch,
                'joined_date'      => $joinedDate ? $joinedDate->toDateString() : null,
                'joined_formatted' => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
                'schedule_string'  => $subject->formatted_schedule,
                'effective_start'  => null,
                'effective_end'    => null,
                'billed_classes'   => 0,
                'billed_hours'     => 0.00,
                'hourly_rate'      => (float) ($subject->hourly_fee ?? 0),
                'amount'           => 0.00,
                'status_note'      => 'Joining in future month',
            ];
        }

        // If dropped before this month started, 0 hours billed this month
        if ($isDropped && $droppedDate && $droppedDate->lt($monthStart)) {
            return [
                'subject_id'       => $subject->id,
                'subject_name'     => $subject->subjects,
                'status'           => $subject->status,
                'is_dropped'       => true,
                'dropped_date'     => $droppedDate->toDateString(),
                'is_completed'     => false,
                'completed_date'   => null,
                'course_type'      => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
                'is_individual'    => $isIndiv,
                'batch'            => $batch,
                'joined_date'      => $joinedDate ? $joinedDate->toDateString() : null,
                'joined_formatted' => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
                'schedule_string'  => $subject->formatted_schedule,
                'effective_start'  => null,
                'effective_end'    => null,
                'billed_classes'   => 0,
                'billed_hours'     => 0.00,
                'hourly_rate'      => (float) ($subject->hourly_fee ?? 0),
                'amount'           => 0.00,
                'status_note'      => 'Dropped before this month',
            ];
        }

        // If completed before this month started, 0 hours billed this month
        if ($isCompleted && $completedDate && $completedDate->lt($monthStart)) {
            return [
                'subject_id'       => $subject->id,
                'subject_name'     => $subject->subjects,
                'status'           => $subject->status,
                'is_dropped'       => false,
                'dropped_date'     => null,
                'is_completed'     => true,
                'completed_date'   => $completedDate->toDateString(),
                'course_type'      => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
                'is_individual'    => $isIndiv,
                'batch'            => $batch,
                'joined_date'      => $joinedDate ? $joinedDate->toDateString() : null,
                'joined_formatted' => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
                'schedule_string'  => $subject->formatted_schedule,
                'effective_start'  => null,
                'effective_end'    => null,
                'billed_classes'   => 0,
                'billed_hours'     => 0.00,
                'hourly_rate'      => (float) ($subject->hourly_fee ?? 0),
                'amount'           => 0.00,
                'status_note'      => 'Completed before this month',
            ];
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

        // If joined after dropped/completed date or outside active window
        if ($effectiveStart->gt($effectiveEnd)) {
            return [
                'subject_id'       => $subject->id,
                'subject_name'     => $subject->subjects,
                'status'           => $subject->status,
                'is_dropped'       => $isDropped,
                'dropped_date'     => $droppedDate?->toDateString(),
                'is_completed'     => $isCompleted,
                'completed_date'   => $completedDate?->toDateString(),
                'course_type'      => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
                'is_individual'    => $isIndiv,
                'batch'            => $batch,
                'joined_date'      => $joinedDate ? $joinedDate->toDateString() : null,
                'joined_formatted' => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
                'schedule_string'  => $subject->formatted_schedule,
                'effective_start'  => $effectiveStart->format('d M Y'),
                'effective_end'    => $effectiveEnd->format('d M Y'),
                'billed_classes'   => 0,
                'billed_hours'     => 0.00,
                'hourly_rate'      => (float) ($subject->hourly_fee ?? 0),
                'amount'           => 0.00,
                'status_note'      => $isDropped ? 'Dropped before active classes in this month' : ($isCompleted ? 'Completed before active classes in this month' : 'No billable period in this month'),
            ];
        }

        // Extract scheduled days and session durations
        $scheduleSlots = $this->resolveScheduleSlots($subject, $batch);

        $regularClasses = 0;
        $regularHours = 0.00;
        $classesDates = [];

        if (!empty($scheduleSlots)) {
            $period = CarbonPeriod::create($effectiveStart, $effectiveEnd);
            foreach ($period as $date) {
                $dayName = $date->format('l'); // e.g. "Saturday", "Sunday"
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

        // Include non-cancelled Extra Hour sessions within [effectiveStart, effectiveEnd]
        $extraSessions = DailyClassSession::where('tuition_subject_id', $subject->id)
            ->where('is_extra_hour', true)
            ->where('status', '!=', 'cancelled')
            ->whereDate('session_date', '>=', $effectiveStart->toDateString())
            ->whereDate('session_date', '<=', $effectiveEnd->toDateString())
            ->orderBy('session_date')
            ->get();

        $extraClasses = 0;
        $extraHours = 0.00;

        foreach ($extraSessions as $extraSession) {
            $duration = $this->calculateSlotDurationHours(
                $extraSession->time_slot,
                $extraSession->start_time,
                $extraSession->end_time
            );
            $extraClasses++;
            $extraHours += $duration;
            $classesDates[] = [
                'date'     => $extraSession->session_date->format('Y-m-d'),
                'day'      => $extraSession->day ?: $extraSession->session_date->format('l'),
                'hours'    => $duration,
                'slot'     => $extraSession->time_slot,
                'is_extra' => true,
            ];
        }

        $billedClasses = $regularClasses + $extraClasses;
        $billedHours = round($regularHours + $extraHours, 2);

        $hourlyRate = (float) ($subject->hourly_fee ?? 0);
        $amount = 0.00;

        if ($hourlyRate > 0) {
            $amount = round($billedHours * $hourlyRate, 2);
        } elseif (!empty($subject->monthly_fee) && floatval($subject->monthly_fee) > 0) {
            // Prorated by calendar days if fixed monthly fee
            $totalDaysInMonth = $monthStart->daysInMonth;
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
            'course_type'      => $isIndiv ? '1-on-1 Individual' : ('Batch: ' . ($batch?->batch_code ?? 'Class')),
            'is_individual'    => $isIndiv,
            'batch'            => $batch,
            'joined_date'      => $joinedDate ? $joinedDate->toDateString() : null,
            'joined_formatted' => $joinedDate ? $joinedDate->format('d M Y') : 'N/A',
            'schedule_string'  => $subject->formatted_schedule ?: ($batch?->formatted_schedule ?? 'Schedule not set'),
            'effective_start'  => $effectiveStart->format('d M Y'),
            'effective_end'    => $effectiveEnd->format('d M Y'),
            'regular_classes'  => $regularClasses,
            'regular_hours'    => round($regularHours, 2),
            'extra_classes'    => $extraClasses,
            'extra_hours'      => round($extraHours, 2),
            'billed_classes'   => $billedClasses,
            'billed_hours'     => $billedHours,
            'hourly_rate'      => $hourlyRate,
            'amount'           => $amount,
            'status_note'      => $statusNote,
            'class_sessions'   => $classesDates,
        ];
    }

    /**
     * Resolve schedule slots and duration per session in hours.
     */
    protected function resolveScheduleSlots(TuitionSubject $subject, ?Batch $batch): array
    {
        $slots = [];

        // 1. Check tuition_subject_schedules relation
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

        // 2. Check JSON schedules on TuitionSubject
        if (!empty($subject->schedules) && is_array($subject->schedules)) {
            foreach ($subject->schedules as $sched) {
                $day = $sched['day'] ?? '';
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

        // 3. Check JSON days and time_slots on TuitionSubject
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

        // 4. Batch schedule fallback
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
                $endDt = Carbon::parse($end);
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

        return 1.00; // Default 1 hour per session
    }
}
