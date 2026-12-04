<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentMonthlySummaryService
{
    public function __construct(protected TuitionBillingService $billingService)
    {
    }

    /**
     * Build a complete monthly hours, attendance, and upcoming classes summary for a student.
     */
    public function getSummary(?StudentDetail $studentDetail, ?string $month = null): array
    {
        $targetMonth = $this->parseMonth($month);
        $monthStart = $targetMonth->copy()->startOfMonth();
        $monthEnd = $targetMonth->copy()->endOfMonth();
        $monthValue = $targetMonth->format('Y-m');
        $monthLabel = $targetMonth->format('F Y');
        $todayStr = Carbon::today()->toDateString();

        if (!$studentDetail) {
            return $this->emptySummary($monthValue, $monthLabel);
        }

        $studentDetail->loadMissing([
            'tuitionSubjects.tuitionSchedules',
            'tuitionSubjects.faculty.user',
            'tuitionSubjects.googleMeetLink',
            'tuitionSubjects.batches.batchSchedules',
            'tuitionSubjects.batches.faculty.user',
            'tuitionSubjects.batches.googleMeetLink',
        ]);

        $subjects = $studentDetail->tuitionSubjects ?? collect();
        if ($subjects->isEmpty()) {
            return $this->emptySummary($monthValue, $monthLabel);
        }

        // 1. Regular monthly hours & scheduled dates (prorated by joined/dropped/completed dates)
        $billingData = $this->billingService->calculateStudentBilling($studentDetail, $monthLabel);
        $coursesById = collect($billingData['courses'] ?? [])->keyBy('subject_id');

        // 2. Map student's subjects & enrolled batches
        $subjectMap = $subjects->keyBy('id');
        $subjectIds = $subjects->pluck('id')->all();

        $batchPivotRows = DB::table('batch_students')
            ->where('student_detail_id', $studentDetail->id)
            ->orWhereIn('tuition_subject_id', $subjectIds)
            ->get(['batch_id', 'tuition_subject_id']);

        $allBatchIds = $batchPivotRows->pluck('batch_id')->unique()->filter()->values()->all();
        $batchToSubjectIds = [];
        foreach ($batchPivotRows as $row) {
            if (!empty($row->batch_id) && !empty($row->tuition_subject_id)) {
                $batchToSubjectIds[(int) $row->batch_id][] = (int) $row->tuition_subject_id;
            }
        }
        foreach ($subjects as $subj) {
            foreach ($subj->batches as $batch) {
                $batchToSubjectIds[(int) $batch->id][] = (int) $subj->id;
            }
        }
        foreach ($batchToSubjectIds as $bId => $sIds) {
            $batchToSubjectIds[$bId] = array_values(array_unique($sIds));
        }

        // 3. Fetch all DailyClassSessions in the target month for this student
        $sessions = $this->fetchMonthlySessions($studentDetail, $monthStart, $monthEnd, $allBatchIds, $subjectIds);

        // Index sessions by date for fast slot matching
        $sessionsByDate = $sessions->groupBy(fn (DailyClassSession $s) => $s->session_date->toDateString());
        $consumedSessionIds = [];

        // Initialize aggregate counters
        $regularHours = 0.0;
        $regularClasses = 0;
        $extraHours = 0.0;
        $extraHourCount = 0;

        $attendedCount = 0;
        $presentCount = 0;
        $lateCount = 0;
        $attendedHours = 0.0;

        $absentCount = 0;
        $absentHours = 0.0;

        $upcomingCount = 0;
        $upcomingHours = 0.0;

        $cancelledCount = 0;
        $cancelledHours = 0.0;
        $pendingRescheduleCount = 0;
        $rescheduledCount = 0;

        $pendingMarkingCount = 0;
        $pendingMarkingHours = 0.0;

        $subjectBreakdown = [];
        $upcomingList = [];

        // Initialize per-subject accumulator
        foreach ($subjects as $subj) {
            $courseCalc = $coursesById->get($subj->id);
            $schedHours = (float) ($courseCalc['regular_hours'] ?? 0);
            $schedClasses = (int) ($courseCalc['regular_classes'] ?? 0);

            // Include subjects that are active OR have scheduled hours/sessions in this month
            $subjectBreakdown[$subj->id] = [
                'subject_id'       => $subj->id,
                'subject_name'     => $subj->subjects,
                'curriculum'       => $subj->curriculum,
                'grade'            => $subj->grade,
                'status'           => $subj->status,
                'course_type'      => $subj->is_individual ? '1-on-1' : ('Batch: ' . ($subj->assigned_batch?->batch_code ?? 'Class')),
                'faculty_name'     => $subj->faculty?->user?->name ?? $subj->assigned_batch?->faculty?->user?->name ?? 'Assigned Faculty',
                'scheduled_hours'  => round($schedHours, 2),
                'extra_hours'      => 0.0,
                'total_hours'      => round($schedHours, 2),
                'attended_hours'   => 0.0,
                'upcoming_hours'   => 0.0,
                'scheduled_count'  => $schedClasses,
                'attended_count'   => 0,
                'absent_count'     => 0,
                'upcoming_count'   => 0,
                'cancelled_count'  => 0,
                'attendance_rate'  => 0.0,
                'completion_pct'   => 0.0,
                '_has_activity'    => ($subj->status === 'active' || $schedClasses > 0),
            ];

            $regularHours += $schedHours;
            $regularClasses += $schedClasses;
        }

        // 4. Reconcile scheduled regular occurrences against DailyClassSession records
        foreach ($subjects as $subj) {
            $courseCalc = $coursesById->get($subj->id);
            $classSessions = $courseCalc['class_sessions'] ?? [];
            $subjBatchIds = $subj->batches->pluck('id')->map(fn ($id) => (int) $id)->all();

            foreach ($classSessions as $occ) {
                $occDate = $occ['date'];
                $occSlot = (string) ($occ['slot'] ?? '');
                $occHours = (float) ($occ['hours'] ?? 1.0);

                $matchedSession = $this->matchSessionForOccurrence(
                    $sessionsByDate->get($occDate, collect()),
                    $consumedSessionIds,
                    $subj->id,
                    $subjBatchIds,
                    $occSlot
                );

                if ($matchedSession) {
                    $consumedSessionIds[$matchedSession->id] = true;
                    $classified = $this->classifySession($matchedSession, $studentDetail->id, $todayStr);
                    $duration = $classified['hours'];

                    $this->applyClassification(
                        $classified,
                        $duration,
                        $subj->id,
                        $subjectBreakdown,
                        $attendedCount,
                        $presentCount,
                        $lateCount,
                        $attendedHours,
                        $absentCount,
                        $absentHours,
                        $upcomingCount,
                        $upcomingHours,
                        $cancelledCount,
                        $cancelledHours,
                        $pendingRescheduleCount,
                        $rescheduledCount,
                        $pendingMarkingCount,
                        $pendingMarkingHours
                    );

                    if ($classified['bucket'] === 'upcoming') {
                        $upcomingList[] = $this->buildUpcomingItemFromSession($matchedSession, $subj, $duration);
                    }
                } else {
                    // No DailyClassSession row synced yet for this scheduled date
                    if ($occDate >= $todayStr) {
                        $upcomingCount++;
                        $upcomingHours += $occHours;
                        $subjectBreakdown[$subj->id]['upcoming_count']++;
                        $subjectBreakdown[$subj->id]['upcoming_hours'] = round($subjectBreakdown[$subj->id]['upcoming_hours'] + $occHours, 2);
                        $subjectBreakdown[$subj->id]['_has_activity'] = true;

                        $upcomingList[] = $this->buildUpcomingItemFromSchedule($subj, $occDate, $occ['day'] ?? '', $occSlot, $occHours);
                    } else {
                        $pendingMarkingCount++;
                        $pendingMarkingHours += $occHours;
                    }
                }
            }
        }

        // 5. Process remaining unmatched DailyClassSessions (extra hours, rescheduled makeups, ad-hoc sessions)
        foreach ($sessions as $session) {
            if (isset($consumedSessionIds[$session->id])) {
                continue;
            }

            $resolvedSubjectId = $this->resolveSubjectIdForSession($session, $subjectMap, $batchToSubjectIds);
            $resolvedSubject = $resolvedSubjectId ? $subjectMap->get($resolvedSubjectId) : null;

            // Skip batch sessions for dates outside this student's active window unless student has an attendance record
            $hasStudentRow = $session->studentAttendances->isNotEmpty();
            if ($resolvedSubject && !$hasStudentRow && !$this->isDateWithinSubjectWindow($session->session_date, $resolvedSubject)) {
                continue;
            }

            $classified = $this->classifySession($session, $studentDetail->id, $todayStr);
            $duration = $classified['hours'];

            if ($session->is_extra_hour && $session->status !== 'cancelled') {
                $extraHours += $duration;
                $extraHourCount++;
                if ($resolvedSubjectId && isset($subjectBreakdown[$resolvedSubjectId])) {
                    $subjectBreakdown[$resolvedSubjectId]['extra_hours'] = round($subjectBreakdown[$resolvedSubjectId]['extra_hours'] + $duration, 2);
                    $subjectBreakdown[$resolvedSubjectId]['total_hours'] = round($subjectBreakdown[$resolvedSubjectId]['total_hours'] + $duration, 2);
                }
            }

            $this->applyClassification(
                $classified,
                $duration,
                $resolvedSubjectId,
                $subjectBreakdown,
                $attendedCount,
                $presentCount,
                $lateCount,
                $attendedHours,
                $absentCount,
                $absentHours,
                $upcomingCount,
                $upcomingHours,
                $cancelledCount,
                $cancelledHours,
                $pendingRescheduleCount,
                $rescheduledCount,
                $pendingMarkingCount,
                $pendingMarkingHours
            );

            if ($classified['bucket'] === 'upcoming') {
                $upcomingList[] = $this->buildUpcomingItemFromSession($session, $resolvedSubject, $duration);
            }
        }

        // 6. Finalize aggregate totals & percentages
        $totalHours = round($regularHours + $extraHours, 2);
        $attendedHours = round($attendedHours, 2);
        $upcomingHours = round($upcomingHours, 2);
        $absentHours = round($absentHours, 2);
        $cancelledHours = round($cancelledHours, 2);
        $pendingMarkingHours = round($pendingMarkingHours, 2);

        $totalMarkedClasses = $attendedCount + $absentCount;
        $attendanceRate = $totalMarkedClasses > 0 ? round(($attendedCount / $totalMarkedClasses) * 100, 1) : 0.0;
        $completionPct = $totalHours > 0 ? min(100.0, round(($attendedHours / $totalHours) * 100, 1)) : 0.0;
        $totalClasses = $regularClasses + $extraHourCount;

        // Filter & compute rates for per-subject breakdown
        $filteredSubjects = [];
        foreach ($subjectBreakdown as $item) {
            if (!$item['_has_activity'] && $item['attended_count'] === 0 && $item['extra_hours'] <= 0) {
                continue;
            }
            $subMarked = $item['attended_count'] + $item['absent_count'];
            $item['attendance_rate'] = $subMarked > 0 ? round(($item['attended_count'] / $subMarked) * 100, 1) : 0.0;
            $item['completion_pct'] = $item['total_hours'] > 0
                ? min(100.0, round(($item['attended_hours'] / $item['total_hours']) * 100, 1))
                : 0.0;
            unset($item['_has_activity']);
            $filteredSubjects[] = $item;
        }

        // Sort upcoming classes chronologically and take top 6
        usort($upcomingList, function (array $a, array $b) {
            $dateCmp = strcmp($a['date'], $b['date']);
            if ($dateCmp !== 0) {
                return $dateCmp;
            }
            return ($a['start_minutes'] ?? 0) <=> ($b['start_minutes'] ?? 0);
        });
        $upcomingList = array_slice($upcomingList, 0, 6);

        return [
            'month_value' => $monthValue,
            'month_label' => $monthLabel,
            'is_current_month' => $monthValue === Carbon::now()->format('Y-m'),
            'hours' => [
                'total_hours'           => $totalHours,
                'regular_hours'         => round($regularHours, 2),
                'extra_hours'           => round($extraHours, 2),
                'attended_hours'        => $attendedHours,
                'upcoming_hours'        => $upcomingHours,
                'absent_hours'          => $absentHours,
                'cancelled_hours'       => $cancelledHours,
                'pending_marking_hours' => $pendingMarkingHours,
                'completion_percentage' => $completionPct,
            ],
            'counts' => [
                'total_classes'           => $totalClasses,
                'regular_classes'         => $regularClasses,
                'extra_hour_count'        => $extraHourCount,
                'attended_count'          => $attendedCount,
                'present_count'           => $presentCount,
                'late_count'              => $lateCount,
                'absent_count'            => $absentCount,
                'upcoming_count'          => $upcomingCount,
                'cancelled_count'         => $cancelledCount,
                'rescheduled_count'       => $rescheduledCount,
                'pending_reschedule_count'=> $pendingRescheduleCount,
                'pending_marking_count'   => $pendingMarkingCount,
                'total_marked_classes'    => $totalMarkedClasses,
                'attendance_rate'         => $attendanceRate,
            ],
            'subjects'      => $filteredSubjects,
            'upcoming_list' => $upcomingList,
            'chart'         => [
                'hours_series' => [
                    $attendedHours,
                    $upcomingHours,
                    $absentHours,
                    $pendingMarkingHours,
                ],
                'hours_labels' => [
                    'Attended Hrs',
                    'Upcoming Hrs',
                    'Missed / Absent Hrs',
                    'Pending Update Hrs',
                ],
                'counts_series' => [
                    $attendedCount,
                    $upcomingCount,
                    $absentCount,
                    $cancelledCount,
                ],
            ],
        ];
    }

    /**
     * Fetch all DailyClassSession records for a student inside a date window.
     */
    protected function fetchMonthlySessions(
        StudentDetail $studentDetail,
        Carbon $monthStart,
        Carbon $monthEnd,
        array $batchIds,
        array $subjectIds
    ): Collection {
        return DailyClassSession::query()
            ->whereDate('session_date', '>=', $monthStart->toDateString())
            ->whereDate('session_date', '<=', $monthEnd->toDateString())
            ->where(function ($q) use ($batchIds, $subjectIds, $studentDetail) {
                $hasCondition = false;

                if (!empty($batchIds)) {
                    $q->where(function ($bq) use ($batchIds) {
                        $bq->where('class_type', 'batch')
                            ->where('is_extra_hour', false)
                            ->whereIn('batch_id', $batchIds);
                    });
                    $hasCondition = true;
                }

                if (!empty($subjectIds)) {
                    $method = $hasCondition ? 'orWhere' : 'where';
                    $q->$method(function ($tq) use ($subjectIds) {
                        $tq->whereIn('tuition_subject_id', $subjectIds);
                    });
                    $hasCondition = true;
                }

                $method = $hasCondition ? 'orWhere' : 'where';
                $q->$method(function ($eq) use ($studentDetail) {
                    $eq->where('is_extra_hour', true)
                        ->whereHas('dailyClassSessionStudents', function ($sq) use ($studentDetail) {
                            $sq->where('student_detail_id', $studentDetail->id);
                        });
                });
            })
            ->with([
                'faculty.user',
                'batch.googleMeetLink',
                'tuitionSubject.googleMeetLink',
                'studentAttendances' => function ($sq) use ($studentDetail) {
                    $sq->where('student_detail_id', $studentDetail->id);
                },
            ])
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get();
    }

    /**
     * Match a scheduled date+slot occurrence to a DailyClassSession on that date.
     */
    protected function matchSessionForOccurrence(
        Collection $dateSessions,
        array $consumedIds,
        int $subjectId,
        array $subjBatchIds,
        string $occSlot
    ): ?DailyClassSession {
        $candidates = $dateSessions->filter(function (DailyClassSession $s) use ($consumedIds, $subjectId, $subjBatchIds) {
            if (isset($consumedIds[$s->id]) || $s->is_extra_hour) {
                return false;
            }
            if ((int) $s->tuition_subject_id === $subjectId) {
                return true;
            }
            return $s->class_type === 'batch' && in_array((int) $s->batch_id, $subjBatchIds, true);
        });

        if ($candidates->isEmpty()) {
            return null;
        }

        // Prefer exact slot match
        $normalizedOcc = $this->normalizeSlotKey($occSlot);
        $exact = $candidates->first(fn (DailyClassSession $s) => $this->normalizeSlotKey((string) $s->time_slot) === $normalizedOcc);
        if ($exact) {
            return $exact;
        }

        // Fall back to first candidate on that date for this subject/batch
        return $candidates->first();
    }

    /**
     * Classify a DailyClassSession into attended, absent, upcoming, cancelled, or pending_marking.
     */
    protected function classifySession(DailyClassSession $session, int $studentDetailId, string $todayStr): array
    {
        $hours = $this->calculateDurationHours($session->time_slot, $session->start_time, $session->end_time);
        $dateStr = $session->session_date->toDateString();
        $att = $session->studentAttendances->firstWhere('student_detail_id', $studentDetailId);
        $attStatus = $att?->attendance_status;

        if ($session->status === 'cancelled') {
            return [
                'bucket' => 'cancelled',
                'sub'    => $session->rescheduled_to_session_id ? 'rescheduled' : 'pending_reschedule',
                'hours'  => $hours,
            ];
        }

        if ($attStatus === 'present' || $attStatus === 'late') {
            return [
                'bucket' => 'attended',
                'sub'    => $attStatus,
                'hours'  => $hours,
            ];
        }

        if ($attStatus === 'absent' || $session->attendance_taken) {
            return [
                'bucket' => 'absent',
                'sub'    => 'absent',
                'hours'  => $hours,
            ];
        }

        if ($dateStr >= $todayStr) {
            return [
                'bucket' => 'upcoming',
                'sub'    => $session->is_rescheduled ? 'rescheduled' : 'scheduled',
                'hours'  => $hours,
            ];
        }

        return [
            'bucket' => 'pending_marking',
            'sub'    => 'pending_marking',
            'hours'  => $hours,
        ];
    }

    /**
     * Increment aggregate and per-subject counters for a classified session.
     */
    protected function applyClassification(
        array $classified,
        float $duration,
        ?int $subjectId,
        array &$subjectBreakdown,
        int &$attendedCount,
        int &$presentCount,
        int &$lateCount,
        float &$attendedHours,
        int &$absentCount,
        float &$absentHours,
        int &$upcomingCount,
        float &$upcomingHours,
        int &$cancelledCount,
        float &$cancelledHours,
        int &$pendingRescheduleCount,
        int &$rescheduledCount,
        int &$pendingMarkingCount,
        float &$pendingMarkingHours
    ): void {
        $hasSub = $subjectId !== null && isset($subjectBreakdown[$subjectId]);
        if ($hasSub) {
            $subjectBreakdown[$subjectId]['_has_activity'] = true;
        }

        switch ($classified['bucket']) {
            case 'attended':
                $attendedCount++;
                $attendedHours += $duration;
                if ($classified['sub'] === 'late') {
                    $lateCount++;
                } else {
                    $presentCount++;
                }
                if ($hasSub) {
                    $subjectBreakdown[$subjectId]['attended_count']++;
                    $subjectBreakdown[$subjectId]['attended_hours'] = round($subjectBreakdown[$subjectId]['attended_hours'] + $duration, 2);
                }
                break;

            case 'absent':
                $absentCount++;
                $absentHours += $duration;
                if ($hasSub) {
                    $subjectBreakdown[$subjectId]['absent_count']++;
                }
                break;

            case 'upcoming':
                $upcomingCount++;
                $upcomingHours += $duration;
                if ($hasSub) {
                    $subjectBreakdown[$subjectId]['upcoming_count']++;
                    $subjectBreakdown[$subjectId]['upcoming_hours'] = round($subjectBreakdown[$subjectId]['upcoming_hours'] + $duration, 2);
                }
                break;

            case 'cancelled':
                $cancelledCount++;
                $cancelledHours += $duration;
                if ($classified['sub'] === 'rescheduled') {
                    $rescheduledCount++;
                } else {
                    $pendingRescheduleCount++;
                }
                if ($hasSub) {
                    $subjectBreakdown[$subjectId]['cancelled_count']++;
                }
                break;

            case 'pending_marking':
                $pendingMarkingCount++;
                $pendingMarkingHours += $duration;
                break;
        }
    }

    protected function resolveSubjectIdForSession(DailyClassSession $session, Collection $subjectMap, array $batchToSubjectIds): ?int
    {
        if ($session->tuition_subject_id && $subjectMap->has($session->tuition_subject_id)) {
            return (int) $session->tuition_subject_id;
        }
        if ($session->batch_id && isset($batchToSubjectIds[(int) $session->batch_id])) {
            return $batchToSubjectIds[(int) $session->batch_id][0] ?? null;
        }
        return null;
    }

    protected function isDateWithinSubjectWindow(Carbon $date, TuitionSubject $subject): bool
    {
        $day = $date->copy()->startOfDay();
        if ($subject->joined_date && $day->lt(Carbon::parse($subject->joined_date)->startOfDay())) {
            return false;
        }
        if ($subject->status === 'dropped') {
            $dropDate = $subject->dropped_date
                ? Carbon::parse($subject->dropped_date)->startOfDay()
                : ($subject->updated_at ? $subject->updated_at->copy()->startOfDay() : null);
            if ($dropDate && $day->gt($dropDate)) {
                return false;
            }
        }
        if ($subject->status === 'completed') {
            $compDate = $subject->completed_date
                ? Carbon::parse($subject->completed_date)->startOfDay()
                : ($subject->updated_at ? $subject->updated_at->copy()->startOfDay() : null);
            if ($compDate && $day->gt($compDate)) {
                return false;
            }
        }
        return true;
    }

    protected function buildUpcomingItemFromSession(DailyClassSession $session, ?TuitionSubject $subject, float $duration): array
    {
        $date = $session->session_date->copy();
        $slot = $session->time_slot ?: trim("{$session->start_time} - {$session->end_time}", ' -');
        $parsed = $slot ? Batch::parseSlotTimes($slot) : null;

        $meetModel = $session->class_type === 'batch'
            ? $session->batch?->googleMeetLink
            : ($session->tuitionSubject?->effective_meet_link ?? $subject?->effective_meet_link);
        $meetLink = ($meetModel && $meetModel->isReal()) ? $meetModel->meet_link : null;

        $facultyName = $session->faculty?->user?->name
            ?? $subject?->faculty?->user?->name
            ?? $subject?->assigned_batch?->faculty?->user?->name
            ?? 'Assigned Faculty';

        return [
            'date'          => $date->toDateString(),
            'date_label'    => $date->format('d M'),
            'day'           => $session->day ?: $date->format('D'),
            'is_today'      => $date->isToday(),
            'time_slot'     => $slot ?: 'Scheduled',
            'start_minutes' => $parsed['start_minutes'] ?? 0,
            'hours'         => $duration,
            'subject_name'  => $subject?->subjects ?? $session->subject ?? 'Class Session',
            'faculty_name'  => $facultyName,
            'course_type'   => $session->class_type === 'batch'
                ? ('Batch: ' . ($session->batch?->batch_code ?? 'Group'))
                : '1-on-1',
            'is_extra_hour' => (bool) $session->is_extra_hour,
            'is_rescheduled'=> (bool) $session->is_rescheduled,
            'meet_link'     => $meetLink,
        ];
    }

    protected function buildUpcomingItemFromSchedule(
        TuitionSubject $subject,
        string $dateStr,
        string $dayName,
        string $slot,
        float $duration
    ): array {
        $date = Carbon::parse($dateStr);
        $parsed = $slot ? Batch::parseSlotTimes($slot) : null;
        $batch = $subject->assigned_batch;
        $meetModel = $subject->effective_meet_link;
        $meetLink = ($meetModel && $meetModel->isReal()) ? $meetModel->meet_link : null;

        $facultyName = $subject->faculty?->user?->name
            ?? $batch?->faculty?->user?->name
            ?? 'Assigned Faculty';

        return [
            'date'          => $date->toDateString(),
            'date_label'    => $date->format('d M'),
            'day'           => $dayName ?: $date->format('D'),
            'is_today'      => $date->isToday(),
            'time_slot'     => $slot ?: 'Scheduled',
            'start_minutes' => $parsed['start_minutes'] ?? 0,
            'hours'         => $duration,
            'subject_name'  => $subject->subjects,
            'faculty_name'  => $facultyName,
            'course_type'   => $subject->is_individual ? '1-on-1' : ('Batch: ' . ($batch?->batch_code ?? 'Group')),
            'is_extra_hour' => false,
            'is_rescheduled'=> false,
            'meet_link'     => $meetLink,
        ];
    }

    protected function calculateDurationHours(?string $slot, ?string $start = null, ?string $end = null): float
    {
        if ($start && $end) {
            try {
                $startDt = Carbon::parse($start);
                $endDt = Carbon::parse($end);
                $minutes = $startDt->diffInMinutes($endDt, false);
                if ($minutes <= 0) {
                    $minutes += 1440;
                }
                if ($minutes > 0 && $minutes < 1440) {
                    return round($minutes / 60, 2);
                }
            } catch (\Exception $e) {
                // Fall back to slot parsing
            }
        }

        if (!empty($slot)) {
            $parsed = Batch::parseSlotTimes($slot);
            if ($parsed && isset($parsed['start_minutes'], $parsed['end_minutes'])) {
                $minutes = $parsed['end_minutes'] - $parsed['start_minutes'];
                if ($minutes > 0) {
                    return round($minutes / 60, 2);
                }
            }
        }

        return 1.0;
    }

    protected function normalizeSlotKey(string $slot): string
    {
        $parsed = Batch::parseSlotTimes($slot);
        if ($parsed) {
            return $parsed['start_time'] . '-' . $parsed['end_time'];
        }
        return strtolower(preg_replace('/\s+/', '', $slot));
    }

    protected function parseMonth(?string $month): Carbon
    {
        if (!empty($month)) {
            try {
                if (preg_match('/^\d{4}-\d{2}$/', $month)) {
                    return Carbon::createFromFormat('Y-m', $month)->startOfMonth();
                }
                return Carbon::parse($month)->startOfMonth();
            } catch (\Exception $e) {
                // Fall through to current month
            }
        }
        return Carbon::now()->startOfMonth();
    }

    protected function emptySummary(string $monthValue, string $monthLabel): array
    {
        return [
            'month_value'      => $monthValue,
            'month_label'      => $monthLabel,
            'is_current_month' => $monthValue === Carbon::now()->format('Y-m'),
            'hours' => [
                'total_hours'           => 0.0,
                'regular_hours'         => 0.0,
                'extra_hours'           => 0.0,
                'attended_hours'        => 0.0,
                'upcoming_hours'        => 0.0,
                'absent_hours'          => 0.0,
                'cancelled_hours'       => 0.0,
                'pending_marking_hours' => 0.0,
                'completion_percentage' => 0.0,
            ],
            'counts' => [
                'total_classes'            => 0,
                'regular_classes'          => 0,
                'extra_hour_count'         => 0,
                'attended_count'           => 0,
                'present_count'            => 0,
                'late_count'               => 0,
                'absent_count'             => 0,
                'upcoming_count'           => 0,
                'cancelled_count'          => 0,
                'rescheduled_count'        => 0,
                'pending_reschedule_count' => 0,
                'pending_marking_count'    => 0,
                'total_marked_classes'     => 0,
                'attendance_rate'          => 0.0,
            ],
            'subjects'      => [],
            'upcoming_list' => [],
            'chart' => [
                'hours_series'  => [0.0, 0.0, 0.0, 0.0],
                'hours_labels'  => ['Attended Hrs', 'Upcoming Hrs', 'Missed / Absent Hrs', 'Pending Update Hrs'],
                'counts_series' => [0, 0, 0, 0],
            ],
        ];
    }
}
