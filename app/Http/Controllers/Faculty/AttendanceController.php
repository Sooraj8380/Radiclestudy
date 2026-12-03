<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\Faculty;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceController extends Controller
{
    /**
     * Faculty Timesheet — logged-in faculty's own working hours & attendance summary.
     */
    public function timesheet(Request $request)
    {
        $user    = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        // --- Date range / preset ---
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');
        $preset   = $request->query('preset', 'this_month');

        if (!$dateFrom || !$dateTo) {
            switch ($preset) {
                case 'this_week':
                    $dateFrom = Carbon::now()->startOfWeek()->format('Y-m-d');
                    $dateTo   = Carbon::now()->endOfWeek()->format('Y-m-d');
                    break;
                case 'last_month':
                    $dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                    $dateTo   = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
                    break;
                case 'all_time':
                    $dateFrom = '2020-01-01';
                    $dateTo   = Carbon::today()->format('Y-m-d');
                    break;
                default: // this_month
                    $dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                    $dateTo   = Carbon::now()->endOfMonth()->format('Y-m-d');
                    $preset   = 'this_month';
            }
        }

        // --- Helper: compute hours from start/end time strings ---
        $calcHours = function (?string $start, ?string $end): float {
            if (!$start || !$end) return 0.0;
            try {
                $s    = Carbon::createFromFormat('H:i', substr(trim($start), 0, 5));
                $e    = Carbon::createFromFormat('H:i', substr(trim($end), 0, 5));
                $mins = $s->diffInMinutes($e);
                return $mins > 0 ? round($mins / 60, 2) : 0.0;
            } catch (\Throwable $ex) {
                return 0.0;
            }
        };

        // --- 1. Committed weekly hours from active schedules (matches Admin\FacultyController::attendanceHours) ---
        $schedulesData  = $faculty->getAllOccupiedSchedules();
        $committedSlots = $schedulesData['list'];
        $committedHours = round(collect($committedSlots)->sum(function ($slot) use ($calcHours) {
            return $calcHours($slot['start_time'] ?? '', $slot['end_time'] ?? '');
        }), 2);

        // --- 2. Base query ---
        $baseQ = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo);

        // --- 3. Conducted sessions ---
        $conductedQ = (clone $baseQ)->where(function ($q) {
            $q->where('attendance_taken', true)->orWhere('status', 'completed');
        });

        $totalConducted    = (clone $conductedQ)->count();
        $batchConducted    = (clone $conductedQ)->where('class_type', 'batch')->count();
        $oneToOneConducted = (clone $conductedQ)->where('class_type', 'one_to_one')->count();
        $demoConducted     = (clone $conductedQ)->where('class_type', 'demo_class')->count();
        $extraConducted    = (clone $conductedQ)->where('is_extra_hour', true)->count();

        // --- 4. Actual hours worked ---
        $conductedSessions = (clone $conductedQ)->get(['start_time', 'end_time', 'class_type', 'is_extra_hour']);
        $totalHours     = round($conductedSessions->sum(fn($s) => $calcHours($s->start_time, $s->end_time)), 2);
        $batchHours     = round($conductedSessions->where('class_type', 'batch')->sum(fn($s) => $calcHours($s->start_time, $s->end_time)), 2);
        $oneToOneHours  = round($conductedSessions->where('class_type', 'one_to_one')->sum(fn($s) => $calcHours($s->start_time, $s->end_time)), 2);
        $demoHours      = round($conductedSessions->where('class_type', 'demo_class')->sum(fn($s) => $calcHours($s->start_time, $s->end_time)), 2);
        $extraHours     = round($conductedSessions->where('is_extra_hour', true)->sum(fn($s) => $calcHours($s->start_time, $s->end_time)), 2);
        $regularHours   = round($totalHours - $extraHours, 2);

        // --- 5. Cancelled ---
        $cancelledCount   = (clone $baseQ)->where('status', 'cancelled')->count();
        $rescheduledCount = (clone $baseQ)->where('status', 'cancelled')->whereNotNull('rescheduled_to_session_id')->count();

        // --- 6. Total non-cancelled sessions ---
        $totalSessions = (clone $baseQ)->where('status', '!=', 'cancelled')->count();

        // --- 7. Extra hour assignments ---
        $extraAssignments   = \App\Models\ExtraHourAssignment::where('faculty_id', $faculty->id)
            ->with(['studentDetail', 'tuitionSubject'])
            ->orderByDesc('created_at')
            ->get();
        $totalExtraAssigned = $extraAssignments->sum('total_hours');

        // --- 8. Month-wise summary ---
        $monthlyData = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo)
            ->selectRaw("
                DATE_FORMAT(session_date, '%Y-%m') as month,
                COUNT(*) as total_sessions,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                SUM(CASE WHEN attendance_taken = 1 OR status = 'completed' THEN 1 ELSE 0 END) as conducted,
                SUM(CASE WHEN is_extra_hour = 1 AND (attendance_taken = 1 OR status = 'completed') THEN 1 ELSE 0 END) as extra_conducted
            ")
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->get();

        $activeTab = $request->query('tab', 'batch');

        // --- 9. Batch breakdown ---
        $batchBreakdown = Batch::with(['batchSchedules'])
            ->where('faculty_id', $faculty->id)
            ->withCount(['dailyClassSessions as conducted_count' => function ($q) use ($dateFrom, $dateTo) {
                $q->where(function ($sq) {
                    $sq->where('attendance_taken', true)->orWhere('status', 'completed');
                })
                ->whereDate('session_date', '>=', $dateFrom)
                ->whereDate('session_date', '<=', $dateTo);
            }])
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'batch_page')
            ->withQueryString()
            ->appends(['tab' => 'batch']);

        // --- 10. 1-on-1 breakdown ---
        $tuitionBreakdown = TuitionSubject::with(['studentDetail'])
            ->where('faculty_id', $faculty->id)
            ->withCount(['dailyClassSessions as conducted_count' => function ($q) use ($dateFrom, $dateTo) {
                $q->where(function ($sq) {
                    $sq->where('attendance_taken', true)->orWhere('status', 'completed');
                })
                ->whereDate('session_date', '>=', $dateFrom)
                ->whereDate('session_date', '<=', $dateTo);
            }])
            ->whereDoesntHave('batches')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'tuition_page')
            ->withQueryString()
            ->appends(['tab' => 'tuition']);

        return view('faculty.timesheet', compact(
            'faculty', 'dateFrom', 'dateTo', 'preset', 'activeTab',
            'committedHours',
            'totalConducted', 'batchConducted', 'oneToOneConducted', 'demoConducted', 'extraConducted',
            'totalHours', 'batchHours', 'oneToOneHours', 'demoHours', 'extraHours', 'regularHours',
            'cancelledCount', 'rescheduledCount',
            'totalSessions',
            'extraAssignments', 'totalExtraAssigned',
            'monthlyData', 'batchBreakdown', 'tuitionBreakdown'
        ));
    }

    /**
     * Display comprehensive Class Records & Attendance History.
     */
    public function records(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        // 1. Date Range filters
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $preset = $request->query('preset', 'this_month');

        if (!$dateFrom || !$dateTo) {
            if ($preset === 'today') {
                $dateFrom = Carbon::today()->format('Y-m-d');
                $dateTo = Carbon::today()->format('Y-m-d');
            } elseif ($preset === 'this_week') {
                $dateFrom = Carbon::now()->startOfWeek()->format('Y-m-d');
                $dateTo = Carbon::now()->endOfWeek()->format('Y-m-d');
            } elseif ($preset === 'last_month') {
                $dateFrom = Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d');
                $dateTo = Carbon::now()->subMonth()->endOfMonth()->format('Y-m-d');
            } elseif ($preset === 'all_time') {
                $dateFrom = Carbon::now()->subYears(2)->format('Y-m-d');
                $dateTo = Carbon::today()->format('Y-m-d');
            } else {
                // Default: this month
                $dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                $dateTo = Carbon::now()->endOfMonth()->format('Y-m-d');
                $preset = 'this_month';
            }
        }

        // 2. Query builder
        $query = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo)
            ->with([
                'batch.studentDetails',
                'batch.tuitionSubjects.studentDetail',
                'tuitionSubject.studentDetail',
                'studentAttendances.studentDetail',
                'updater',
            ]);

        // Class type filter
        if ($request->filled('class_type') && $request->query('class_type') !== 'all') {
            $query->where('class_type', $request->query('class_type'));
        }

        // Batch filter
        if ($request->filled('batch_id') && $request->query('batch_id') !== 'all') {
            $query->where('batch_id', $request->query('batch_id'));
        }

        // Attendance taken filter (taken, pending, all)
        if ($request->filled('attendance_status') && $request->query('attendance_status') !== 'all') {
            if ($request->query('attendance_status') === 'taken') {
                $query->where('attendance_taken', true);
            } elseif ($request->query('attendance_status') === 'pending') {
                $query->where('attendance_taken', false);
            }
        }

        // Order by session date descending, start_time desc
        $sessions = $query->orderBy('session_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(15)
            ->withQueryString();

        // High-level Metrics for the filtered date range
        $baseMetricsQuery = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo);

        $totalClasses = (clone $baseMetricsQuery)->count();
        $attendanceTakenCount = (clone $baseMetricsQuery)->where('attendance_taken', true)->count();
        $attendancePendingCount = $totalClasses - $attendanceTakenCount;

        // Count present/absent students across sessions in this period
        $sessionIds = (clone $baseMetricsQuery)->pluck('id');
        $studentAttSummary = DailyClassSessionStudent::whereIn('daily_class_session_id', $sessionIds)
            ->selectRaw("
                SUM(CASE WHEN attendance_status = 'present' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN attendance_status = 'absent' THEN 1 ELSE 0 END) as absent_count,
                SUM(CASE WHEN attendance_status = 'late' THEN 1 ELSE 0 END) as late_count
            ")
            ->first();

        $metrics = [
            'total_classes'      => $totalClasses,
            'attendance_taken'   => $attendanceTakenCount,
            'attendance_pending' => $attendancePendingCount,
            'students_present'   => (int) ($studentAttSummary->present_count ?? 0),
            'students_absent'    => (int) ($studentAttSummary->absent_count ?? 0),
            'students_late'      => (int) ($studentAttSummary->late_count ?? 0),
        ];

        // Allotted Batches for the filter dropdown
        $allottedBatches = Batch::where('faculty_id', $faculty->id)
            ->orderBy('batch_name')
            ->get();

        $activeView = $request->query('view', 'records');

        // Calendar sessions query
        $calendarQuery = DailyClassSession::where('faculty_id', $faculty->id)
            ->where('status', '!=', 'cancelled')
            ->with([
                'batch.studentDetails',
                'tuitionSubject.studentDetail',
                'studentAttendances.studentDetail',
            ]);

        if ($request->filled('class_type') && $request->query('class_type') !== 'all') {
            $calendarQuery->where('class_type', $request->query('class_type'));
        }

        if ($request->filled('batch_id') && $request->query('batch_id') !== 'all') {
            $calendarQuery->where('batch_id', $request->query('batch_id'));
        }

        if ($request->filled('attendance_status') && $request->query('attendance_status') !== 'all') {
            if ($request->query('attendance_status') === 'taken') {
                $calendarQuery->where('attendance_taken', true);
            } elseif ($request->query('attendance_status') === 'pending') {
                $calendarQuery->where('attendance_taken', false);
            }
        }

        $allCalendarSessions = $calendarQuery->orderBy('session_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->get();

        $calendarEvents = [];
        $todayStr = Carbon::today()->format('Y-m-d');

        foreach ($allCalendarSessions as $sess) {
            $summary = $sess->attendance_summary;
            $enrolled = $sess->getEnrolledStudents();
            $enrolledNames = $enrolled->pluck('student_name')->toArray();
            $isFuture = $sess->session_date->format('Y-m-d') > $todayStr;

            if ($sess->attendance_taken) {
                $attStatus = 'taken';
                $statusLabel = 'Attendance Marked (' . ($summary['present'] ?? 0) . ' Present)';
                $bgColor = '#ecfdf5';
                $borderColor = '#10b981';
                $textColor = '#065f46';
                $badgeClass = 'bg-success text-white';
                $icon = 'ti ti-circle-check';
            } elseif ($isFuture) {
                $attStatus = 'upcoming';
                $statusLabel = 'Upcoming Class';
                $bgColor = '#eff6ff';
                $borderColor = '#3b82f6';
                $textColor = '#1e40af';
                $badgeClass = 'bg-primary text-white';
                $icon = 'ti ti-calendar';
            } else {
                $attStatus = 'pending';
                $statusLabel = 'Pending Attendance Marking';
                $bgColor = '#fffbeb';
                $borderColor = '#f59e0b';
                $textColor = '#92400e';
                $badgeClass = 'bg-warning text-dark';
                $icon = 'ti ti-clock-pause';
            }

            $dateStr = $sess->session_date->format('Y-m-d');
            $timeSlotStr = $sess->time_slot ?: trim("{$sess->start_time} - {$sess->end_time}", ' -');

            $startIso = $dateStr;
            $endIso = null;
            if (!empty($sess->start_time)) {
                $cleanStart = substr(trim($sess->start_time), 0, 5);
                if (preg_match('/^\d{2}:\d{2}$/', $cleanStart)) {
                    $startIso = "{$dateStr}T{$cleanStart}:00";
                }
            }
            if (!empty($sess->end_time)) {
                $cleanEnd = substr(trim($sess->end_time), 0, 5);
                if (preg_match('/^\d{2}:\d{2}$/', $cleanEnd)) {
                    $endIso = "{$dateStr}T{$cleanEnd}:00";
                }
            }

            $classTypeLabel = $sess->class_type === 'batch' ? 'Batch' : ($sess->class_type === 'one_to_one' ? '1-on-1' : 'Demo');
            $curriculumGrade = trim(($sess->curriculum ?: '') . ' ' . ($sess->grade ? 'Grade ' . $sess->grade : ''));

            $calendarEvents[] = [
                'id'              => 'sess_' . $sess->id,
                'title'           => $sess->title,
                'start'           => $startIso,
                'end'             => $endIso,
                'allDay'          => empty($sess->start_time),
                'backgroundColor' => $bgColor,
                'borderColor'     => $borderColor,
                'textColor'       => $textColor,
                'extendedProps'   => [
                    'sessionId'          => $sess->id,
                    'title'              => $sess->title,
                    'subject'            => $sess->subject ?? 'N/A',
                    'classType'          => $classTypeLabel,
                    'curriculumGrade'    => $curriculumGrade,
                    'timeSlot'           => $timeSlotStr,
                    'dateFormatted'      => $sess->session_date->format('l, d M Y'),
                    'enrolledCount'      => count($enrolled),
                    'enrolledStudents'   => implode(', ', $enrolledNames),
                    'attendanceTaken'    => (bool) $sess->attendance_taken,
                    'attendanceTakenAt'  => $sess->attendance_taken_at ? $sess->attendance_taken_at->format('d M Y, h:i A') : '',
                    'presentCount'       => $summary['present'] ?? 0,
                    'absentCount'        => $summary['absent'] ?? 0,
                    'lateCount'          => $summary['late'] ?? 0,
                    'topicsCovered'      => $sess->topics_covered ?: '',
                    'facultyNotes'       => $sess->faculty_notes ?: '',
                    'status'             => $attStatus,
                    'statusLabel'        => $statusLabel,
                    'badgeClass'         => $badgeClass,
                    'icon'               => $icon,
                    'markUrl'            => route('faculty.attendance.session', $sess->id),
                ],
            ];
        }

        $initialDate = ($dateFrom && $dateFrom !== Carbon::today()->format('Y-m-d')) 
            ? $dateFrom 
            : Carbon::today()->format('Y-m-d');

        return view('faculty.attendance.records', compact(
            'faculty',
            'sessions',
            'metrics',
            'dateFrom',
            'dateTo',
            'preset',
            'allottedBatches',
            'activeView',
            'calendarEvents',
            'initialDate'
        ));
    }

    /**
     * Show attendance marking screen for a specific DailyClassSession.
     */
    public function markSession($id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $session = DailyClassSession::where('faculty_id', $faculty->id)
            ->with([
                'batch.studentDetails',
                'batch.tuitionSubjects.studentDetail',
                'tuitionSubject.studentDetail',
                'studentAttendances',
            ])
            ->findOrFail($id);

        $enrolledStudents = $session->getEnrolledStudents();

        return view('faculty.attendance.mark', compact('faculty', 'session', 'enrolledStudents'));
    }

    /**
     * Store or update attendance records for a DailyClassSession.
     */
    public function storeSessionAttendance(Request $request, $id)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $session = DailyClassSession::where('faculty_id', $faculty->id)->findOrFail($id);

        $validated = $request->validate([
            'attendance'     => 'required|array',
            'attendance.*'   => 'required|string|in:present,absent,late',
            'remarks'        => 'nullable|array',
            'remarks.*'      => 'nullable|string|max:255',
            'topics_covered' => 'nullable|string|max:1000',
        ]);

        $enrolledIds = $session->getEnrolledStudents()->pluck('id')->map(fn($v) => (int) $v)->all();
        $submittedIds = array_map('intval', array_keys($validated['attendance'] ?? []));
        $unauthorizedIds = array_diff($submittedIds, $enrolledIds);
        if (!empty($unauthorizedIds)) {
            $errMsg = 'Attendance payload contains students not enrolled in this class session.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $errMsg], 422);
            }
            return back()->with('error', $errMsg)->withInput();
        }

        DB::beginTransaction();
        try {
            $attendanceData = $validated['attendance'] ?? [];
            $remarksData = $validated['remarks'] ?? [];

            foreach ($attendanceData as $studentDetailId => $status) {
                DailyClassSessionStudent::updateOrCreate(
                    [
                        'daily_class_session_id' => $session->id,
                        'student_detail_id'      => $studentDetailId,
                    ],
                    [
                        'attendance_status'    => $status,
                        'attendance_remarks'   => $remarksData[$studentDetailId] ?? null,
                        'attendance_marked_at' => Carbon::now(),
                        'marked_by'            => $user->id,
                    ]
                );
            }

            // Update session attendance metadata and mark status completed
            $session->update([
                'attendance_taken'    => true,
                'attendance_taken_at' => Carbon::now(),
                'topics_covered'      => $validated['topics_covered'] ?? $session->topics_covered,
                'status'              => 'completed',
                'status_updated_at'   => Carbon::now(),
                'updated_by'          => $user->id,
            ]);

            DB::commit();

            $msg = 'Attendance recorded successfully for ' . count($attendanceData) . ' student(s).';

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $msg,
                    'summary' => $session->attendance_summary,
                ]);
            }

            return back()->with('success', $msg);

        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to save attendance: ' . $e->getMessage()], 500);
            }
            return back()->with('error', 'Failed to save attendance: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display Student-Wise Attendance Sheet.
     */
    public function studentSheet(Request $request, $studentId = null)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $batchIds = Batch::where('faculty_id', $faculty->id)->pluck('id');

        // All active students under this faculty
        $allStudents = StudentDetail::where(function ($q) use ($batchIds, $faculty) {
            $q->whereHas('tuitionSubjects', function ($tq) use ($batchIds, $faculty) {
                $tq->where('faculty_id', $faculty->id)
                   ->orWhereHas('batches', fn($bq) => $bq->whereIn('batches.id', $batchIds));
            });
        })
        ->orderBy('student_name')
        ->get();

        $selectedStudentId = $studentId ?: $request->query('student_id');

        // Default to first student if none selected
        if (!$selectedStudentId && $allStudents->isNotEmpty()) {
            $selectedStudentId = $allStudents->first()->id;
        }

        $selectedStudent = null;
        $sessionLogs = collect();
        $stats = [
            'total_scheduled' => 0,
            'total_conducted' => 0,
            'present_count'   => 0,
            'absent_count'    => 0,
            'late_count'      => 0,
            'percentage'      => 0,
        ];

        // Date range
        $month = $request->query('month', Carbon::now()->format('Y-m')); // e.g. 2026-11
        $startDate = Carbon::parse($month . '-01')->startOfMonth();
        $endDate = Carbon::parse($month . '-01')->endOfMonth();

        if ($selectedStudentId) {
            $selectedStudent = $allStudents->firstWhere('id', $selectedStudentId);

            if ($selectedStudent) {
                // Find all sessions where this student was enrolled under this faculty
                // 1. Batches student is enrolled in that belong to this faculty
                $studentBatchIds = DB::table('batch_students')
                    ->where('student_detail_id', $selectedStudent->id)
                    ->whereIn('batch_id', $batchIds)
                    ->pluck('batch_id');

                // 2. 1-on-1 tuition subject ids belonging to this student & faculty
                $tuitionSubjectIds = TuitionSubject::where('student_detail_id', $selectedStudent->id)
                    ->where('faculty_id', $faculty->id)
                    ->pluck('id');

                // Query DailyClassSessions for this date range
                $sessionsQuery = DailyClassSession::where('faculty_id', $faculty->id)
                    ->where(function ($q) use ($studentBatchIds, $tuitionSubjectIds) {
                        $q->whereIn('batch_id', $studentBatchIds)
                          ->orWhereIn('tuition_subject_id', $tuitionSubjectIds);
                    })
                    ->whereDate('session_date', '>=', $startDate->format('Y-m-d'))
                    ->whereDate('session_date', '<=', $endDate->format('Y-m-d'))
                    ->with([
                        'batch',
                        'tuitionSubject',
                        'studentAttendances' => function ($sq) use ($selectedStudent) {
                            $sq->where('student_detail_id', $selectedStudent->id);
                        },
                    ])
                    ->orderBy('session_date', 'desc')
                    ->orderBy('start_time', 'desc');

                $sessionLogs = $sessionsQuery->get();

                // Compute statistics
                $totalScheduled = $sessionLogs->count();
                $conducted = 0;
                $present = 0;
                $absent = 0;
                $late = 0;

                foreach ($sessionLogs as $sess) {
                    $att = $sess->studentAttendances->first();
                    if ($att && !empty($att->attendance_status)) {
                        $conducted++;
                        if ($att->attendance_status === 'present') {
                            $present++;
                        } elseif ($att->attendance_status === 'absent') {
                            $absent++;
                        } elseif ($att->attendance_status === 'late') {
                            $late++;
                        }
                    } elseif ($sess->attendance_taken) {
                        // Attendance was taken for session, but this student had no record (assume absent or unrecorded)
                        $conducted++;
                        $absent++;
                    }
                }

                $percentage = $conducted > 0 ? round((($present + $late) / $conducted) * 100, 1) : 0;

                $stats = [
                    'total_scheduled' => $totalScheduled,
                    'total_conducted' => $conducted,
                    'present_count'   => $present,
                    'absent_count'    => $absent,
                    'late_count'      => $late,
                    'percentage'      => $percentage,
                ];

                // Export to CSV if requested
                if ($request->query('export') === 'csv') {
                    return $this->exportStudentSheetCsv($selectedStudent, $sessionLogs, $month, $stats);
                }
            }
        }

        $calendarEvents = [];
        $todayStr = Carbon::today()->format('Y-m-d');

        foreach ($sessionLogs as $s) {
            $att = $s->studentAttendances->first();
            $attStatus = $att ? $att->attendance_status : ($s->attendance_taken ? 'absent' : 'pending');
            $remarks = $att ? $att->attendance_remarks : '';
            $isFuture = $s->session_date->format('Y-m-d') > $todayStr;

            if (!empty($attStatus) && in_array($attStatus, ['present', 'absent', 'late'])) {
                // Keep
            } elseif ($s->attendance_taken) {
                $attStatus = 'absent';
            } elseif ($isFuture) {
                $attStatus = 'upcoming';
            } else {
                $attStatus = 'pending';
            }

            switch ($attStatus) {
                case 'present':
                    $bgColor = '#ecfdf5';
                    $borderColor = '#10b981';
                    $textColor = '#065f46';
                    $statusLabel = 'Present';
                    $badgeClass = 'bg-success text-white';
                    $icon = 'ti ti-circle-check';
                    break;
                case 'absent':
                    $bgColor = '#fff1f2';
                    $borderColor = '#f43f5e';
                    $textColor = '#9f1239';
                    $statusLabel = 'Absent';
                    $badgeClass = 'bg-danger text-white';
                    $icon = 'ti ti-circle-x';
                    break;
                case 'late':
                    $bgColor = '#fffbeb';
                    $borderColor = '#f59e0b';
                    $textColor = '#92400e';
                    $statusLabel = 'Late';
                    $badgeClass = 'bg-warning text-dark';
                    $icon = 'ti ti-clock';
                    break;
                case 'upcoming':
                    $bgColor = '#eff6ff';
                    $borderColor = '#3b82f6';
                    $textColor = '#1e40af';
                    $statusLabel = 'Upcoming';
                    $badgeClass = 'bg-primary text-white';
                    $icon = 'ti ti-calendar';
                    break;
                default:
                    $bgColor = '#f3f4f6';
                    $borderColor = '#9ca3af';
                    $textColor = '#374151';
                    $statusLabel = 'Pending Marking';
                    $badgeClass = 'bg-secondary text-white';
                    $icon = 'ti ti-hourglass';
                    break;
            }

            $dateStr = $s->session_date->format('Y-m-d');
            $timeSlotStr = $s->time_slot ?: trim("{$s->start_time} - {$s->end_time}", ' -');

            $startIso = $dateStr;
            $endIso = null;
            if (!empty($s->start_time)) {
                $cleanStart = substr(trim($s->start_time), 0, 5);
                if (preg_match('/^\d{2}:\d{2}$/', $cleanStart)) {
                    $startIso = "{$dateStr}T{$cleanStart}:00";
                }
            }
            if (!empty($s->end_time)) {
                $cleanEnd = substr(trim($s->end_time), 0, 5);
                if (preg_match('/^\d{2}:\d{2}$/', $cleanEnd)) {
                    $endIso = "{$dateStr}T{$cleanEnd}:00";
                }
            }

            $calendarEvents[] = [
                'id'              => 'sess_' . $s->id,
                'title'           => ($s->subject ?? 'Class'),
                'start'           => $startIso,
                'end'             => $endIso,
                'allDay'          => empty($s->start_time),
                'backgroundColor' => $bgColor,
                'borderColor'     => $borderColor,
                'textColor'       => $textColor,
                'extendedProps'   => [
                    'sessionId'      => $s->id,
                    'subjectName'    => $s->subject ?? 'N/A',
                    'classTitle'     => $s->title,
                    'classType'      => $s->class_type === 'batch' ? 'Batch' : '1-on-1',
                    'timeSlot'       => $timeSlotStr,
                    'dateFormatted'  => $s->session_date->format('l, d M Y'),
                    'status'         => $attStatus,
                    'statusLabel'    => $statusLabel,
                    'badgeClass'     => $badgeClass,
                    'icon'           => $icon,
                    'topicsCovered'  => $s->topics_covered ?: '',
                    'remarks'        => $remarks ?: '',
                ],
            ];
        }

        $activeView = $request->query('view', 'sheet');
        $initialDate = $month . '-01';

        return view('faculty.attendance.student_sheet', compact(
            'faculty',
            'allStudents',
            'selectedStudent',
            'sessionLogs',
            'stats',
            'month',
            'activeView',
            'calendarEvents',
            'initialDate'
        ));
    }

    /**
     * Stream CSV export for a student attendance sheet.
     */
    protected function exportStudentSheetCsv(StudentDetail $student, $sessionLogs, string $month, array $stats): StreamedResponse
    {
        $filename = "Attendance_Sheet_{$student->enrollment_number}_{$month}.csv";

        return response()->streamDownload(function () use ($student, $sessionLogs, $month, $stats) {
            $handle = fopen('php://output', 'w');

            // Header info
            fputcsv($handle, ['RADICLE STUDY - STUDENT ATTENDANCE SHEET']);
            fputcsv($handle, ['Student Name', $this->sanitizeCsvCell($student->student_name)]);
            fputcsv($handle, ['Enrollment No', $this->sanitizeCsvCell($student->enrollment_number)]);
            fputcsv($handle, ['Month / Period', Carbon::parse($month . '-01')->format('F Y')]);
            fputcsv($handle, ['Total Conducted Classes', $stats['total_conducted']]);
            fputcsv($handle, ['Present Classes', $stats['present_count']]);
            fputcsv($handle, ['Absent Classes', $stats['absent_count']]);
            fputcsv($handle, ['Attendance Percentage', $stats['percentage'] . '%']);
            fputcsv($handle, []); // blank line

            // Table columns
            fputcsv($handle, ['Session Date', 'Day', 'Time Slot', 'Class / Batch', 'Subject', 'Attendance Status', 'Remarks', 'Topics Covered']);

            foreach ($sessionLogs as $s) {
                $att = $s->studentAttendances->first();
                $status = $att ? strtoupper($att->attendance_status ?? 'NOT RECORDED') : 'NOT RECORDED';
                $remarks = $att ? ($att->attendance_remarks ?? '') : '';

                fputcsv($handle, [
                    $s->session_date->format('Y-m-d'),
                    $s->day ?? $s->session_date->format('l'),
                    $this->sanitizeCsvCell($s->time_slot ?? "{$s->start_time} - {$s->end_time}"),
                    $this->sanitizeCsvCell($s->title),
                    $this->sanitizeCsvCell($s->subject ?? 'N/A'),
                    $status,
                    $this->sanitizeCsvCell($remarks),
                    $this->sanitizeCsvCell($s->topics_covered ?? ''),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Neutralize spreadsheet formula injection characters in CSV exports.
     */
    protected function sanitizeCsvCell(?string $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^\s*[=+\-@\t\r]/', $str)) {
            return "'" . $str;
        }
        return $str;
    }
}

