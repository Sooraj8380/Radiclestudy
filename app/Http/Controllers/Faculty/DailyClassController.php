<?php

namespace App\Http\Controllers\Faculty;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\DailyClassSession;
use App\Models\EnquiryDemoClass;
use App\Models\Faculty;
use App\Models\TuitionSubject;
use App\Services\ClassRescheduleService;
use App\Services\Msg91WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DailyClassController extends Controller
{
    /**
     * Display today's (or filtered date's) classes and availability update interface.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $faculty = Faculty::with('user')->where('user_id', $user->id)->first();

        if (!$faculty) {
            return redirect()->route('faculty.dashboard')->with('error', 'Faculty profile not found.');
        }

        // Selected date (defaults to today)
        $selectedDate = $request->query('date', Carbon::today()->format('Y-m-d'));
        $carbonDate = Carbon::parse($selectedDate);
        $dayName = $carbonDate->format('l'); // e.g. Thursday

        // Synchronize / populate daily class sessions for the selected date
        $this->syncDailySessions($faculty, $selectedDate, $dayName);

        // Fetch sessions for this faculty on this date
        $query = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', $selectedDate)
            ->with([
                'batch.studentDetails',
                'batch.tuitionSubjects.studentDetail',
                'batch.googleMeetLink',
                'tuitionSubject.studentDetail',
                'tuitionSubject.googleMeetLink',
                'demoClass.enquiry',
                'updater',
                'studentAttendances',
                'rescheduledTo',
                'rescheduledFrom',
            ]);

        // Status filter & Reschedule lifecycle filter
        $statusFilter = $request->query('status', 'all');
        $rescheduleFilter = $request->query('reschedule_filter', 'all');

        if (in_array($statusFilter, ['available', 'unavailable', 'cancelled', 'completed', 'pending'])) {
            $query->where('status', $statusFilter);

            if ($statusFilter === 'cancelled' && in_array($rescheduleFilter, ['pending', 'rescheduled', 'completed'])) {
                if ($rescheduleFilter === 'pending') {
                    $query->whereNull('rescheduled_to_session_id');
                } elseif ($rescheduleFilter === 'rescheduled') {
                    $query->whereNotNull('rescheduled_to_session_id')
                          ->whereHas('rescheduledTo', function ($rq) {
                              $rq->whereIn('status', ['available', 'pending'])->where('attendance_taken', false);
                          });
                } elseif ($rescheduleFilter === 'completed') {
                    $query->whereNotNull('rescheduled_to_session_id')
                          ->whereHas('rescheduledTo', function ($rq) {
                              $rq->where(function ($sub) {
                                  $sub->where('status', 'completed')->orWhere('attendance_taken', true);
                              });
                          });
                }
            }
        }

        $sessions = $query->orderBy('start_time', 'asc')->get();

        // Status counts for cards / tabs
        $allDateSessions = DailyClassSession::where('faculty_id', $faculty->id)
            ->whereDate('session_date', $selectedDate)
            ->with('rescheduledTo')
            ->get();

        $cancelledSessions = $allDateSessions->where('status', 'cancelled');
        $cancelledPendingCount = $cancelledSessions->whereNull('rescheduled_to_session_id')->count();
        $cancelledRescheduledCount = 0;
        $cancelledCompletedCount = 0;

        foreach ($cancelledSessions->whereNotNull('rescheduled_to_session_id') as $cs) {
            $target = $cs->rescheduledTo;
            if ($target && ($target->status === 'completed' || $target->attendance_taken)) {
                $cancelledCompletedCount++;
            } else {
                $cancelledRescheduledCount++;
            }
        }

        $counts = [
            'total'                 => $allDateSessions->count(),
            'available'             => $allDateSessions->where('status', 'available')->count(),
            'pending'               => $allDateSessions->where('status', 'pending')->count(),
            'unavailable'           => $allDateSessions->where('status', 'unavailable')->count(),
            'cancelled'             => $cancelledSessions->count(),
            'cancelled_pending'     => $cancelledPendingCount,
            'cancelled_rescheduled' => $cancelledRescheduledCount,
            'cancelled_completed'   => $cancelledCompletedCount,
        ];

        $isToday = $carbonDate->isToday();

        return view('faculty.daily_classes.index', compact(
            'faculty',
            'sessions',
            'selectedDate',
            'carbonDate',
            'dayName',
            'counts',
            'statusFilter',
            'rescheduleFilter',
            'isToday'
        ));
    }

    /**
     * Update class session availability status (Available, Unavailable, Cancelled, Completed).
     */
    public function updateStatus(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $session = DailyClassSession::where('faculty_id', $faculty->id)->findOrFail($id);

        $validated = $request->validate([
            'status'        => 'required|string|in:pending,available,unavailable,cancelled,completed',
            'reason'        => 'nullable|string|max:500',
            'send_whatsapp' => 'nullable|boolean',
        ]);

        $prevStatus = $session->status;
        $newStatus  = $validated['status'];
        $reason     = $validated['reason'] ?? null;
        $sendWa     = (bool) ($request->input('send_whatsapp') ?? false);

        $session->update([
            'status'            => $newStatus,
            'reason'            => $reason,
            'status_updated_at' => Carbon::now(),
            'updated_by'        => $user->id,
        ]);

        $notificationSummary = [];

        // Handle automated/requested WhatsApp notification if checked
        if ($sendWa) {
            $recipients = $session->getRecipients();

            if ($newStatus === 'unavailable') {
                // Send 'faculty_unavailable_session_update' to all enrolled students
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendFacultyUnavailableUpdate($rec['phone'], $rec['name'], $session, $reason, $rec['country']);
                    if (!empty($res['success'])) {
                        $notificationSummary[] = "Sent unavailable notice to {$rec['name']}";
                    }
                }
                $session->update(['status_notification_sent_at' => Carbon::now()]);
            } elseif ($newStatus === 'cancelled') {
                // Send 'meeting_cancelled_automatic_notification' to all enrolled students
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendMeetingCancelledNotification($rec['phone'], $rec['name'], $session, $reason, $rec['country']);
                    if (!empty($res['success'])) {
                        $notificationSummary[] = "Sent cancellation notice to {$rec['name']}";
                    }
                }
                $session->update(['status_notification_sent_at' => Carbon::now()]);
            } elseif ($newStatus === 'available') {
                // When marking available, optionally send student reminder confirmation
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country']);
                    if (!empty($res['success'])) {
                        $notificationSummary[] = "Sent confirmation reminder to {$rec['name']}";
                    }
                }
                $session->update(['student_reminder_sent_at' => Carbon::now()]);
            }
        }

        $statusLabels = [
            'available'   => 'Staff Confirmed Available',
            'unavailable' => 'Staff Marked Unavailable',
            'cancelled'   => 'Class Session Cancelled',
            'pending'     => 'Reset to Pending Confirmation',
            'completed'   => 'Marked as Completed',
        ];

        $msg = $statusLabels[$newStatus] ?? 'Status updated successfully.';
        if (!empty($notificationSummary)) {
            $msg .= ' WhatsApp notifications: ' . implode(', ', $notificationSummary) . '.';
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status'  => $newStatus,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Manually trigger WhatsApp reminders (e.g. 3-hour check or student reminder).
     */
    public function sendReminder(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $session = DailyClassSession::where('faculty_id', $faculty->id)->findOrFail($id);

        $target = $request->input('target', 'both'); // faculty, student, both
        $sentCount = 0;
        $errors = [];

        // 1. Send to Faculty
        if (in_array($target, ['faculty', 'both'])) {
            $res = $whatsAppService->sendFaculty3HourReminder($faculty, $session);
            if (!empty($res['success'])) {
                $session->update(['faculty_reminder_sent_at' => Carbon::now()]);
                $sentCount++;
            } else {
                $errors[] = 'Faculty reminder: ' . ($res['error'] ?? 'Failed');
            }
        }

        // 2. Send to Student(s)
        if (in_array($target, ['student', 'both'])) {
            $recipients = $session->getRecipients();
            foreach ($recipients as $rec) {
                $res = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country']);
                if (!empty($res['success'])) {
                    $sentCount++;
                } else {
                    $errors[] = "Student ({$rec['name']}): " . ($res['error'] ?? 'Failed');
                }
            }
            if ($sentCount > 0) {
                $session->update(['student_reminder_sent_at' => Carbon::now()]);
            }
        }

        if ($sentCount > 0) {
            $msg = "WhatsApp reminder(s) sent successfully ({$sentCount} message(s)).";
            if (!empty($errors)) {
                $msg .= ' Some notices could not be delivered: ' . implode('; ', $errors);
            }
            return back()->with('success', $msg);
        }

        return back()->with('error', 'Could not send WhatsApp reminder: ' . implode('; ', $errors));
    }

    /**
     * Check mutual availability of Faculty and Student(s) for rescheduling a class session.
     */
    public function checkRescheduleAvailability(Request $request, $id, ClassRescheduleService $service)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $session = DailyClassSession::where('faculty_id', $faculty->id)->findOrFail($id);
        $targetDate = $request->query('date', Carbon::tomorrow()->format('Y-m-d'));

        $data = $service->getAvailableSlotsForDate($session, $targetDate);
        return response()->json($data);
    }

    /**
     * Reschedule a class session to another date and time with the same Google Meet link.
     */
    public function reschedule(Request $request, $id, ClassRescheduleService $service)
    {
        $user = Auth::user();
        $faculty = Faculty::where('user_id', $user->id)->firstOrFail();

        $session = DailyClassSession::where('faculty_id', $faculty->id)->findOrFail($id);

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
            $user->id,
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

        return back()->with('success', $result['message']);
    }

    /**
     * Synchronize and populate DailyClassSession records for a given date.
     */
    public function syncDailySessions(Faculty $faculty, string $date, string $dayName): void
    {
        DailyClassSession::syncFacultySessions($faculty, $date, $dayName);
    }
}
