<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\Faculty;
use App\Models\StudentDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ClassRescheduleService
{
    protected Msg91WhatsAppService $whatsAppService;

    public function __construct(Msg91WhatsAppService $whatsAppService)
    {
        $this->whatsAppService = $whatsAppService;
    }

    /**
     * Get candidate time slots and evaluate mutual availability of Faculty and Student(s) for a given date.
     */
    public function getAvailableSlotsForDate(DailyClassSession $session, string $targetDate): array
    {
        try {
            $carbonDate = Carbon::parse($targetDate);
        } catch (\Throwable $e) {
            return [
                'success' => false,
                'message' => 'Invalid target date provided.',
                'slots'   => [],
            ];
        }

        $formattedDate = $carbonDate->format('Y-m-d');
        $dayName = $carbonDate->format('l'); // e.g. Friday
        $displayDate = $carbonDate->format('d M Y');

        // Load necessary relationships
        $session->loadMissing([
            'faculty.user',
            'tuitionSubject.studentDetail',
            'tuitionSubject.googleMeetLink',
            'batch.studentDetails',
            'batch.tuitionSubjects.studentDetail',
            'batch.googleMeetLink',
        ]);

        $faculty = $session->faculty;
        $facultyName = $faculty?->user?->name ?? 'Faculty Staff';
        $meetLink = $session->meet_link ?? 'No Google Meet link assigned';

        // 1. Generate standard candidate slots (1-hour slots from 07:00 to 22:00)
        $candidateSlots = $this->getCandidateSlots();

        // 2. Gather Faculty Occupied Slots on Target Date
        $facultyOccupiedSlots = $this->getFacultyOccupiedSlotsOnDate($faculty, $formattedDate, $dayName, $session->id);

        // 3. Gather Student(s) Occupied Slots on Target Date
        $studentOccupiedData = $this->getStudentOccupiedSlotsOnDate($session, $formattedDate, $dayName);

        // Faculty custom available slots restriction (if configured)
        $facultyAvailSlots = is_array($faculty?->available_slots) ? $faculty->available_slots : [];

        // 4. Evaluate each slot for mutual availability
        $slotResults = [];
        $availableCount = 0;

        foreach ($candidateSlots as $slot) {
            $slotString = $slot['time_slot'];
            $facultyConflictReason = null;
            $studentConflictReason = null;

            // Check Faculty Custom Availability Preference (if faculty has configured available_slots)
            if (!empty($facultyAvailSlots)) {
                $slotKey = "{$dayName}_{$slotString}";
                if (!in_array($slotKey, $facultyAvailSlots)) {
                    $facultyConflictReason = "{$facultyName} is not marked available for {$dayName} ({$slotString}) in working hours.";
                }
            }

            // Check Faculty Schedule Overlaps
            if (!$facultyConflictReason) {
                foreach ($facultyOccupiedSlots as $occ) {
                    if (Batch::slotsOverlap($slotString, $occ['time_slot'])) {
                        $facultyConflictReason = "{$facultyName} is occupied with '{$occ['title']}' ({$occ['time_slot']}).";
                        break;
                    }
                }
            }

            // Check Student(s) Schedule Overlaps
            foreach ($studentOccupiedData['occupied_slots'] as $stOcc) {
                if (Batch::slotsOverlap($slotString, $stOcc['time_slot'])) {
                    $studentConflictReason = "{$stOcc['student_name']} has a conflicting session: '{$stOcc['title']}' ({$stOcc['time_slot']}).";
                    break;
                }
            }

            $isAvailable = empty($facultyConflictReason) && empty($studentConflictReason);
            if ($isAvailable) {
                $availableCount++;
                $conflictType = 'none';
                $reason = "Both {$facultyName} and {$studentOccupiedData['summary_name']} are available.";
            } elseif ($facultyConflictReason && $studentConflictReason) {
                $conflictType = 'both_busy';
                $reason = "Both Faculty and Student have schedule conflicts at this time.";
            } elseif ($facultyConflictReason) {
                $conflictType = 'faculty_busy';
                $reason = $facultyConflictReason;
            } else {
                $conflictType = 'student_busy';
                $reason = $studentConflictReason;
            }

            $slotResults[] = [
                'time_slot'       => $slotString,
                'start_time'      => $slot['start_time'],
                'end_time'        => $slot['end_time'],
                'is_available'    => $isAvailable,
                'conflict_type'   => $conflictType,
                'conflict_reason' => $reason,
            ];
        }

        return [
            'success'         => true,
            'session_id'      => $session->id,
            'title'           => $session->title,
            'class_type'      => $session->class_type,
            'subject'         => $session->subject,
            'faculty_id'      => $faculty?->id,
            'faculty_name'    => $facultyName,
            'student_name'    => $studentOccupiedData['summary_name'],
            'meet_link'       => $meetLink,
            'has_meet_link'   => !empty($session->meet_link),
            'target_date'     => $formattedDate,
            'day_name'        => $dayName,
            'display_date'    => $displayDate,
            'available_count' => $availableCount,
            'total_slots'     => count($slotResults),
            'slots'           => $slotResults,
        ];
    }

    /**
     * Execute reschedule: atomically cancel original session and create new makeup session.
     */
    public function executeReschedule(
        DailyClassSession $session,
        string $targetDate,
        string $timeSlot,
        ?string $reason = null,
        ?int $userId = null,
        bool $sendWhatsApp = false
    ): array {
        // 1. Verify availability on target date and slot
        $availability = $this->getAvailableSlotsForDate($session, $targetDate);
        $matchedSlot = collect($availability['slots'])->firstWhere('time_slot', $timeSlot);

        if (!$matchedSlot || empty($matchedSlot['is_available'])) {
            $conflictMsg = $matchedSlot['conflict_reason'] ?? 'Selected time slot is not available for both Faculty and Student.';
            return [
                'success' => false,
                'message' => "Cannot reschedule: {$conflictMsg}",
            ];
        }

        $carbonDate = Carbon::parse($targetDate);
        $formattedDate = $carbonDate->format('Y-m-d');
        $dayName = $carbonDate->format('l');

        $parsedTimes = Batch::parseSlotTimes($timeSlot);
        $startTime = $parsedTimes ? $parsedTimes['start_time'] : null;
        $endTime = $parsedTimes ? $parsedTimes['end_time'] : null;

        $rescheduleNote = $reason ?: "Rescheduled to {$carbonDate->format('d M Y')} ({$timeSlot}).";

        return DB::transaction(function () use (
            $session,
            $formattedDate,
            $dayName,
            $timeSlot,
            $startTime,
            $endTime,
            $rescheduleNote,
            $userId,
            $sendWhatsApp
        ) {
            // 2. Update original session to cancelled with pointers
            $session->update([
                'status'            => 'cancelled',
                'reason'            => $rescheduleNote,
                'reschedule_reason' => $rescheduleNote,
                'status_updated_at' => Carbon::now(),
                'updated_by'        => $userId ?: $session->updated_by,
            ]);

            // 3. Create the new makeup DailyClassSession on target date
            $newSession = DailyClassSession::create([
                'session_date'                => $formattedDate,
                'faculty_id'                  => $session->faculty_id,
                'class_type'                  => $session->class_type,
                'batch_id'                    => $session->batch_id,
                'tuition_subject_id'          => $session->tuition_subject_id,
                'demo_class_id'               => $session->demo_class_id,
                'day'                         => $dayName,
                'time_slot'                   => $timeSlot,
                'start_time'                  => $startTime,
                'end_time'                    => $endTime,
                'subject'                     => $session->subject,
                'status'                      => 'available', // Makeup class is active and ready
                'is_rescheduled'              => true,
                'rescheduled_from_session_id' => $session->id,
                'reschedule_reason'           => $rescheduleNote,
                'updated_by'                  => $userId,
            ]);

            // 4. Set forward pointer on original session
            $session->update([
                'rescheduled_to_session_id' => $newSession->id,
            ]);

            // 5. Dispatch WhatsApp notification if requested
            $notificationCount = 0;
            if ($sendWhatsApp) {
                $recipients = $newSession->getRecipients();
                foreach ($recipients as $rec) {
                    $res = $this->whatsAppService->sendStudent3HourReminder(
                        $rec['phone'],
                        $rec['name'],
                        $newSession,
                        $rec['country'] ?? null
                    );
                    if (!empty($res['success'])) {
                        $notificationCount++;
                    }
                }
                $newSession->update(['student_reminder_sent_at' => Carbon::now()]);
            }

            return [
                'success'            => true,
                'message'            => "Class session successfully rescheduled to {$formattedDate} ({$timeSlot}).",
                'original_session'   => $session->fresh(),
                'new_session'        => $newSession->fresh(),
                'notifications_sent' => $notificationCount,
            ];
        });
    }

    /**
     * Common 15-minute staggered 1-hour time slots from Batch::getCommonHours().
     * (07:00 - 08:00, 07:15 - 08:15, 07:30 - 08:30, 07:45 - 08:45, etc.)
     */
    protected function getCandidateSlots(): array
    {
        $common = Batch::getCommonHours();
        $slots = [];
        foreach ($common as $slot) {
            $parsed = Batch::parseSlotTimes($slot);
            $start = $parsed ? sprintf('%02d:%02d', intdiv($parsed['start_minutes'], 60), $parsed['start_minutes'] % 60) : '';
            $end   = $parsed ? sprintf('%02d:%02d', intdiv($parsed['end_minutes'], 60), $parsed['end_minutes'] % 60) : '';
            $slots[] = [
                'time_slot'  => $slot,
                'start_time' => $start,
                'end_time'   => $end,
            ];
        }
        return $slots;
    }

    /**
     * Retrieve all occupied slots for a faculty on a specific date (both daily records & recurring weekly schedule).
     */
    protected function getFacultyOccupiedSlotsOnDate(?Faculty $faculty, string $date, string $dayName, int $excludeSessionId): array
    {
        if (!$faculty) {
            return [];
        }

        $occupied = [];

        // 1. Existing DailyClassSessions for this faculty on this date (excluding the session being rescheduled)
        $dailySessions = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', $date)
            ->where('id', '!=', $excludeSessionId)
            ->where('status', '!=', 'cancelled')
            ->get();

        foreach ($dailySessions as $ds) {
            $occupied[] = [
                'time_slot' => $ds->time_slot,
                'title'     => $ds->title,
                'type'      => 'daily_session',
            ];
        }

        // 2. Recurring schedules matching $dayName (date-specific demos on $date are already covered by DailyClassSession above)
        $schedulesData = $faculty->getAllOccupiedSchedules(null, null, null, false);
        foreach ($schedulesData['list'] ?? [] as $sched) {
            if (strcasecmp(trim($sched['day'] ?? ''), $dayName) === 0) {
                $occupied[] = [
                    'time_slot' => $sched['time_slot'],
                    'title'     => $sched['title'] ?? 'Weekly Class',
                    'type'      => 'weekly_schedule',
                ];
            }
        }

        return $occupied;
    }

    /**
     * Retrieve all occupied slots for the student(s) involved in the session on a specific date.
     */
    protected function getStudentOccupiedSlotsOnDate(DailyClassSession $session, string $date, string $dayName): array
    {
        $occupied = [];
        $studentNames = [];

        if ($session->class_type === 'one_to_one') {
            $student = $session->tuitionSubject?->studentDetail;
            if ($student) {
                $studentNames[] = $student->student_name;

                // Daily sessions on this date where this student is enrolled
                $studentDaily = DailyClassSession::whereDate('session_date', $date)
                    ->where('id', '!=', $session->id)
                    ->where('status', '!=', 'cancelled')
                    ->where(function ($q) use ($student) {
                        $q->whereHas('tuitionSubject', fn($tq) => $tq->where('tuition_subjects.student_detail_id', $student->id))
                          ->orWhereHas('batch.tuitionSubjects', fn($bq) => $bq->where('tuition_subjects.student_detail_id', $student->id));
                    })
                    ->get();

                foreach ($studentDaily as $sds) {
                    $occupied[] = [
                        'student_name' => $student->student_name,
                        'time_slot'    => $sds->time_slot,
                        'title'        => $sds->title,
                    ];
                }

                // Student's recurring occupied schedules on $dayName
                $stSchedules = $student->getAllOccupiedSchedules();
                foreach ($stSchedules['list'] ?? [] as $stSched) {
                    if (strcasecmp(trim($stSched['day'] ?? ''), $dayName) === 0) {
                        $occupied[] = [
                            'student_name' => $student->student_name,
                            'time_slot'    => $stSched['time_slot'],
                            'title'        => $stSched['title'] ?? 'Weekly Class',
                        ];
                    }
                }
            }
        } elseif ($session->class_type === 'batch') {
            $enrolled = $session->getEnrolledStudents();
            foreach ($enrolled as $st) {
                $studentNames[] = $st->student_name;

                // Other sessions for this student on target date
                $otherSessions = DailyClassSession::whereDate('session_date', $date)
                    ->where('id', '!=', $session->id)
                    ->where('status', '!=', 'cancelled')
                    ->where(function ($q) use ($st) {
                        $q->whereHas('tuitionSubject', fn($tq) => $tq->where('tuition_subjects.student_detail_id', $st->id))
                          ->orWhereHas('batch.tuitionSubjects', fn($bq) => $bq->where('tuition_subjects.student_detail_id', $st->id));
                    })
                    ->get();

                foreach ($otherSessions as $os) {
                    $occupied[] = [
                        'student_name' => $st->student_name,
                        'time_slot'    => $os->time_slot,
                        'title'        => $os->title,
                    ];
                }

                // Recurring schedules
                $stSchedules = $st->getAllOccupiedSchedules();
                foreach ($stSchedules['list'] ?? [] as $stSched) {
                    if (strcasecmp(trim($stSched['day'] ?? ''), $dayName) === 0) {
                        $occupied[] = [
                            'student_name' => $st->student_name,
                            'time_slot'    => $stSched['time_slot'],
                            'title'        => $stSched['title'] ?? 'Weekly Class',
                        ];
                    }
                }
            }
        }

        $summaryName = !empty($studentNames) ? implode(', ', array_unique($studentNames)) : 'Enrolled Students';

        return [
            'summary_name'   => $summaryName,
            'occupied_slots' => $occupied,
        ];
    }

    /**
     * Get weekly mutual availability matrix across all 7 days for the session.
     * Evaluates Faculty, Student(s), and Already Rescheduled Makeup sessions.
     */
    public function getWeeklyAvailabilityMatrix(DailyClassSession $session, ?string $weekStartDate = null): array
    {
        try {
            $carbonWeekStart = $weekStartDate ? Carbon::parse($weekStartDate)->startOfWeek() : Carbon::now()->startOfWeek();
        } catch (\Throwable $e) {
            $carbonWeekStart = Carbon::now()->startOfWeek();
        }

        $formattedWeekStart = $carbonWeekStart->format('Y-m-d');
        $carbonWeekEnd = $carbonWeekStart->copy()->endOfWeek();
        $formattedWeekEnd = $carbonWeekEnd->format('Y-m-d');

        // Load necessary relations
        $session->loadMissing([
            'faculty.user',
            'tuitionSubject.studentDetail',
            'tuitionSubject.googleMeetLink',
            'batch.studentDetails',
            'batch.tuitionSubjects.studentDetail',
            'batch.googleMeetLink',
        ]);

        $faculty = $session->faculty;
        $facultyName = $faculty?->user?->name ?? 'Faculty Staff';
        $facultyAvailSlots = is_array($faculty?->available_slots) ? $faculty->available_slots : [];

        // Build list of 7 days
        $days = [];
        $today = Carbon::today()->format('Y-m-d');

        for ($i = 0; $i < 7; $i++) {
            $cDate = $carbonWeekStart->copy()->addDays($i);
            $dateStr = $cDate->format('Y-m-d');
            $days[] = [
                'date'       => $dateStr,
                'day_name'   => $cDate->format('l'),
                'short_day'  => $cDate->format('D'),
                'formatted'  => $cDate->format('d M'),
                'is_today'   => ($dateStr === $today),
                'is_past'    => ($dateStr < $today),
            ];
        }

        $candidateSlots = $this->getCandidateSlots();

        // Fetch all active daily sessions in this week range for conflict checking & rescheduled tracking
        $weekDailySessions = DailyClassSession::whereBetween('session_date', [$formattedWeekStart, $formattedWeekEnd])
            ->where('status', '!=', 'cancelled')
            ->where('id', '!=', $session->id)
            ->with([
                'faculty.user',
                'tuitionSubject.studentDetail',
                'tuitionSubject.googleMeetLink',
                'batch.tuitionSubjects.studentDetail',
                'batch.googleMeetLink',
                'rescheduledFrom',
            ])
            ->get();

        // Get student ids involved in this session
        $studentIds = [];
        if ($session->class_type === 'one_to_one' && $session->tuitionSubject?->student_detail_id) {
            $studentIds[] = $session->tuitionSubject->student_detail_id;
        } elseif ($session->class_type === 'batch') {
            $studentIds = $session->getEnrolledStudents()->pluck('id')->toArray();
        }

        // Faculty recurring schedules
        $facultyRecurring = $faculty ? $faculty->getAllOccupiedSchedules() : ['list' => []];

        // Student recurring schedules
        $studentRecurringList = [];
        if (!empty($studentIds)) {
            $students = StudentDetail::whereIn('id', $studentIds)->get();
            foreach ($students as $st) {
                $stData = $st->getAllOccupiedSchedules();
                foreach ($stData['list'] ?? [] as $item) {
                    $item['student_name'] = $st->student_name;
                    $studentRecurringList[] = $item;
                }
            }
        }

        $matrix = [];

        foreach ($days as $dayInfo) {
            $dateStr = $dayInfo['date'];
            $dayName = $dayInfo['day_name'];
            $isPast = $dayInfo['is_past'];

            foreach ($candidateSlots as $slot) {
                $slotString = $slot['time_slot'];
                $cellKey = "{$dateStr}_{$slotString}";

                // 1. Check if ANY class on this date & slot is already rescheduled
                $rescheduledMatch = $weekDailySessions->first(function ($s) use ($dateStr, $slotString) {
                    return $s->session_date->format('Y-m-d') === $dateStr 
                        && Batch::slotsOverlap($slotString, $s->time_slot)
                        && $s->is_rescheduled;
                });

                if ($rescheduledMatch) {
                    $fromFormatted = $rescheduledMatch->rescheduledFrom ? Carbon::parse($rescheduledMatch->rescheduledFrom->session_date)->format('d M Y') . ' (' . $rescheduledMatch->rescheduledFrom->time_slot . ')' : 'Original Class';
                    $stName = '-';
                    if ($rescheduledMatch->class_type === 'batch' && $rescheduledMatch->batch) {
                        $stCount = $rescheduledMatch->batch->tuitionSubjects->count();
                        $stName = "Batch: {$rescheduledMatch->batch->batch_name} ({$stCount} students enrolled)";
                    } elseif ($rescheduledMatch->tuitionSubject && $rescheduledMatch->tuitionSubject->studentDetail) {
                        $stName = $rescheduledMatch->tuitionSubject->studentDetail->student_name;
                    }
                    $meetLink = $rescheduledMatch->meet_link ?? '';

                    $matrix[$cellKey] = [
                        'status'               => 'already_rescheduled',
                        'is_available'         => false,
                        'is_rescheduled'       => true,
                        'rescheduled_session'  => [
                            'id'            => $rescheduledMatch->id,
                            'title'         => $rescheduledMatch->title,
                            'subject'       => $rescheduledMatch->subject ?? '-',
                            'class_type'    => $rescheduledMatch->class_type,
                            'faculty_name'  => $rescheduledMatch->faculty?->user?->name ?? 'Faculty Staff',
                            'student_name'  => $stName,
                            'from_date'     => $fromFormatted,
                            'session_date'  => $rescheduledMatch->session_date->format('d M Y'),
                            'time_slot'     => $rescheduledMatch->time_slot,
                            'meet_link'     => $meetLink,
                            'reason'        => $rescheduledMatch->reason ?? 'Rescheduled makeup class',
                        ],
                        'badge_text'           => '⚡ Rescheduled Class',
                        'tooltip'              => "Rescheduled Class: {$rescheduledMatch->title} ({$rescheduledMatch->time_slot}, moved from {$fromFormatted}). Click to view details.",
                    ];
                    continue;
                }

                // If in the past, slot cannot be selected
                if ($isPast) {
                    $matrix[$cellKey] = [
                        'status'         => 'past',
                        'is_available'   => false,
                        'is_rescheduled' => false,
                        'badge_text'     => 'Past',
                        'tooltip'        => 'Cannot reschedule to a past date/time',
                    ];
                    continue;
                }

                // 2. Check Faculty Master Availability Preference
                $facultyOff = false;
                if (!empty($facultyAvailSlots)) {
                    $availKey = "{$dayName}_{$slotString}";
                    if (!in_array($availKey, $facultyAvailSlots)) {
                        $facultyOff = true;
                    }
                }

                // 3. Check Faculty Conflicts on this date
                $facultyConflict = null;
                $facultyConflictType = null; // 'occupied_batch', 'occupied_tuition', 'occupied_overlap'

                if ($facultyOff) {
                    $facultyConflict = "{$facultyName} is unavailable in master schedule";
                } else {
                    // Check daily sessions for this faculty
                    $facDailyConflict = $weekDailySessions->first(function ($s) use ($faculty, $dateStr, $slotString) {
                        return $s->faculty_id === $faculty?->id 
                            && $s->session_date->format('Y-m-d') === $dateStr 
                            && Batch::slotsOverlap($slotString, $s->time_slot);
                    });

                    if ($facDailyConflict) {
                        $facultyConflict = "Faculty busy: {$facDailyConflict->title} ({$facDailyConflict->time_slot})";
                        if ($facDailyConflict->time_slot === $slotString) {
                            $facultyConflictType = ($facDailyConflict->class_type === 'batch') ? 'occupied_batch' : 'occupied_tuition';
                        } else {
                            $facultyConflictType = 'occupied_overlap';
                        }
                    } else {
                        // Check faculty recurring schedule
                        foreach ($facultyRecurring['list'] ?? [] as $fr) {
                            if (strcasecmp(trim($fr['day'] ?? ''), $dayName) === 0 && Batch::slotsOverlap($slotString, $fr['time_slot'])) {
                                $facultyConflict = "Faculty busy: " . ($fr['title'] ?? 'Weekly Class') . " ({$fr['time_slot']})";
                                if (trim($fr['time_slot']) === $slotString) {
                                    $facultyConflictType = (($fr['type'] ?? '') === 'batch') ? 'occupied_batch' : 'occupied_tuition';
                                } else {
                                    $facultyConflictType = 'occupied_overlap';
                                }
                                break;
                            }
                        }
                    }
                }

                // 4. Check Student(s) Conflicts on this date
                $studentConflict = null;
                if (!empty($studentIds)) {
                    // Check daily sessions where any of these students are enrolled
                    $stDailyConflict = $weekDailySessions->first(function ($s) use ($studentIds, $dateStr, $slotString) {
                        if ($s->session_date->format('Y-m-d') !== $dateStr || !Batch::slotsOverlap($slotString, $s->time_slot)) {
                            return false;
                        }
                        if ($s->tuitionSubject && in_array($s->tuitionSubject->student_detail_id, $studentIds)) {
                            return true;
                        }
                        if ($s->batch) {
                            $bStudents = $s->batch->tuitionSubjects->pluck('student_detail_id')->toArray();
                            if (!empty(array_intersect($bStudents, $studentIds))) {
                                return true;
                            }
                        }
                        return false;
                    });

                    if ($stDailyConflict) {
                        $studentConflict = "Student occupied: '{$stDailyConflict->title}' ({$stDailyConflict->time_slot})";
                    } else {
                        // Check recurring student schedules
                        foreach ($studentRecurringList as $sr) {
                            if (strcasecmp(trim($sr['day'] ?? ''), $dayName) === 0 && Batch::slotsOverlap($slotString, $sr['time_slot'])) {
                                $studentConflict = "Student ({$sr['student_name']}) occupied: " . ($sr['title'] ?? 'Class') . " ({$sr['time_slot']})";
                                break;
                            }
                        }
                    }
                }

                // 5. Categorize Cell Status (matching Tuition Setup)
                if ($facultyOff) {
                    $matrix[$cellKey] = [
                        'status'           => 'faculty_unavailable',
                        'is_available'     => false,
                        'is_rescheduled'   => false,
                        'badge_text'       => 'Unavailable',
                        'tooltip'          => $facultyConflict,
                    ];
                } elseif ($facultyConflict && $studentConflict) {
                    $matrix[$cellKey] = [
                        'status'           => 'both_busy',
                        'is_available'     => false,
                        'is_rescheduled'   => false,
                        'badge_text'       => 'Both Busy',
                        'tooltip'          => "Both Busy: {$facultyConflict} | {$studentConflict}",
                    ];
                } elseif ($facultyConflictType === 'occupied_batch') {
                    $matrix[$cellKey] = [
                        'status'           => 'occupied_batch',
                        'is_available'     => false,
                        'is_rescheduled'   => false,
                        'badge_text'       => 'Busy (Batch)',
                        'tooltip'          => $facultyConflict,
                    ];
                } elseif ($facultyConflictType === 'occupied_tuition') {
                    $matrix[$cellKey] = [
                        'status'           => 'occupied_tuition',
                        'is_available'     => false,
                        'is_rescheduled'   => false,
                        'badge_text'       => 'Busy (1-on-1)',
                        'tooltip'          => $facultyConflict,
                    ];
                } elseif ($studentConflict && !$facultyConflict) {
                    $matrix[$cellKey] = [
                        'status'           => 'student_busy',
                        'is_available'     => false,
                        'is_rescheduled'   => false,
                        'badge_text'       => 'Student Clash',
                        'tooltip'          => $studentConflict,
                    ];
                } elseif ($facultyConflictType === 'occupied_overlap') {
                    $matrix[$cellKey] = [
                        'status'           => 'occupied_overlap',
                        'is_available'     => false,
                        'is_rescheduled'   => false,
                        'badge_text'       => 'Overlap Conflict',
                        'tooltip'          => $facultyConflict,
                    ];
                } else {
                    $matrix[$cellKey] = [
                        'status'           => 'available',
                        'is_available'     => true,
                        'is_rescheduled'   => false,
                        'badge_text'       => '✓ Available',
                        'tooltip'          => 'Mutually available. Click to select.',
                    ];
                }
            }
        }

        return [
            'success'          => true,
            'week_start'       => $formattedWeekStart,
            'week_end'         => $formattedWeekEnd,
            'week_display'     => $carbonWeekStart->format('d M Y') . ' — ' . $carbonWeekEnd->format('d M Y'),
            'prev_week'        => $carbonWeekStart->copy()->subWeek()->format('Y-m-d'),
            'next_week'        => $carbonWeekStart->copy()->addWeek()->format('Y-m-d'),
            'days'             => $days,
            'slots'            => array_column($candidateSlots, 'time_slot'),
            'matrix'           => $matrix,
        ];
    }
}
