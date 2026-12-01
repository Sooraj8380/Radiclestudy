<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\Faculty;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAttendanceController extends Controller
{
    /**
     * Display Attendance Sheet for Admin (Read-Only: List & Calendar view).
     */
    public function index(Request $request)
    {
        // 1. Date range filters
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
                $dateFrom = Carbon::now()->startOfMonth()->format('Y-m-d');
                $dateTo = Carbon::now()->endOfMonth()->format('Y-m-d');
                $preset = 'this_month';
            }
        }

        // 2. Query builder for Table / List view
        $query = DailyClassSession::query()
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo)
            ->with([
                'faculty.user',
                'batch.studentDetails',
                'tuitionSubject.studentDetail',
                'studentAttendances.studentDetail',
            ]);

        // Faculty filter
        if ($request->filled('faculty_id') && $request->query('faculty_id') !== 'all') {
            $query->where('faculty_id', $request->query('faculty_id'));
        }

        // Class type filter
        if ($request->filled('class_type') && $request->query('class_type') !== 'all') {
            $query->where('class_type', $request->query('class_type'));
        }

        // Batch filter
        if ($request->filled('batch_id') && $request->query('batch_id') !== 'all') {
            $query->where('batch_id', $request->query('batch_id'));
        }

        // Attendance taken filter
        if ($request->filled('attendance_status') && $request->query('attendance_status') !== 'all') {
            if ($request->query('attendance_status') === 'taken') {
                $query->where('attendance_taken', true);
            } elseif ($request->query('attendance_status') === 'pending') {
                $query->where('attendance_taken', false);
            }
        }

        $sessions = $query->orderBy('session_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->paginate(15)
            ->withQueryString();

        // 3. High-level Metrics for the selected date range
        $baseMetricsQuery = DailyClassSession::query()
            ->whereDate('session_date', '>=', $dateFrom)
            ->whereDate('session_date', '<=', $dateTo);

        if ($request->filled('faculty_id') && $request->query('faculty_id') !== 'all') {
            $baseMetricsQuery->where('faculty_id', $request->query('faculty_id'));
        }

        $totalClasses = (clone $baseMetricsQuery)->count();
        $attendanceTakenCount = (clone $baseMetricsQuery)->where('attendance_taken', true)->count();
        $attendancePendingCount = $totalClasses - $attendanceTakenCount;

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

        // 4. Query for Calendar events (All matching sessions for calendar navigation)
        $calendarQuery = DailyClassSession::query()
            ->where('status', '!=', 'cancelled')
            ->with([
                'faculty.user',
                'batch.studentDetails',
                'tuitionSubject.studentDetail',
                'studentAttendances.studentDetail',
            ]);

        if ($request->filled('faculty_id') && $request->query('faculty_id') !== 'all') {
            $calendarQuery->where('faculty_id', $request->query('faculty_id'));
        }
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
            $facultyName = $sess->faculty?->user?->name ?? 'Staff Tutor';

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
                    'facultyName'        => $facultyName,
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
                ],
            ];
        }

        $allFaculties = Faculty::with('user')->get();
        $allBatches = Batch::orderBy('batch_name')->get();

        $activeView = $request->query('view', 'list');
        $initialDate = ($dateFrom && $dateFrom !== Carbon::today()->format('Y-m-d')) 
            ? $dateFrom 
            : Carbon::today()->format('Y-m-d');

        return view('admin.attendance.index', compact(
            'sessions',
            'metrics',
            'dateFrom',
            'dateTo',
            'preset',
            'allFaculties',
            'allBatches',
            'activeView',
            'calendarEvents',
            'initialDate'
        ));
    }
}

