<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\EnquiryFollowup;
use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Services\Msg91WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminNotificationController extends Controller
{
    /**
     * Follow-up Notifications View:
     * Lists students whose next follow-up date is scheduled for tomorrow (previewed today),
     * along with tabs for Today, Overdue, and All upcoming follow-ups.
     */
    public function followup(Request $request)
    {
        $filter   = $request->input('filter', 'tomorrow'); // Default to 'tomorrow'
        $search   = trim($request->input('search', ''));
        $today    = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        $query = Enquiry::with(['latestFollowup', 'application', 'demoClasses'])
            ->whereIn('status', ['new', 'followup']);

        // Search by student name, enquiry code, phone number, parent name
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('enquiry_code', 'like', "%{$search}%")
                  ->orWhere('whatsapp_number', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%");
            });
        }

        // Apply Tab Filter (Clean, intuitive notification filters: tomorrow, today, missed)
        if ($filter === 'today') {
            $query->whereHas('latestFollowup', function ($q) use ($today) {
                $q->whereDate('next_followup_date', $today);
            });
        } elseif ($filter === 'missed') {
            $query->whereHas('latestFollowup', function ($q) use ($today) {
                $q->whereDate('next_followup_date', '<', $today);
            });
        } else {
            // Default: 'tomorrow' (advance 1-day alert)
            $filter = 'tomorrow';
            $query->whereHas('latestFollowup', function ($q) use ($tomorrow) {
                $q->whereDate('next_followup_date', $tomorrow);
            });
        }

        $enquiries = $query->latest('updated_at')->paginate(15)->withQueryString();

        // Calculate counts for only relevant notification tabs
        $counts = [
            'tomorrow' => Enquiry::whereIn('status', ['new', 'followup'])
                ->whereHas('latestFollowup', fn($q) => $q->whereDate('next_followup_date', $tomorrow))->count(),
            'today' => Enquiry::whereIn('status', ['new', 'followup'])
                ->whereHas('latestFollowup', fn($q) => $q->whereDate('next_followup_date', $today))->count(),
            'missed' => Enquiry::whereIn('status', ['new', 'followup'])
                ->whereHas('latestFollowup', fn($q) => $q->whereDate('next_followup_date', '<', $today))->count(),
        ];

        return view('admin.notifications.followup', compact(
            'enquiries',
            'counts',
            'filter',
            'search',
            'today',
            'tomorrow'
        ));
    }

    /**
     * Quick follow-up update/reschedule from the notification table modal.
     * Matches the behavior of EnquiryController::updateStatus.
     */
    public function quickUpdateFollowup(Request $request, $id, Msg91WhatsAppService $whatsAppService)
    {
        $enquiry = Enquiry::with('application')->findOrFail($id);

        if ($enquiry->status === 'completed') {
            return redirect()->back()->with('error', 'Enquiry status cannot be changed because this enquiry is already completed.');
        }

        $validated = $request->validate([
            'status'             => 'required|string|in:new,followup,completed,cancelled',
            'followup_note'      => 'nullable|string',
            'next_followup_date' => 'nullable|date',
        ]);

        $previousStatus = $enquiry->status;

        $updateData = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'completed' && $previousStatus !== 'completed') {
            $updateData['completed_at'] = now();
        }

        $enquiry->update($updateData);

        if ($validated['status'] === 'followup' && (!empty($validated['next_followup_date']) || !empty($validated['followup_note']))) {
            EnquiryFollowup::create([
                'enquiry_id'         => $enquiry->id,
                'followup_note'      => $validated['followup_note'] ?? null,
                'next_followup_date' => $validated['next_followup_date'] ?? null,
            ]);
        }

        // When status turns to completed, automatically send application link to student via WhatsApp
        if ($validated['status'] === 'completed' && $previousStatus !== 'completed') {
            if (!empty($enquiry->whatsapp_number)) {
                $waResult = $whatsAppService->sendStudentAdmissionLink($enquiry);
                if (!empty($waResult['success'])) {
                    return redirect()->back()->with('success', 'Enquiry status updated to Completed and application link sent to student via WhatsApp successfully!');
                } else {
                    $err = is_array($waResult['error'] ?? null) 
                        ? json_encode($waResult['error']) 
                        : ($waResult['error'] ?? 'WhatsApp API error');
                    return redirect()->back()->with('warning', 'Enquiry status updated to Completed, but WhatsApp link could not be sent: ' . $err);
                }
            }
            return redirect()->back()->with('success', 'Enquiry status updated to Completed!');
        }

        return redirect()->back()->with('success', "Enquiry status updated successfully for {$enquiry->student_name}!");
    }

    /**
     * Payment Notifications View:
     * Lists students who did NOT pay tuition fees after the Final Reminder (12th of the month).
     */
    public function payment(Request $request)
    {
        $now = Carbon::now('Asia/Kolkata');
        $oneDayAgo = $now->copy()->subDay();
        $selectedMonth = $request->input('month', $now->format('F Y'));
        $search = trim($request->input('search', ''));

        // Query invoices with unpaid balance past the 12th Final Reminder
        $query = TuitionInvoice::with(['studentDetail.tuitionSubjects'])
            ->where('balance_amount', '>', 0)
            ->where('status', '!=', 'paid')
            ->where(function ($q) use ($oneDayAgo, $selectedMonth, $now) {
                // Case 1: Final reminder was dispatched and >= 1 day has elapsed
                $q->where(function ($sub) use ($oneDayAgo) {
                    $sub->whereNotNull('final_reminder_sent_at')
                        ->where('final_reminder_sent_at', '<=', $oneDayAgo);
                });

                // Case 2: Fallback when final reminder timestamp was not recorded,
                // and calendar date is on or past the 13th (day after 12th Final Reminder)
                $dayOfMonth = (int) $now->format('j');
                if ($dayOfMonth >= 13) {
                    $q->orWhere(function ($sub) use ($selectedMonth) {
                        $sub->whereNull('final_reminder_sent_at');
                        if ($selectedMonth !== 'all') {
                            $sub->where('billing_month', $selectedMonth);
                        }
                    });
                }
            });

        // Billing Month Filter
        if ($selectedMonth !== 'all') {
            $query->where('billing_month', $selectedMonth);
        }

        // Search Filter (Student Name, Code, Phone, Invoice Number)
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('studentDetail', function ($sq) use ($search) {
                      $sq->where('student_name', 'like', "%{$search}%")
                         ->orWhere('student_code', 'like', "%{$search}%")
                         ->orWhere('phone_number', 'like', "%{$search}%");
                  });
            });
        }

        $invoices = $query->latest('final_reminder_sent_at')->paginate(15)->withQueryString();

        // Summary Statistics
        $totalOverdueAmount = (clone $query)->sum('balance_amount');
        $defaulterCount     = (clone $query)->count();

        // Available Months for dropdown filter
        $availableMonths = TuitionInvoice::select('billing_month')
            ->distinct()
            ->orderBy('created_at', 'desc')
            ->pluck('billing_month');

        if ($availableMonths->isEmpty()) {
            $availableMonths = collect([$now->format('F Y')]);
        }

        return view('admin.notifications.payment', compact(
            'invoices',
            'selectedMonth',
            'availableMonths',
            'totalOverdueAmount',
            'defaulterCount',
            'search',
            'oneDayAgo'
        ));
    }

    /**
     * Resend final WhatsApp payment notice to student after the final reminder deadline.
     */
    public function resendPaymentReminder($id, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $invoice = TuitionInvoice::with('studentDetail')->findOrFail($id);
        $student = $invoice->studentDetail;

        if (!$student) {
            return back()->with('error', 'Student profile not found for this invoice.');
        }

        if (empty($invoice->payment_url)) {
            return back()->with('error', 'Razorpay payment URL is missing. Please generate invoice payment link first.');
        }

        $res = $whatsAppService->sendMonthlyFinalReminder($student, $invoice);

        if ($res['success']) {
            $invoice->update([
                'final_reminder_sent_at' => now(),
                'final_reminder_notes'   => 'Final notice re-dispatched manually on ' . now()->format('d M Y H:i'),
            ]);

            return back()->with('success', "Final payment reminder notice successfully re-sent to {$student->student_name} via MSG91 WhatsApp!");
        }

        return back()->with('error', 'Failed to dispatch WhatsApp reminder: ' . json_encode($res['error'] ?? 'Unknown error'));
    }

    /**
     * Live Notification Counts for the Sidebar and Header Badges.
     */
    public static function getNotificationCounts(): array
    {
        $today    = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();
        $now = Carbon::now('Asia/Kolkata');
        $oneDayAgo = $now->copy()->subDay();
        $currentMonth = $now->format('F Y');
        $dayOfMonth = (int) $now->format('j');

        // Tomorrow's followups (listed today) + overdue
        $followupTomorrow = Enquiry::whereIn('status', ['new', 'followup'])
            ->whereHas('latestFollowup', fn($q) => $q->whereDate('next_followup_date', $tomorrow))
            ->count();

        $followupToday = Enquiry::whereIn('status', ['new', 'followup'])
            ->whereHas('latestFollowup', fn($q) => $q->whereDate('next_followup_date', $today))
            ->count();

        $followupMissed = Enquiry::whereIn('status', ['new', 'followup'])
            ->whereHas('latestFollowup', fn($q) => $q->whereDate('next_followup_date', '<', $today))
            ->count();

        $followupTotal = $followupTomorrow + $followupToday + $followupMissed;

        // Payment: Students with balance unpaid after 12th Final Reminder
        $paymentDefaulters = TuitionInvoice::where('balance_amount', '>', 0)
            ->where('status', '!=', 'paid')
            ->where(function ($q) use ($oneDayAgo, $currentMonth, $dayOfMonth) {
                $q->where(function ($sub) use ($oneDayAgo) {
                    $sub->whereNotNull('final_reminder_sent_at')
                        ->where('final_reminder_sent_at', '<=', $oneDayAgo);
                });

                if ($dayOfMonth >= 13) {
                    $q->orWhere(function ($sub) use ($currentMonth) {
                        $sub->whereNull('final_reminder_sent_at')
                            ->where('billing_month', $currentMonth);
                    });
                }
            })
            ->count();

        return [
            'followup_tomorrow'  => $followupTomorrow,
            'followup_today'     => $followupToday,
            'followup_missed'    => $followupMissed,
            'followup_total'     => $followupTotal,
            'payment_defaulters' => $paymentDefaulters,
            'total'              => $followupTomorrow + $paymentDefaulters,
        ];
    }
}

