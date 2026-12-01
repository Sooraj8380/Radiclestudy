<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyClassSession;
use App\Models\Faculty;
use App\Services\ClassRescheduleService;
use App\Services\Msg91WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class WeeklyTuitionController extends Controller
{
    /**
     * Display weekly and daily tuition classes with filtering and bulk actions.
     */
    public function index(Request $request)
    {
        // 1. Determine the reference date & week range (Monday to Sunday)
        $selectedDate = $request->query('date');
        $selectedWeekStart = $request->query('week_start');

        if ($selectedWeekStart) {
            $refDate = Carbon::parse($selectedWeekStart);
        } elseif ($selectedDate && $selectedDate !== 'all') {
            $refDate = Carbon::parse($selectedDate);
        } else {
            $refDate = Carbon::today();
        }

        // Start of week (Monday) and End of week (Sunday)
        $startOfWeek = $refDate->copy()->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $refDate->copy()->endOfWeek(Carbon::SUNDAY);

        // Synchronize all active faculty sessions for the entire 7 days of this week
        $this->syncSessionsForRange($startOfWeek, $endOfWeek);

        // 2. Build 7-day array for the week selector bar
        $weekDays = [];
        $dayIter = $startOfWeek->copy();
        while ($dayIter->lte($endOfWeek)) {
            $dStr = $dayIter->format('Y-m-d');
            $weekDays[] = [
                'date'       => $dStr,
                'day_name'   => $dayIter->format('D'),    // Mon, Tue...
                'full_day'   => $dayIter->format('l'),    // Monday, Tuesday...
                'formatted'  => $dayIter->format('d M'),  // 04 Nov
                'is_today'   => $dayIter->isToday(),
                'is_active'  => ($selectedDate === $dStr),
                'count'      => DailyClassSession::whereDate('session_date', $dStr)->count(),
            ];
            $dayIter->addDay();
        }

        // 3. Base Query for the selected range/date
        $query = DailyClassSession::with([
            'faculty.user',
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

        // Date Scope: If specific date selected (not 'all'), restrict to that date; otherwise whole week
        if (!empty($selectedDate) && $selectedDate !== 'all') {
            $query->whereDate('session_date', $selectedDate);
            $effectiveDate = $selectedDate;
        } else {
            // Default to whole week or selected week
            $query->whereBetween('session_date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')]);
            $effectiveDate = 'all';
        }

        // 4. Time Slot Filter
        $selectedTime = $request->query('time');
        if (!empty($selectedTime)) {
            $query->where(function ($q) use ($selectedTime) {
                $q->where('time_slot', $selectedTime)
                  ->orWhere('start_time', $selectedTime);
            });
        }

        // 5. Faculty Filter
        $selectedFaculty = $request->query('faculty_id');
        if (!empty($selectedFaculty)) {
            $query->where('faculty_id', $selectedFaculty);
        }

        // 6. Class Type Filter (batch, one_to_one, demo_class)
        $selectedType = $request->query('class_type');
        if (!empty($selectedType) && in_array($selectedType, ['batch', 'one_to_one', 'demo_class'])) {
            $query->where('class_type', $selectedType);
        }

        // 7. Status Filter (available, unavailable, cancelled, completed)
        $statusFilter = $request->query('status', 'all');
        $rescheduleFilter = $request->query('reschedule_filter', 'all');

        if (in_array($statusFilter, ['available', 'unavailable', 'cancelled', 'completed', 'pending'])) {
            $query->where('status', $statusFilter);

            // Sub-filter under cancelled classes: pending (needs makeup), rescheduled (upcoming), completed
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

        // 8. Search query (search student, faculty, or subject)
        $search = trim((string) $request->query('search', ''));
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhere('time_slot', 'like', "%{$search}%")
                  ->orWhereHas('faculty.user', function ($fq) use ($search) {
                      $fq->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('tuitionSubject.studentDetail', function ($sq) use ($search) {
                      $sq->where('student_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                  })
                  ->orWhereHas('batch', function ($bq) use ($search) {
                      $bq->where('batch_name', 'like', "%{$search}%");
                  });
            });
        }

        // Fetch filtered sessions ordered by date and start_time
        $sessions = $query->orderBy('session_date', 'asc')
                          ->orderBy('start_time', 'asc')
                          ->get();

        // 9. Status counts for the selected scope (whole week or specific date)
        $countsQuery = DailyClassSession::query();
        if ($effectiveDate !== 'all') {
            $countsQuery->whereDate('session_date', $effectiveDate);
        } else {
            $countsQuery->whereBetween('session_date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')]);
        }
        if (!empty($selectedFaculty)) {
            $countsQuery->where('faculty_id', $selectedFaculty);
        }
        if (!empty($selectedType)) {
            $countsQuery->where('class_type', $selectedType);
        }
        $allScopeSessions = $countsQuery->with('rescheduledTo')->get();

        $cancelledSessions = $allScopeSessions->where('status', 'cancelled');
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
            'total'                 => $allScopeSessions->count(),
            'available'             => $allScopeSessions->where('status', 'available')->count(),
            'unavailable'           => $allScopeSessions->where('status', 'unavailable')->count(),
            'cancelled'             => $cancelledSessions->count(),
            'cancelled_pending'     => $cancelledPendingCount,
            'cancelled_rescheduled' => $cancelledRescheduledCount,
            'cancelled_completed'   => $cancelledCompletedCount,
            'completed'             => $allScopeSessions->where('status', 'completed')->count(),
        ];

        // 10. Distinct time slots for the dropdown filter
        $distinctTimeSlots = DailyClassSession::whereBetween('session_date', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->whereNotNull('time_slot')
            ->where('time_slot', '!=', '')
            ->distinct()
            ->orderBy('start_time', 'asc')
            ->pluck('time_slot');

        // All active faculties for filter
        $faculties = Faculty::with('user')->where('status', 'active')->get();

        return view('admin.weekly_tuitions.index', compact(
            'sessions',
            'startOfWeek',
            'endOfWeek',
            'weekDays',
            'selectedDate',
            'effectiveDate',
            'selectedTime',
            'selectedFaculty',
            'selectedType',
            'statusFilter',
            'rescheduleFilter',
            'search',
            'counts',
            'distinctTimeSlots',
            'faculties'
        ));
    }

    /**
     * Update an individual session status (Available, Unavailable, Cancelled, Completed).
     */
    public function updateStatus(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $session = DailyClassSession::findOrFail($id);

        $validated = $request->validate([
            'status'        => 'required|string|in:pending,available,unavailable,cancelled,completed',
            'reason'        => 'nullable|string|max:500',
            'send_whatsapp' => 'nullable|boolean',
        ]);

        $newStatus  = $validated['status'];
        $reason     = $validated['reason'] ?? null;
        $sendWa     = (bool) ($request->input('send_whatsapp') ?? false);
        $user       = Auth::user();

        $session->update([
            'status'            => $newStatus,
            'reason'            => $reason,
            'status_updated_at' => Carbon::now(),
            'updated_by'        => $user ? $user->id : null,
        ]);

        $notificationSummary = [];

        // Handle automated/requested WhatsApp notification
        if ($sendWa) {
            $recipients = $session->getRecipients();

            if ($newStatus === 'cancelled') {
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendMeetingCancelledNotification($rec['phone'], $rec['name'], $session, $reason, $rec['country'] ?? null);
                    if (!empty($res['success'])) {
                        $notificationSummary[] = "Sent cancellation notice to {$rec['name']}";
                    }
                }
                $session->update(['status_notification_sent_at' => Carbon::now()]);
            } elseif ($newStatus === 'unavailable') {
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendFacultyUnavailableUpdate($rec['phone'], $rec['name'], $session, $reason, $rec['country'] ?? null);
                    if (!empty($res['success'])) {
                        $notificationSummary[] = "Sent unavailable notice to {$rec['name']}";
                    }
                }
                $session->update(['status_notification_sent_at' => Carbon::now()]);
            } elseif ($newStatus === 'available') {
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country'] ?? null);
                    if (!empty($res['success'])) {
                        $notificationSummary[] = "Sent available notice to {$rec['name']}";
                    }
                }
                $session->update(['student_reminder_sent_at' => Carbon::now()]);
            }
        }

        $statusLabels = [
            'available'   => 'Session Confirmed Available',
            'unavailable' => 'Faculty Marked Unavailable',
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
     * Bulk update status for multiple selected sessions (e.g. Bulk Cancel).
     */
    public function bulkStatus(Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'session_ids'   => 'required|array|min:1',
            'session_ids.*' => 'integer|exists:daily_class_sessions,id',
            'status'        => 'required|string|in:pending,available,unavailable,cancelled,completed',
            'reason'        => 'nullable|string|max:500',
            'send_whatsapp' => 'nullable|boolean',
        ]);

        $sessionIds = $validated['session_ids'];
        $newStatus  = $validated['status'];
        $reason     = $validated['reason'] ?? null;
        $sendWa     = (bool) ($request->input('send_whatsapp') ?? false);
        $user       = Auth::user();

        $sessions = DailyClassSession::with(['faculty.user', 'tuitionSubject.studentDetail', 'batch.tuitionSubjects.studentDetail', 'demoClass.enquiry'])
            ->whereIn('id', $sessionIds)
            ->get();

        $updatedCount = 0;
        $waSentCount  = 0;

        foreach ($sessions as $session) {
            $session->update([
                'status'            => $newStatus,
                'reason'            => $reason,
                'status_updated_at' => Carbon::now(),
                'updated_by'        => $user ? $user->id : null,
            ]);
            $updatedCount++;

            if ($sendWa) {
                $recipients = $session->getRecipients();
                foreach ($recipients as $rec) {
                    if ($newStatus === 'cancelled') {
                        $res = $whatsAppService->sendMeetingCancelledNotification($rec['phone'], $rec['name'], $session, $reason, $rec['country'] ?? null);
                        if (!empty($res['success'])) {
                            $waSentCount++;
                        }
                    } elseif ($newStatus === 'unavailable') {
                        $res = $whatsAppService->sendFacultyUnavailableUpdate($rec['phone'], $rec['name'], $session, $reason, $rec['country'] ?? null);
                        if (!empty($res['success'])) {
                            $waSentCount++;
                        }
                    } elseif ($newStatus === 'available') {
                        $res = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country'] ?? null);
                        if (!empty($res['success'])) {
                            $waSentCount++;
                        }
                    }
                }

                if ($newStatus === 'cancelled' || $newStatus === 'unavailable') {
                    $session->update(['status_notification_sent_at' => Carbon::now()]);
                } elseif ($newStatus === 'available') {
                    $session->update(['student_reminder_sent_at' => Carbon::now()]);
                }
            }
        }

        $statusLabels = [
            'cancelled'   => 'cancelled',
            'available'   => 'marked available',
            'unavailable' => 'marked unavailable',
            'completed'   => 'marked completed',
        ];

        $actionWord = $statusLabels[$newStatus] ?? 'updated';
        $msg = "Successfully {$actionWord} {$updatedCount} session(s).";
        if ($sendWa) {
            $msg .= " Dispatched {$waSentCount} WhatsApp message(s) to enrolled students.";
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'updated' => $updatedCount,
                'wa_sent' => $waSentCount,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Manually trigger WhatsApp reminders for an individual session.
     */
    public function sendReminder(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $session = DailyClassSession::with(['faculty.user', 'tuitionSubject.studentDetail', 'batch.tuitionSubjects.studentDetail', 'demoClass.enquiry'])
            ->findOrFail($id);

        $target = $request->input('target', 'both'); // faculty, student, both
        $sentCount = 0;
        $errors = [];

        // 1. Send to Faculty
        if (in_array($target, ['faculty', 'both']) && $session->faculty) {
            $res = $whatsAppService->sendFaculty3HourReminder($session->faculty, $session);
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
                $res = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country'] ?? null);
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
     * Bulk trigger WhatsApp reminders for selected sessions.
     */
    public function bulkSendReminder(Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $validated = $request->validate([
            'session_ids'   => 'required|array|min:1',
            'session_ids.*' => 'integer|exists:daily_class_sessions,id',
            'target'        => 'nullable|string|in:faculty,student,both',
        ]);

        $sessionIds = $validated['session_ids'];
        $target = $validated['target'] ?? 'both';

        $sessions = DailyClassSession::with(['faculty.user', 'tuitionSubject.studentDetail', 'batch.tuitionSubjects.studentDetail', 'demoClass.enquiry'])
            ->whereIn('id', $sessionIds)
            ->get();

        $totalSent = 0;

        foreach ($sessions as $session) {
            if (in_array($target, ['faculty', 'both']) && $session->faculty) {
                $res = $whatsAppService->sendFaculty3HourReminder($session->faculty, $session);
                if (!empty($res['success'])) {
                    $session->update(['faculty_reminder_sent_at' => Carbon::now()]);
                    $totalSent++;
                }
            }

            if (in_array($target, ['student', 'both'])) {
                $recipients = $session->getRecipients();
                foreach ($recipients as $rec) {
                    $res = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country'] ?? null);
                    if (!empty($res['success'])) {
                        $totalSent++;
                    }
                }
                $session->update(['student_reminder_sent_at' => Carbon::now()]);
            }
        }

        $msg = "Dispatched {$totalSent} WhatsApp reminder(s) across selected sessions.";
        return back()->with('success', $msg);
    }

    /**
     * Check mutual availability of Faculty and Student(s) for rescheduling a class session.
     */
    public function checkRescheduleAvailability(Request $request, $id, ClassRescheduleService $service)
    {
        $session = DailyClassSession::findOrFail($id);
        $targetDate = $request->query('date', Carbon::tomorrow()->format('Y-m-d'));

        $data = $service->getAvailableSlotsForDate($session, $targetDate);
        return response()->json($data);
    }

    /**
     * Reschedule a class session to another date and time with the same Google Meet link.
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

        return back()->with('success', $result['message']);
    }

    /**
     * Synchronize and populate DailyClassSession records for all active faculties across a date range.
     */
    protected function syncSessionsForRange(Carbon $start, Carbon $end): void
    {
        $faculties = Faculty::where('status', 'active')->get();
        $curr = $start->copy();

        while ($curr->lte($end)) {
            $dateStr = $curr->format('Y-m-d');
            $dayName = $curr->format('l');

            foreach ($faculties as $faculty) {
                DailyClassSession::syncFacultySessions($faculty, $dateStr, $dayName);
            }

            $curr->addDay();
        }
    }
}

