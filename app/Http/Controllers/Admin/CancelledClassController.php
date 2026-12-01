<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyClassSession;
use App\Models\Faculty;
use App\Services\ClassRescheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CancelledClassController extends Controller
{
    /**
     * Dedicated listing for all cancelled classes across the academy.
     */
    public function index(Request $request)
    {
        $statusFilter = $request->query('reschedule_status', 'all');
        $dateFrom     = $request->query('date_from');
        $dateTo       = $request->query('date_to');
        $facultyId    = $request->query('faculty_id');
        $classType    = $request->query('class_type');
        $search       = trim((string) $request->query('search', ''));

        // Base Query: All cancelled sessions
        $query = DailyClassSession::where('status', 'cancelled')
            ->with([
                'faculty.user',
                'batch.tuitionSubjects.studentDetail',
                'batch.googleMeetLink',
                'tuitionSubject.studentDetail',
                'tuitionSubject.googleMeetLink',
                'demoClass.enquiry',
                'updater',
                'rescheduledTo.faculty.user',
                'rescheduledTo.batch.googleMeetLink',
                'rescheduledTo.tuitionSubject.googleMeetLink',
                'rescheduledFrom',
            ]);

        // Lifecycle Sub-Filter
        if ($statusFilter === 'pending') {
            $query->whereNull('rescheduled_to_session_id');
        } elseif ($statusFilter === 'rescheduled') {
            $query->whereNotNull('rescheduled_to_session_id')
                  ->whereHas('rescheduledTo', function ($rq) {
                      $rq->whereIn('status', ['available', 'pending'])
                         ->where('attendance_taken', false);
                  });
        } elseif ($statusFilter === 'completed') {
            $query->whereNotNull('rescheduled_to_session_id')
                  ->whereHas('rescheduledTo', function ($rq) {
                      $rq->where(function ($sub) {
                          $sub->where('status', 'completed')
                              ->orWhere('attendance_taken', true);
                      });
                  });
        }

        // Date Range Filter
        if (!empty($dateFrom)) {
            $query->whereDate('session_date', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $query->whereDate('session_date', '<=', $dateTo);
        }

        // Faculty Filter
        if (!empty($facultyId)) {
            $query->where('faculty_id', $facultyId);
        }

        // Class Type Filter (batch, one_to_one, demo_class)
        if (!empty($classType) && in_array($classType, ['batch', 'one_to_one', 'demo_class'])) {
            $query->where('class_type', $classType);
        }

        // Search Query
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('time_slot', 'like', "%{$search}%")
                  ->orWhere('reason', 'like', "%{$search}%")
                  ->orWhereHas('faculty.user', fn($fq) => $fq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('tuitionSubject.studentDetail', fn($sq) => $sq->where('student_name', 'like', "%{$search}%"))
                  ->orWhereHas('batch', fn($bq) => $bq->where('batch_name', 'like', "%{$search}%"));
            });
        }

        $sessions = $query->orderBy('session_date', 'desc')
                          ->orderBy('start_time', 'asc')
                          ->paginate(25)
                          ->withQueryString();

        // Metric Counts
        $allCancelled = DailyClassSession::where('status', 'cancelled')->with('rescheduledTo')->get();
        $pendingCount = $allCancelled->whereNull('rescheduled_to_session_id')->count();
        $rescheduledCount = 0;
        $completedCount = 0;

        foreach ($allCancelled->whereNotNull('rescheduled_to_session_id') as $cs) {
            $target = $cs->rescheduledTo;
            if ($target && ($target->status === 'completed' || $target->attendance_taken)) {
                $completedCount++;
            } else {
                $rescheduledCount++;
            }
        }

        $counts = [
            'total'       => $allCancelled->count(),
            'pending'     => $pendingCount,
            'rescheduled' => $rescheduledCount,
            'completed'   => $completedCount,
        ];

        $faculties = Faculty::with('user')->where('status', 'active')->get();

        return view('admin.cancelled_classes.index', compact(
            'sessions',
            'counts',
            'faculties',
            'statusFilter',
            'dateFrom',
            'dateTo',
            'facultyId',
            'classType',
            'search'
        ));
    }

    /**
     * Dedicated full-page reschedule interface with weekly timetable grid chart.
     */
    public function showReschedulePage(Request $request, $id, ClassRescheduleService $service)
    {
        $session = DailyClassSession::with([
            'faculty.user',
            'tuitionSubject.studentDetail',
            'tuitionSubject.googleMeetLink',
            'batch.tuitionSubjects.studentDetail',
            'batch.googleMeetLink',
            'demoClass.enquiry',
            'rescheduledTo',
            'rescheduledFrom',
        ])->findOrFail($id);

        if ($session->status !== 'cancelled') {
            return redirect()->route('admin.cancelled_classes.index')
                ->with('error', 'Only cancelled class sessions can be rescheduled.');
        }

        if ($session->rescheduled_to_session_id) {
            return redirect()->route('admin.cancelled_classes.index')
                ->with('error', 'This class session has already been rescheduled.');
        }

        $weekStart = $request->query('week_start');
        if (!$weekStart) {
            $weekStart = Carbon::now()->startOfWeek()->format('Y-m-d');
        }

        $initialMatrix = $service->getWeeklyAvailabilityMatrix($session, $weekStart);

        $meetLink = null;
        if ($session->class_type === 'batch' && $session->batch) {
            $meetLink = $session->batch->googleMeetLink->meet_link ?? null;
        } elseif ($session->tuitionSubject) {
            $meetLink = $session->tuitionSubject->effective_meet_link->meet_link ?? null;
        }

        return view('admin.cancelled_classes.reschedule', compact(
            'session',
            'initialMatrix',
            'weekStart',
            'meetLink'
        ));
    }

    /**
     * JSON API to fetch weekly mutual availability matrix for AJAX week navigation.
     */
    public function getWeeklyAvailabilityJson(Request $request, $id, ClassRescheduleService $service)
    {
        $session = DailyClassSession::findOrFail($id);
        $weekStart = $request->query('week_start', Carbon::now()->startOfWeek()->format('Y-m-d'));

        $data = $service->getWeeklyAvailabilityMatrix($session, $weekStart);
        return response()->json($data);
    }

    /**
     * Check mutual availability for rescheduling a cancelled class.
     */
    public function checkAvailability(Request $request, $id, ClassRescheduleService $service)
    {
        $session = DailyClassSession::findOrFail($id);
        $targetDate = $request->query('date', Carbon::tomorrow()->format('Y-m-d'));

        $data = $service->getAvailableSlotsForDate($session, $targetDate);
        return response()->json($data);
    }

    /**
     * Reschedule a cancelled session to a new date and time with preserved meeting link.
     */
    public function reschedule(Request $request, $id, ClassRescheduleService $service)
    {
        $session = DailyClassSession::findOrFail($id);

        $validated = $request->validate([
            'target_date'   => 'required|date',
            'time_slot'     => 'required|string',
            'reason'        => 'nullable|string|max:500',
            'send_whatsapp' => 'nullable|boolean',
        ]);

        $result = $service->executeReschedule(
            $session,
            $validated['target_date'],
            $validated['time_slot'],
            $validated['reason'] ?? null,
            Auth::id(),
            (bool) ($request->input('send_whatsapp') ?? false)
        );

        if (!$result['success']) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json($result, 422);
            }
            return back()->with('error', $result['message']);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result);
        }

        return redirect()->route('admin.cancelled_classes.index')->with('success', $result['message']);
    }

    /**
     * Restore cancelled session back to Available.
     */
    public function restore(Request $request, $id)
    {
        $session = DailyClassSession::findOrFail($id);

        $session->update([
            'status'            => 'available',
            'status_updated_at' => Carbon::now(),
            'updated_by'        => Auth::id(),
        ]);

        return back()->with('success', 'Class session restored to Available.');
    }
}

