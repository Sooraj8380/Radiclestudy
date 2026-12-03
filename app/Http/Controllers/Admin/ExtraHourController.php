<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\ExtraHourAssignment;
use App\Models\Faculty;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExtraHourController extends Controller
{
    /**
     * Display a listing of students with enrolled subjects and extra hour stats.
     */
    public function index(Request $request)
    {
        $query = StudentDetail::with([
            'tuitionSubjects' => function ($q) {
                $q->with(['faculty.user', 'batches.faculty.user']);
            },
            'extraHourAssignments.dailyClassSessions'
        ]);

        // Search Filter
        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('enrollment_number', 'like', "%{$search}%")
                  ->orWhere('student_name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $students = $query->latest()->paginate(15)->withQueryString();

        // Summary Statistics
        $totalStudents = StudentDetail::where('status', 'active')->count();
        $totalExtraAssignments = ExtraHourAssignment::count();
        $activeExtraHours = DailyClassSession::where('is_extra_hour', true)
            ->where('status', '!=', 'cancelled')
            ->count();
        $completedExtraHours = DailyClassSession::where('is_extra_hour', true)
            ->where('status', 'completed')
            ->count();

        $stats = [
            'total_students'        => $totalStudents,
            'total_assignments'     => $totalExtraAssignments,
            'active_extra_hours'    => $activeExtraHours,
            'completed_extra_hours' => $completedExtraHours,
        ];

        return view('admin.extra_hours.index', compact('students', 'stats'));
    }

    /**
     * AJAX: Get enrolled tuition subjects (1-on-1 and Batch) for a specific student.
     */
    public function getStudentSubjects($studentId)
    {
        $student = StudentDetail::findOrFail($studentId);

        $tuitionSubjects = $student->tuitionSubjects()
            ->with(['faculty.user', 'batches.faculty.user', 'batches.batchSchedules', 'tuitionSchedules', 'extraHourAssignments'])
            ->get();

        $subjectsData = [];

        foreach ($tuitionSubjects as $ts) {
            $assignedBatch = $ts->assigned_batch;
            $faculty = $assignedBatch ? $assignedBatch->faculty : $ts->faculty;

            $activeExtraCount = $ts->extraHourAssignments()
                ->where('status', 'active')
                ->sum('total_hours');

            $subjectsData[] = [
                'id'                 => $ts->id,
                'subject_name'       => $ts->subjects,
                'curriculum'         => $ts->curriculum,
                'grade'              => $ts->grade,
                'course_type'        => $assignedBatch ? 'Batch Class' : '1-on-1 Tuition',
                'batch_name'         => $assignedBatch ? ($assignedBatch->batch_name ?: $assignedBatch->batch_code) : null,
                'status'             => $ts->status ?? 'active',
                'faculty_id'         => $faculty?->id,
                'faculty_name'       => $faculty?->user?->name ?? 'Not Assigned',
                'faculty_code'       => $faculty?->faculty_code ?? '-',
                'faculty_avatar'     => $faculty?->user?->name ? strtoupper(substr($faculty->user->name, 0, 1)) : '?',
                'qualification'      => $faculty?->qualification ?? '',
                'schedule_text'      => $ts->formatted_schedule ?: ($assignedBatch?->formatted_schedule ?? 'Schedule not set'),
                'active_extra_hours' => $activeExtraCount,
                'assign_url'         => route('admin.extra_hours.assign', $ts->id),
            ];
        }

        return response()->json([
            'success'      => true,
            'student_name' => $student->student_name,
            'enrollment'   => $student->enrollment_number,
            'subjects'     => $subjectsData,
        ]);
    }

    /**
     * Resolve the assigned batch (preferring explicit batch_id when provided).
     */
    protected function resolveAssignedBatch(TuitionSubject $tuitionSubject, ?int $batchId = null): ?Batch
    {
        if ($batchId && $tuitionSubject->batches->isNotEmpty()) {
            $matched = $tuitionSubject->batches->firstWhere('id', $batchId);
            if ($matched) {
                return $matched;
            }
        }
        return $tuitionSubject->assigned_batch;
    }

    /**
     * Resolve regular weekly schedules from the assigned batch (if batch mode) or tuition subject.
     */
    protected function resolveRegularSchedules(TuitionSubject $tuitionSubject, ?Batch $assignedBatch = null): array
    {
        if ($assignedBatch) {
            if ($assignedBatch->relationLoaded('batchSchedules') && $assignedBatch->batchSchedules->isNotEmpty()) {
                return $assignedBatch->batchSchedules->map(fn($bs) => [
                    'day'       => $bs->day,
                    'time_slot' => $bs->time_slot,
                ])->values()->all();
            }
            if (!empty($assignedBatch->schedules) && is_array($assignedBatch->schedules)) {
                return $assignedBatch->schedules;
            }
        }

        if (!empty($tuitionSubject->schedules) && is_array($tuitionSubject->schedules)) {
            return $tuitionSubject->schedules;
        }

        if ($tuitionSubject->relationLoaded('tuitionSchedules') && $tuitionSubject->tuitionSchedules->isNotEmpty()) {
            return $tuitionSubject->tuitionSchedules->map(fn($ts) => [
                'day'       => $ts->day,
                'time_slot' => $ts->time_slot,
            ])->values()->all();
        }

        return [];
    }

    /**
     * Display the dedicated Assign Extra Hours page.
     */
    public function assign($tuitionSubjectId, Request $request)
    {
        $tuitionSubject = TuitionSubject::with([
            'studentDetail',
            'faculty.user',
            'tuitionSchedules',
            'batches.faculty.user',
            'batches.batchSchedules',
            'extraHourAssignments.dailyClassSessions' => function ($q) {
                $q->orderBy('session_date', 'asc');
            }
        ])->findOrFail($tuitionSubjectId);

        $student = $tuitionSubject->studentDetail;
        $requestedBatchId = $request->query('batch_id') ? (int) $request->query('batch_id') : null;
        $assignedBatch = $this->resolveAssignedBatch($tuitionSubject, $requestedBatchId);
        $backToBatchId = ($requestedBatchId && $assignedBatch && (int) $assignedBatch->id === $requestedBatchId)
            ? $assignedBatch->id
            : null;
        $faculty = $assignedBatch ? $assignedBatch->faculty : $tuitionSubject->faculty;
        $regularSchedules = $this->resolveRegularSchedules($tuitionSubject, $assignedBatch);

        $targetWeek = $request->query('week', Carbon::now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
        $matrix = $this->buildWeeklyAvailabilityMatrix($faculty, $student, $tuitionSubject, $targetWeek, $assignedBatch);
        $commonHours = Batch::getCommonHours();

        return view('admin.extra_hours.assign', compact(
            'tuitionSubject',
            'student',
            'assignedBatch',
            'faculty',
            'regularSchedules',
            'backToBatchId',
            'matrix',
            'commonHours'
        ));
    }

    /**
     * AJAX endpoint returning JSON weekly matrix for the teacher & student.
     */
    public function getWeeklyAvailabilityJson($tuitionSubjectId, Request $request)
    {
        $tuitionSubject = TuitionSubject::with([
            'studentDetail',
            'faculty.user',
            'tuitionSchedules',
            'batches.faculty.user',
            'batches.batchSchedules',
        ])->findOrFail($tuitionSubjectId);

        $student = $tuitionSubject->studentDetail;
        $requestedBatchId = $request->query('batch_id') ? (int) $request->query('batch_id') : null;
        $assignedBatch = $this->resolveAssignedBatch($tuitionSubject, $requestedBatchId);
        $faculty = $assignedBatch ? $assignedBatch->faculty : $tuitionSubject->faculty;

        $targetWeek = $request->query('week', Carbon::now()->startOfWeek(Carbon::MONDAY)->format('Y-m-d'));
        $matrix = $this->buildWeeklyAvailabilityMatrix($faculty, $student, $tuitionSubject, $targetWeek, $assignedBatch);

        return response()->json($matrix);
    }

    /**
     * Store the extra hours assignment and generate the daily class sessions.
     * Supports multi-slot selection for both 'once' (single/one-off sessions, e.g. morning + evening)
     * and 'recurring' (recurring weekly extra hours continuing until tuition is completed).
     */
    public function store($tuitionSubjectId, Request $request)
    {
        $tuitionSubject = TuitionSubject::with([
            'studentDetail',
            'faculty.user',
            'tuitionSchedules',
            'batches.faculty.user',
            'batches.batchSchedules',
        ])->findOrFail($tuitionSubjectId);

        $student = $tuitionSubject->studentDetail;
        $requestedBatchId = $request->input('batch_id') ? (int) $request->input('batch_id') : null;
        $assignedBatch = $this->resolveAssignedBatch($tuitionSubject, $requestedBatchId);
        $faculty = $assignedBatch ? $assignedBatch->faculty : $tuitionSubject->faculty;

        if (!$faculty) {
            return back()->with('error', 'Cannot assign extra hours: No teacher is currently assigned to this subject/batch. Please assign a teacher first.');
        }

        $validated = $request->validate([
            'assignment_type'       => 'required|in:once,recurring',
            'schedules'             => 'nullable|array',
            'schedules.*.day'       => 'required_with:schedules|string|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'schedules.*.time_slot' => 'required_with:schedules|string',
            'time_slot'             => 'nullable|string',
            'day'                   => 'nullable|string|in:Sunday,Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'date'                  => 'nullable|date',
            'notes'                 => 'nullable|string|max:500',
            'batch_id'              => 'nullable|integer',
        ]);

        // Normalize schedules list (supports multi-slot array payload & single slot fallback)
        $schedules = [];
        if (!empty($validated['schedules']) && is_array($validated['schedules'])) {
            $schedules = $validated['schedules'];
        } elseif (!empty($validated['time_slot'])) {
            $singleDay = $validated['day'] ?? ($validated['date'] ? Carbon::parse($validated['date'])->format('l') : 'Monday');
            $schedules[] = [
                'day'       => $singleDay,
                'time_slot' => trim($validated['time_slot']),
            ];
        }

        if (empty($schedules)) {
            return back()->with('error', 'Please select at least one available time slot from the calendar grid before confirming.');
        }

        $isOnce = ($validated['assignment_type'] === 'once');
        $facultyAvailSlots = is_array($faculty->available_slots) ? $faculty->available_slots : [];

        // 1. Calculate Target Dates and validate conflicts for each selected slot
        $plannedAssignments = [];

        foreach ($schedules as $schItem) {
            $slotDay = $schItem['day'];
            $timeSlot = trim($schItem['time_slot']);
            $parsedTimes = Batch::parseSlotTimes($timeSlot);
            $startTime = $parsedTimes ? $parsedTimes['start_time'] : null;
            $endTime = $parsedTimes ? $parsedTimes['end_time'] : null;

            $slotDates = [];

            if ($isOnce) {
                // Find nearest upcoming occurrence of $slotDay
                $cursor = Carbon::today();
                if (strcasecmp($cursor->format('l'), $slotDay) === 0) {
                    if ($startTime && Carbon::now()->format('H:i') >= $startTime) {
                        $cursor->addWeek();
                    }
                } else {
                    while (strcasecmp($cursor->format('l'), $slotDay) !== 0) {
                        $cursor->addDay();
                    }
                }
                $slotDates[] = $cursor->copy();
            } else {
                // Recurring: Weekly continuous until tuition is completed
                // Generate active rolling window of 12 weeks (3 months)
                $cursor = Carbon::today();
                while (strcasecmp($cursor->format('l'), $slotDay) !== 0) {
                    $cursor->addDay();
                }
                for ($w = 0; $w < 12; $w++) {
                    $slotDates[] = $cursor->copy();
                    $cursor->addWeek();
                }
            }

            // Student recurring weekly commitment check (Batches & 1-on-1s)
            $occupiedData = $student->getAllOccupiedSchedules();
            $studentOccupied = $occupiedData['list'] ?? $occupiedData['occupied'] ?? [];
            $weeklyStudentClash = collect($studentOccupied)->first(function ($item) use ($slotDay, $timeSlot) {
                if (strcasecmp($item['day'] ?? '', $slotDay) !== 0) {
                    return false;
                }
                return Batch::slotsOverlap($timeSlot, $item['time_slot'] ?? '');
            });
            if ($weeklyStudentClash) {
                $clashSubj = $weeklyStudentClash['subject'] ?? ($weeklyStudentClash['title'] ?? 'another class');
                $clashSlot = $weeklyStudentClash['time_slot'] ?? $timeSlot;
                return back()->with('error', "Student Clash: Student {$student->student_name} already has a committed class ('{$clashSubj}') on {$slotDay} at {$clashSlot}.");
            }

            // Conflict & Availability validation for each calculated date
            foreach ($slotDates as $tDate) {
                $dateStr = $tDate->format('Y-m-d');
                $dayName = $tDate->format('l');

                // Faculty profile working hours check
                if (!empty($facultyAvailSlots)) {
                    $slotKey = "{$dayName}_{$timeSlot}";
                    if (!in_array($slotKey, $facultyAvailSlots)) {
                        return back()->with('error', "Teacher {$faculty->user->name} is not marked available for {$dayName} ({$timeSlot}) on {$tDate->format('d M Y')}.");
                    }
                }

                // Existing Faculty Sessions Clash check
                $facultyClash = DailyClassSession::where('faculty_id', $faculty->id)
                    ->whereDate('session_date', $dateStr)
                    ->where('status', '!=', 'cancelled')
                    ->get()
                    ->first(function ($session) use ($timeSlot) {
                        return Batch::slotsOverlap($timeSlot, $session->time_slot);
                    });

                if ($facultyClash) {
                    return back()->with('error', "Schedule Clash: Teacher {$faculty->user->name} already has a session ('{$facultyClash->subject}') on {$tDate->format('d M Y')} at {$facultyClash->time_slot}.");
                }

                // Student Clash Check
                $studentClash = DailyClassSession::whereDate('session_date', $dateStr)
                    ->where('status', '!=', 'cancelled')
                    ->where(function ($q) use ($student) {
                        $q->whereHas('tuitionSubject', fn($tq) => $tq->where('student_detail_id', $student->id))
                          ->orWhere(function ($bq) use ($student) {
                              $bq->where('is_extra_hour', false)
                                 ->whereHas('batch.tuitionSubjects', fn($btq) => $btq->where('tuition_subjects.student_detail_id', $student->id));
                          })
                          ->orWhereHas('dailyClassSessionStudents', fn($sq) => $sq->where('student_detail_id', $student->id));
                    })
                    ->get()
                    ->first(function ($session) use ($timeSlot) {
                        return Batch::slotsOverlap($timeSlot, $session->time_slot);
                    });

                if ($studentClash) {
                    return back()->with('error', "Student Clash: Student {$student->student_name} already has a class ('{$studentClash->subject}') on {$tDate->format('d M Y')} at {$studentClash->time_slot}.");
                }
            }

            $plannedAssignments[] = [
                'day'        => $slotDay,
                'time_slot'  => $timeSlot,
                'start_time' => $startTime,
                'end_time'   => $endTime,
                'dates'      => $slotDates,
            ];
        }

        // 2. Database Transaction: Create Assignments & DailyClassSessions
        $totalSessionsCount = 0;

        DB::transaction(function () use (
            $student,
            $tuitionSubject,
            $faculty,
            $assignedBatch,
            $validated,
            $isOnce,
            $plannedAssignments,
            &$totalSessionsCount
        ) {
            foreach ($plannedAssignments as $plan) {
                $assignment = ExtraHourAssignment::create([
                    'student_detail_id'  => $student->id,
                    'tuition_subject_id' => $tuitionSubject->id,
                    'faculty_id'         => $faculty->id,
                    'assignment_type'    => $validated['assignment_type'],
                    'date'               => $isOnce ? $plan['dates'][0]->format('Y-m-d') : null,
                    'day'                => $plan['day'],
                    'time_slot'          => $plan['time_slot'],
                    'start_time'         => $plan['start_time'],
                    'end_time'           => $plan['end_time'],
                    'term_type'          => !$isOnce ? 'ongoing' : null,
                    'term_weeks'         => !$isOnce ? 12 : null,
                    'total_hours'        => count($plan['dates']),
                    'notes'              => $validated['notes'] ?? null,
                    'status'             => 'active',
                    'created_by'         => Auth::id(),
                ]);

                foreach ($plan['dates'] as $tDate) {
                    $session = DailyClassSession::create([
                        'session_date'             => $tDate->format('Y-m-d'),
                        'faculty_id'               => $faculty->id,
                        'class_type'               => $assignedBatch ? 'batch' : 'one_to_one',
                        'batch_id'                 => $assignedBatch ? $assignedBatch->id : null,
                        'tuition_subject_id'       => $tuitionSubject->id,
                        'day'                      => $tDate->format('l'),
                        'time_slot'                => $plan['time_slot'],
                        'start_time'               => $plan['start_time'],
                        'end_time'                 => $plan['end_time'],
                        'subject'                  => $tuitionSubject->subjects . ' (Extra Hour)',
                        'status'                   => 'available',
                        'is_extra_hour'            => true,
                        'extra_hour_assignment_id' => $assignment->id,
                        'reason'                   => ($validated['notes'] ?? null) ?: 'Extra Hour Session',
                        'updated_by'               => Auth::id(),
                    ]);

                    DailyClassSessionStudent::firstOrCreate([
                        'daily_class_session_id' => $session->id,
                        'student_detail_id'      => $student->id,
                    ], [
                        'status' => 'available',
                    ]);

                    $totalSessionsCount++;
                }
            }
        });

        $slotsCount = count($plannedAssignments);
        $termDesc = $isOnce 
            ? "as {$totalSessionsCount} one-off session(s) across {$slotsCount} slot(s)"
            : "recurring weekly across {$slotsCount} extra slot(s) (continuing until tuition is completed)";

        $redirectParams = ['tuitionSubjectId' => $tuitionSubject->id];
        if (!empty($validated['batch_id']) && $assignedBatch && (int) $assignedBatch->id === (int) $validated['batch_id']) {
            $redirectParams['batch_id'] = $assignedBatch->id;
        }

        return redirect()->route('admin.extra_hours.assign', $redirectParams)
            ->with('success', "Successfully scheduled extra hours {$termDesc} with Teacher {$faculty->user->name}!");
    }

    /**
     * Cancel an individual extra hour session.
     */
    public function cancelSession($id)
    {
        $session = DailyClassSession::where('is_extra_hour', true)->findOrFail($id);
        $session->update([
            'status'            => 'cancelled',
            'reason'            => 'Cancelled by Admin from Extra Hours Manager',
            'status_updated_at' => Carbon::now(),
            'updated_by'        => Auth::id(),
        ]);

        // If assignment has all sessions cancelled, mark assignment cancelled
        if ($session->extra_hour_assignment_id) {
            $assignment = ExtraHourAssignment::find($session->extra_hour_assignment_id);
            if ($assignment) {
                $activeRemaining = $assignment->dailyClassSessions()->where('status', '!=', 'cancelled')->count();
                if ($activeRemaining === 0) {
                    $assignment->update(['status' => 'cancelled']);
                }
            }
        }

        return back()->with('success', "Extra hour session on {$session->session_date->format('d M Y')} ({$session->time_slot}) was cancelled.");
    }

    /**
     * Cancel an entire extra hour assignment and all its pending sessions.
     */
    public function cancelAssignment($id)
    {
        $assignment = ExtraHourAssignment::with('dailyClassSessions')->findOrFail($id);

        DB::transaction(function () use ($assignment) {
            $assignment->update(['status' => 'cancelled']);
            $assignment->dailyClassSessions()
                ->where('status', '!=', 'completed')
                ->update([
                    'status'            => 'cancelled',
                    'reason'            => 'Term Assignment Cancelled by Admin',
                    'status_updated_at' => Carbon::now(),
                    'updated_by'        => Auth::id(),
                ]);
        });

        return back()->with('success', "Extra hours assignment and all upcoming sessions were cancelled.");
    }

    /**
     * Helper to build weekly mutual availability matrix.
     */
    protected function buildWeeklyAvailabilityMatrix(?Faculty $faculty, StudentDetail $student, TuitionSubject $tuitionSubject, ?string $weekStartDate = null, ?Batch $assignedBatch = null): array
    {
        try {
            $carbonWeekStart = $weekStartDate ? Carbon::parse($weekStartDate)->startOfWeek(Carbon::MONDAY) : Carbon::now()->startOfWeek(Carbon::MONDAY);
        } catch (\Throwable $e) {
            $carbonWeekStart = Carbon::now()->startOfWeek(Carbon::MONDAY);
        }

        $formattedWeekStart = $carbonWeekStart->format('Y-m-d');
        $carbonWeekEnd = $carbonWeekStart->copy()->endOfWeek(Carbon::SUNDAY);
        $formattedWeekEnd = $carbonWeekEnd->format('Y-m-d');

        $facultyAvailSlots = is_array($faculty?->available_slots) ? $faculty->available_slots : [];

        // 7 Days
        $days = [];
        $today = Carbon::today()->format('Y-m-d');

        for ($i = 0; $i < 7; $i++) {
            $cDate = $carbonWeekStart->copy()->addDays($i);
            $dateStr = $cDate->format('Y-m-d');
            $days[] = [
                'date'      => $dateStr,
                'day_name'  => $cDate->format('l'),
                'short_day' => $cDate->format('D'),
                'formatted' => $cDate->format('d M'),
                'is_today'  => ($dateStr === $today),
                'is_past'   => ($dateStr < $today),
            ];
        }

        // Standard 1-hour slots matching system
        $candidateSlots = Batch::getCommonHours();

        // Faculty sessions across the week
        $facultySessions = collect();
        if ($faculty) {
            $facultySessions = DailyClassSession::where('faculty_id', $faculty->id)
                ->whereBetween('session_date', [$formattedWeekStart, $formattedWeekEnd])
                ->where('status', '!=', 'cancelled')
                ->get();
        }

        // Student sessions across the week
        $studentSessions = DailyClassSession::whereBetween('session_date', [$formattedWeekStart, $formattedWeekEnd])
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($student) {
                $q->whereHas('tuitionSubject', fn($tq) => $tq->where('student_detail_id', $student->id))
                  ->orWhere(function ($bq) use ($student) {
                      $bq->where('is_extra_hour', false)
                         ->whereHas('batch.tuitionSubjects', fn($btq) => $btq->where('tuition_subjects.student_detail_id', $student->id));
                  })
                  ->orWhereHas('dailyClassSessionStudents', fn($sq) => $sq->where('student_detail_id', $student->id));
            })
            ->get();

        $regularSchedules = $this->resolveRegularSchedules($tuitionSubject, $assignedBatch);

        // Build matrix
        $matrix = [];

        foreach ($days as $dayInfo) {
            $dateStr = $dayInfo['date'];
            $dayName = $dayInfo['day_name'];

            $dayFacSessions = $facultySessions->where('session_date', $dateStr);
            $dayStuSessions = $studentSessions->where('session_date', $dateStr);

            foreach ($candidateSlots as $slotString) {
                $cellKey = "{$dateStr}_{$slotString}";

                // 1. Check if this slot matches this tuition's existing regular schedule
                $isRegularClass = false;
                if (!empty($regularSchedules) && is_array($regularSchedules)) {
                    foreach ($regularSchedules as $rs) {
                        if (($rs['day'] ?? '') === $dayName && Batch::slotsOverlap($slotString, $rs['time_slot'] ?? '')) {
                            $isRegularClass = true;
                            break;
                        }
                    }
                }

                if ($isRegularClass) {
                    $matrix[$cellKey] = [
                        'status'     => 'regular_tuition',
                        'badge_text' => 'Regular Class',
                        'tooltip'    => "Existing regular class for {$tuitionSubject->subjects} ({$dayName} {$slotString})",
                    ];
                    continue;
                }

                // 2. Check if an extra hour is already assigned to this student & subject on this slot
                $existingExtra = $dayFacSessions->first(function ($s) use ($slotString, $tuitionSubject) {
                    return $s->is_extra_hour && $s->tuition_subject_id == $tuitionSubject->id && Batch::slotsOverlap($slotString, $s->time_slot);
                });

                if ($existingExtra) {
                    $matrix[$cellKey] = [
                        'status'     => 'already_extra_hour',
                        'badge_text' => '⚡ Extra Hour Booked',
                        'tooltip'    => "Extra Hour Session already booked ({$existingExtra->time_slot})",
                    ];
                    continue;
                }

                // 2. Check Faculty Occupied
                $facConflict = $dayFacSessions->first(function ($s) use ($slotString) {
                    return Batch::slotsOverlap($slotString, $s->time_slot);
                });

                // 3. Check Student Occupied
                $stuConflict = $dayStuSessions->first(function ($s) use ($slotString) {
                    return Batch::slotsOverlap($slotString, $s->time_slot);
                });

                // 4. Check Faculty Working Hours preference
                $isFacOffDuty = false;
                if (!empty($facultyAvailSlots)) {
                    $slotKey = "{$dayName}_{$slotString}";
                    if (!in_array($slotKey, $facultyAvailSlots)) {
                        $isFacOffDuty = true;
                    }
                }

                if ($facConflict && $stuConflict) {
                    $matrix[$cellKey] = [
                        'status'     => 'both_busy',
                        'badge_text' => 'Both Busy',
                        'tooltip'    => "Teacher has '{$facConflict->subject}' and Student has '{$stuConflict->subject}'",
                    ];
                } elseif ($facConflict) {
                    $isBatch = ($facConflict->class_type === 'batch');
                    $matrix[$cellKey] = [
                        'status'     => $isBatch ? 'occupied_batch' : 'occupied_tuition',
                        'badge_text' => $isBatch ? 'Teacher (Batch)' : 'Teacher (1-on-1)',
                        'tooltip'    => "Teacher occupied with '{$facConflict->subject}' ({$facConflict->time_slot})",
                    ];
                } elseif ($stuConflict) {
                    $matrix[$cellKey] = [
                        'status'     => 'student_busy',
                        'badge_text' => 'Student Clash',
                        'tooltip'    => "Student has '{$stuConflict->subject}' ({$stuConflict->time_slot})",
                    ];
                } elseif ($isFacOffDuty) {
                    $matrix[$cellKey] = [
                        'status'     => 'faculty_unavailable',
                        'badge_text' => 'Off Duty',
                        'tooltip'    => "Teacher not marked available in profile for {$dayName} {$slotString}",
                    ];
                } else {
                    $matrix[$cellKey] = [
                        'status'     => 'available',
                        'badge_text' => '✓ Available',
                        'tooltip'    => "Click to select {$slotString} on {$dayInfo['formatted']}",
                    ];
                }
            }
        }

        return [
            'week_start'   => $formattedWeekStart,
            'week_end'     => $formattedWeekEnd,
            'week_display' => $carbonWeekStart->format('d M') . ' - ' . $carbonWeekEnd->format('d M Y'),
            'prev_week'    => $carbonWeekStart->copy()->subWeek()->format('Y-m-d'),
            'next_week'    => $carbonWeekStart->copy()->addWeek()->format('Y-m-d'),
            'days'         => $days,
            'slots'        => $candidateSlots,
            'matrix'       => $matrix,
        ];
    }
}
