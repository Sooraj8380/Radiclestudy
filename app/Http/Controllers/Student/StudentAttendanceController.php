<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DailyClassSession;
use App\Models\DailyClassSessionStudent;
use App\Models\StudentDetail;
use App\Models\TuitionSubject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentAttendanceController extends Controller
{
    /**
     * Resolve the StudentDetail model for the currently logged in student user.
     */
    protected function getStudentDetail(): ?StudentDetail
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }

        // 1. studentAuth relation
        $studentDetail = StudentDetail::whereHas('studentAuth', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->with([
            'studentAuth',
            'tuitionSubjects.faculty.user',
            'tuitionSubjects.batches.faculty.user',
        ])->first();

        // 2. Email fallback
        if (!$studentDetail && !empty($user->email)) {
            $studentDetail = StudentDetail::where('email', $user->email)
                ->with([
                    'studentAuth',
                    'tuitionSubjects.faculty.user',
                    'tuitionSubjects.batches.faculty.user',
                ])->first();
        }

        // 3. Enrollment number fallback only (never match by non-unique student_name)
        if (!$studentDetail) {
            $studentDetail = StudentDetail::where('enrollment_number', $user->name)
                ->with([
                    'studentAuth',
                    'tuitionSubjects.faculty.user',
                    'tuitionSubjects.batches.faculty.user',
                ])->first();
        }

        return $studentDetail;
    }

    /**
     * Display Attendance Dashboard & Subject-Wise Attendance Breakdown for the Student.
     */
    public function index(Request $request)
    {
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student record not found.');
        }

        $allTuitionSubjects = $studentDetail->tuitionSubjects ?? collect();

        // Date / Month filter
        $month = $request->query('month', 'all'); // 'all', or '2026-11'
        $selectedSubjectId = $request->query('subject_id', 'all');

        $startDate = null;
        $endDate = null;
        if ($month !== 'all') {
            try {
                $startDate = Carbon::parse($month . '-01')->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::parse($month . '-01')->endOfMonth()->format('Y-m-d');
            } catch (\Exception $e) {
                $startDate = null;
                $endDate = null;
                $month = 'all';
            }
        }

        $subjectBreakdowns = [];
        $overallTotal = 0;
        $overallPresent = 0;
        $overallAbsent = 0;
        $overallLate = 0;

        foreach ($allTuitionSubjects as $subject) {
            // Check if student enrolled in this subject is filtered out
            if ($selectedSubjectId !== 'all' && (string) $subject->id !== (string) $selectedSubjectId) {
                continue;
            }

            // Find batch IDs associated with this tuition subject
            $subjectBatchIds = DB::table('batch_students')
                ->where('student_detail_id', $studentDetail->id)
                ->where('tuition_subject_id', $subject->id)
                ->pluck('batch_id')
                ->toArray();

            // Query daily class sessions matching this subject
            $sessionQuery = DailyClassSession::query()
                ->where(function ($q) use ($subject, $subjectBatchIds) {
                    if (!empty($subjectBatchIds)) {
                        $q->where(function ($bq) use ($subjectBatchIds) {
                            $bq->whereIn('batch_id', $subjectBatchIds)
                               ->where('is_extra_hour', false);
                        })->orWhere('tuition_subject_id', $subject->id);
                    } else {
                        $q->where('tuition_subject_id', $subject->id);
                    }
                })
                ->where('status', '!=', 'cancelled')
                ->with([
                    'faculty.user',
                    'batch',
                    'studentAttendances' => function ($sq) use ($studentDetail) {
                        $sq->where('student_detail_id', $studentDetail->id);
                    },
                ]);

            if ($startDate && $endDate) {
                $sessionQuery->whereDate('session_date', '>=', $startDate)
                    ->whereDate('session_date', '<=', $endDate);
            }

            $sessions = $sessionQuery->orderBy('session_date', 'desc')
                ->orderBy('start_time', 'desc')
                ->get();

            $subTotal = 0;
            $subPresent = 0;
            $subAbsent = 0;
            $subLate = 0;
            $subUpcoming = 0;
            $sessionLogs = [];

            $today = Carbon::today()->format('Y-m-d');

            foreach ($sessions as $session) {
                $att = $session->studentAttendances->first();
                $attStatus = $att ? $att->attendance_status : null;
                $remarks = $att ? $att->attendance_remarks : null;
                $isFuture = $session->session_date->format('Y-m-d') > $today;

                if (!empty($attStatus)) {
                    $subTotal++;
                    if ($attStatus === 'present') {
                        $subPresent++;
                    } elseif ($attStatus === 'absent') {
                        $subAbsent++;
                    } elseif ($attStatus === 'late') {
                        $subLate++;
                    }
                } elseif ($session->attendance_taken) {
                    // Faculty marked attendance for session but student record not explicitly set -> mark absent
                    $subTotal++;
                    $subAbsent++;
                    $attStatus = 'absent';
                } elseif ($isFuture) {
                    $subUpcoming++;
                    $attStatus = 'upcoming';
                } else {
                    // Past session where faculty hasn't submitted attendance yet
                    $attStatus = 'pending';
                }

                $facultyName = $session->faculty?->user?->name 
                    ?: ($subject->faculty?->user?->name ?: 'Staff Tutor');

                $sessionLogs[] = [
                    'session_id'     => $session->id,
                    'date'           => $session->session_date,
                    'day'            => $session->day ?: $session->session_date->format('l'),
                    'time_slot'      => $session->time_slot ?: "{$session->start_time} - {$session->end_time}",
                    'class_type'     => $session->class_type,
                    'title'          => $session->title,
                    'faculty_name'   => $facultyName,
                    'status'         => $attStatus, // present, absent, late, upcoming, pending
                    'remarks'        => $remarks,
                    'topics_covered' => $session->topics_covered,
                    'is_taken'       => (bool) $session->attendance_taken,
                ];
            }

            $subPercentage = $subTotal > 0 ? round((($subPresent + $subLate) / $subTotal) * 100, 1) : 0;

            $overallTotal += $subTotal;
            $overallPresent += $subPresent;
            $overallAbsent += $subAbsent;
            $overallLate += $subLate;

            $assignedFaculty = $subject->faculty?->user?->name 
                ?: ($subject->batches->first()?->faculty?->user?->name ?: 'Assigned Faculty');

            $subjectBreakdowns[] = [
                'subject_id'      => $subject->id,
                'subject_name'    => $subject->subjects,
                'curriculum'      => $subject->curriculum,
                'grade'           => $subject->grade,
                'course_type'     => $subject->course_type,
                'faculty_name'    => $assignedFaculty,
                'total_conducted' => $subTotal,
                'present_count'   => $subPresent,
                'absent_count'    => $subAbsent,
                'late_count'      => $subLate,
                'upcoming_count'  => $subUpcoming,
                'percentage'      => $subPercentage,
                'sessions'        => $sessionLogs,
            ];
        }

        $overallPercentage = $overallTotal > 0 ? round((($overallPresent + $overallLate) / $overallTotal) * 100, 1) : 0;

        $overallStats = [
            'total_conducted' => $overallTotal,
            'present_count'   => $overallPresent,
            'absent_count'    => $overallAbsent,
            'late_count'      => $overallLate,
            'percentage'      => $overallPercentage,
        ];

        // Prepare Calendar Events
        $allCalendarBatchIds = [];
        if ($selectedSubjectId !== 'all') {
            $allCalendarBatchIds = DB::table('batch_students')
                ->where('student_detail_id', $studentDetail->id)
                ->where('tuition_subject_id', $selectedSubjectId)
                ->pluck('batch_id')
                ->toArray();
            $calendarSubjectIds = [(int) $selectedSubjectId];
        } else {
            $allCalendarBatchIds = DB::table('batch_students')
                ->where('student_detail_id', $studentDetail->id)
                ->pluck('batch_id')
                ->toArray();
            $calendarSubjectIds = $allTuitionSubjects->pluck('id')->toArray();
        }

        $calendarSessionQuery = DailyClassSession::query()
            ->where(function ($q) use ($calendarSubjectIds, $allCalendarBatchIds) {
                if (!empty($allCalendarBatchIds)) {
                    $q->where(function ($bq) use ($allCalendarBatchIds) {
                        $bq->whereIn('batch_id', $allCalendarBatchIds)
                           ->where('is_extra_hour', false);
                    })->orWhereIn('tuition_subject_id', $calendarSubjectIds);
                } else {
                    $q->whereIn('tuition_subject_id', $calendarSubjectIds);
                }
            })
            ->where('status', '!=', 'cancelled')
            ->with([
                'faculty.user',
                'batch',
                'tuitionSubject',
                'studentAttendances' => function ($sq) use ($studentDetail) {
                    $sq->where('student_detail_id', $studentDetail->id);
                },
            ])
            ->orderBy('session_date', 'asc')
            ->orderBy('start_time', 'asc');

        $calendarSessions = $calendarSessionQuery->get();
        $calendarEvents = [];
        $todayStr = Carbon::today()->format('Y-m-d');

        foreach ($calendarSessions as $sess) {
            $att = $sess->studentAttendances->first();
            $attStatus = $att ? $att->attendance_status : null;
            $remarks = $att ? $att->attendance_remarks : null;
            $isFuture = $sess->session_date->format('Y-m-d') > $todayStr;

            if (!empty($attStatus)) {
                // present, absent, late
            } elseif ($sess->attendance_taken) {
                $attStatus = 'absent';
            } elseif ($isFuture) {
                $attStatus = 'upcoming';
            } else {
                $attStatus = 'pending';
            }

            $subjectModel = $sess->tuitionSubject ?? ($sess->batch?->tuitionSubject ?? null);
            $subjName = $sess->subject ?: ($subjectModel?->subjects ?: 'Class Session');
            $fName = $sess->faculty?->user?->name ?: ($subjectModel?->faculty?->user?->name ?: 'Staff Tutor');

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

            $calendarEvents[] = [
                'id'              => 'sess_' . $sess->id,
                'title'           => $subjName,
                'start'           => $startIso,
                'end'             => $endIso,
                'allDay'          => empty($sess->start_time),
                'backgroundColor' => $bgColor,
                'borderColor'     => $borderColor,
                'textColor'       => $textColor,
                'extendedProps'   => [
                    'sessionId'      => $sess->id,
                    'subjectName'    => $subjName,
                    'grade'          => $subjectModel?->grade ?? '',
                    'curriculum'     => $subjectModel?->curriculum ?? '',
                    'courseType'     => ucfirst($subjectModel?->course_type ?? $sess->class_type ?? 'Course'),
                    'classTitle'     => $sess->title ?: ($sess->batch?->batch_name ?? $subjName),
                    'facultyName'    => $fName,
                    'timeSlot'       => $timeSlotStr,
                    'dateFormatted'  => $sess->session_date->format('l, d M Y'),
                    'status'         => $attStatus,
                    'statusLabel'    => $statusLabel,
                    'badgeClass'     => $badgeClass,
                    'icon'           => $icon,
                    'topicsCovered'  => $sess->topics_covered ?: '',
                    'remarks'        => $remarks ?: '',
                    'attendanceTaken'=> (bool)$sess->attendance_taken,
                ],
            ];
        }

        $activeView = $request->query('view', 'breakdown');
        $initialDate = ($month !== 'all') ? ($month . '-01') : Carbon::today()->format('Y-m-d');

        return view('students.attendance.index', compact(
            'studentDetail',
            'allTuitionSubjects',
            'subjectBreakdowns',
            'overallStats',
            'month',
            'selectedSubjectId',
            'activeView',
            'calendarEvents',
            'initialDate'
        ));
    }
}

