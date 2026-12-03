<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\DailyClassSession;
use App\Models\StudentDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CancelledClassController extends Controller
{
    /**
     * Resolve the StudentDetail model for the currently logged in student.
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
     * Dedicated listing for Cancelled Classes & Rescheduled Makeup Sessions for the Student.
     */
    public function index(Request $request)
    {
        $studentDetail = $this->getStudentDetail();

        if (!$studentDetail) {
            return redirect()->route('student.dashboard')->with('error', 'Student record not found.');
        }

        $statusFilter = $request->query('reschedule_status', 'all');
        $search       = trim((string) $request->query('search', ''));

        // Identify student's enrolled tuition subjects and batches
        $tuitionSubjectIds = $studentDetail->tuitionSubjects->pluck('id')->toArray();
        $batchIds = DB::table('batch_students')
            ->where('student_detail_id', $studentDetail->id)
            ->pluck('batch_id')
            ->toArray();

        // Scope builder helper closure
        $applyStudentScope = function ($q) use ($tuitionSubjectIds, $batchIds) {
            $q->where(function ($sub) use ($tuitionSubjectIds, $batchIds) {
                if (!empty($tuitionSubjectIds) && !empty($batchIds)) {
                    $sub->whereIn('tuition_subject_id', $tuitionSubjectIds)
                        ->orWhere(function ($bq) use ($batchIds) {
                            $bq->whereIn('batch_id', $batchIds)
                               ->where('is_extra_hour', false);
                        });
                } elseif (!empty($tuitionSubjectIds)) {
                    $sub->whereIn('tuition_subject_id', $tuitionSubjectIds);
                } elseif (!empty($batchIds)) {
                    $sub->whereIn('batch_id', $batchIds)
                        ->where('is_extra_hour', false);
                } else {
                    $sub->whereRaw('1 = 0');
                }
            });
        };

        // Query sessions:
        // Either:
        // 1. Cancelled sessions (status = 'cancelled')
        // 2. Rescheduled makeup sessions (is_rescheduled = 1 and rescheduled_from_session_id is not null)
        $query = DailyClassSession::query()
            ->where(function ($q) {
                $q->where('status', 'cancelled')
                  ->orWhere(function ($rq) {
                      $rq->where('is_rescheduled', true)
                         ->whereNotNull('rescheduled_from_session_id');
                  });
            })
            ->where($applyStudentScope)
            ->with([
                'faculty.user',
                'batch.googleMeetLink',
                'tuitionSubject.googleMeetLink',
                'tuitionSubject.studentDetail',
                'rescheduledTo.faculty.user',
                'rescheduledTo.batch.googleMeetLink',
                'rescheduledTo.tuitionSubject.googleMeetLink',
                'rescheduledFrom.faculty.user',
                'studentAttendances' => function ($sq) use ($studentDetail) {
                    $sq->where('student_detail_id', $studentDetail->id);
                },
            ]);

        // Lifecycle Sub-Filter
        if ($statusFilter === 'pending') {
            // Cancelled and not rescheduled yet
            $query->where('status', 'cancelled')
                  ->whereNull('rescheduled_to_session_id');
        } elseif ($statusFilter === 'rescheduled') {
            // Upcoming makeup sessions that have been rescheduled
            $query->where('is_rescheduled', true)
                  ->whereNotNull('rescheduled_from_session_id')
                  ->whereIn('status', ['available', 'pending'])
                  ->where('attendance_taken', false);
        } elseif ($statusFilter === 'completed') {
            // Completed makeup sessions
            $query->where('is_rescheduled', true)
                  ->whereNotNull('rescheduled_from_session_id')
                  ->where(function ($sub) {
                      $sub->where('status', 'completed')
                          ->orWhere('attendance_taken', true);
                  });
        }

        // Search Filter
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('time_slot', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%")
                  ->orWhere('reschedule_reason', 'like', "%{$search}%")
                  ->orWhereHas('faculty.user', fn($fq) => $fq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('batch', fn($bq) => $bq->where('batch_name', 'like', "%{$search}%"));
            });
        }

        $sessions = $query->orderBy('session_date', 'desc')
                          ->orderBy('start_time', 'asc')
                          ->paginate(20)
                          ->withQueryString();

        // Calculate counts
        $allStudentCancelled = DailyClassSession::query()
            ->where('status', 'cancelled')
            ->where($applyStudentScope)
            ->whereNull('rescheduled_to_session_id')
            ->count();

        $allRescheduledUpcoming = DailyClassSession::query()
            ->where('is_rescheduled', true)
            ->whereNotNull('rescheduled_from_session_id')
            ->whereIn('status', ['available', 'pending'])
            ->where('attendance_taken', false)
            ->where($applyStudentScope)
            ->count();

        $allRescheduledCompleted = DailyClassSession::query()
            ->where('is_rescheduled', true)
            ->whereNotNull('rescheduled_from_session_id')
            ->where(function ($sub) {
                $sub->where('status', 'completed')
                    ->orWhere('attendance_taken', true);
            })
            ->where($applyStudentScope)
            ->count();

        $counts = [
            'total'       => $allStudentCancelled + $allRescheduledUpcoming + $allRescheduledCompleted,
            'pending'     => $allStudentCancelled,
            'rescheduled' => $allRescheduledUpcoming,
            'completed'   => $allRescheduledCompleted,
        ];

        return view('students.cancelled_classes.index', compact(
            'studentDetail',
            'sessions',
            'counts',
            'statusFilter',
            'search'
        ));
    }
}

