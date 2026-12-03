<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Models\TuitionInvoiceItem;
use App\Models\TuitionPayment;
use App\Models\TuitionSubject;
use App\Services\Msg91WhatsAppService;
use App\Services\RazorpayService;
use App\Services\TuitionBillingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TuitionPaymentController extends Controller
{
    /**
     * Display all students payment overview list with monthly fee structure and payment statuses.
     */
    public function index(Request $request)
    {
        $selectedMonth = $request->input('payment_month', date('F Y'));
        $search = trim($request->input('search', ''));
        $statusFilter = $request->input('payment_status', '');

        // Fetch students with tuition subjects and payments
        $studentsQuery = StudentDetail::with([
            'tuitionSubjects' => function ($q) {
                $q->with(['batches.batchSchedules', 'tuitionSchedules', 'faculty.user']);
            },
            'tuitionPayments' => function ($q) use ($selectedMonth) {
                $q->where('payment_month', $selectedMonth);
            },
        ]);

        if (!empty($search)) {
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('enrollment_number', 'like', "%{$search}%")
                  ->orWhere('phone_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('curriculum', 'like', "%{$search}%")
                  ->orWhere('grade', 'like', "%{$search}%");
            });
        }

        $allStudents = $studentsQuery->get();
        $billingService = app(TuitionBillingService::class);

        // Compute metrics and fee status per student for the selected month using TuitionBillingService
        $computedStudents = $allStudents->map(function ($student) use ($selectedMonth, $billingService) {
            $activeTuitions = $student->tuitionSubjects->filter(fn($ts) => $ts->status === 'active');
            $completedTuitions = $student->tuitionSubjects->filter(fn($ts) => $ts->status === 'completed');

            $individualCount = 0;
            $batchCount = 0;
            foreach ($activeTuitions as $subj) {
                if ($subj->is_individual) {
                    $individualCount++;
                } else {
                    $batchCount++;
                }
            }

            $billingData = $billingService->calculateStudentBilling($student, $selectedMonth);

            $student->active_courses_count    = $activeTuitions->count();
            $student->completed_courses_count = $completedTuitions->count();
            $student->individual_count        = $individualCount;
            $student->batch_count             = $batchCount;
            $student->expected_monthly_fee    = $billingData['total_payable'];
            $student->paid_this_month         = $billingData['total_paid'];
            $student->balance_this_month      = $billingData['remaining_due'];
            $student->month_status            = $billingData['payment_status'];

            return $student;
        });

        // Apply Status Filter if chosen
        if (!empty($statusFilter)) {
            $computedStudents = $computedStudents->filter(function ($s) use ($statusFilter) {
                return $s->month_status === $statusFilter;
            });
        }

        // Summary Stats
        $stats = [
            'total_students'    => $allStudents->count(),
            'active_students'   => $allStudents->filter(fn($s) => $s->active_courses_count > 0)->count(),
            'total_expected'    => $computedStudents->sum('expected_monthly_fee'),
            'total_collected'   => $computedStudents->sum('paid_this_month'),
            'paid_students'     => $computedStudents->where('month_status', 'paid')->count(),
            'unpaid_students'   => $computedStudents->whereIn('month_status', ['unpaid', 'pending', 'partial'])->count(),
        ];

        // Pagination for in-memory collection
        $page = (int) $request->input('page', 1);
        $perPage = 15;
        $paginatedStudents = new \Illuminate\Pagination\LengthAwarePaginator(
            $computedStudents->forPage($page, $perPage),
            $computedStudents->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        // Generate months list (last 8 months + next 4 months)
        $monthOptions = [];
        for ($i = -8; $i <= 4; $i++) {
            $m = Carbon::now()->addMonths($i)->format('F Y');
            $monthOptions[$m] = $m;
        }

        return view('admin.tuition_payments.index', [
            'students'      => $paginatedStudents,
            'stats'         => $stats,
            'selectedMonth' => $selectedMonth,
            'monthOptions'  => $monthOptions,
            'search'        => $search,
            'statusFilter'  => $statusFilter,
        ]);
    }

    /**
     * Dedicated student payment & course details view.
     * Shows all 1-on-1 and Batch courses, schedules, payment structures, tabs (Active/Completed/All),
     * course payment history, and multi-course combined/separate payment actions.
     */
    public function studentView($id, Request $request)
    {
        $student = StudentDetail::with([
            'tuitionSubjects' => function ($q) {
                $q->with([
                    'faculty.user',
                    'batches.faculty.user',
                    'batches.batchSchedules',
                    'tuitionSchedules',
                    'tuitionPayments' => function ($pq) {
                        $pq->latest('paid_date');
                    },
                ]);
            },
            'tuitionPayments' => function ($q) {
                $q->with(['tuitionSubject', 'batch'])->latest('paid_date');
            },
        ])->findOrFail($id);

        $selectedMonth = $request->input('month', date('F Y'));

        $billingService = app(TuitionBillingService::class);
        $billingData = $billingService->calculateStudentBilling($student, $selectedMonth);

        // Existing invoice for this student and month
        $invoice = TuitionInvoice::with('items')
            ->where('student_detail_id', $student->id)
            ->where('billing_month', $selectedMonth)
            ->first();

        // Check if invoice is paid or total monthly tuition has been cleared
        $isFullMonthPaid = $this->isMonthFullyPaid($invoice, $billingData);

        // Prepare courses with prorated fee calculations strictly from joined date onwards
        $allCourses = $student->tuitionSubjects->map(function ($subj) use ($selectedMonth, $billingData, $invoice, $isFullMonthPaid) {
            $isIndiv = $subj->is_individual;
            $batch = $subj->assigned_batch;

            // Find subject's prorated calculation from billingData
            $calc = collect($billingData['courses'])->firstWhere('subject_id', $subj->id);

            $billedHours   = $calc['billed_hours'] ?? 0.00;
            $billedClasses = $calc['billed_classes'] ?? 0;
            $monthlyFee    = $calc['amount'] ?? 0.00;
            $hourlyRate    = $calc['hourly_rate'] ?? floatval($subj->hourly_fee ?? 0);

            // Payments recorded for this subject specifically in the selected month
            $monthPayments = $subj->tuitionPayments->filter(fn($p) => $p->payment_month === $selectedMonth);
            $paidForMonth = (float) $monthPayments->where('payment_status', 'paid')->sum('amount');
            $pendingForMonth = (float) $monthPayments->where('payment_status', 'pending')->sum('amount');
            $isRateLocked = $isFullMonthPaid || $paidForMonth > 0;

            // If the consolidated invoice or whole monthly tuition is paid, mark course as paid
            if ($isFullMonthPaid) {
                $invoiceItem = ($invoice && $invoice->relationLoaded('items'))
                    ? $invoice->items->firstWhere('tuition_subject_id', $subj->id)
                    : null;
                $itemAmount = $invoiceItem ? (float) $invoiceItem->subtotal : $monthlyFee;
                $paidForMonth = max($paidForMonth, $itemAmount);
                $statusForMonth = 'paid';
            } else {
                $statusForMonth = 'unpaid';
                if ($monthlyFee <= 0) {
                    $statusForMonth = 'paid';
                } elseif ($paidForMonth >= $monthlyFee) {
                    $statusForMonth = 'paid';
                } elseif ($paidForMonth > 0 && $paidForMonth < $monthlyFee) {
                    $statusForMonth = 'partial';
                } elseif ($pendingForMonth > 0) {
                    $statusForMonth = 'pending';
                } else {
                    $statusForMonth = 'unpaid';
                }
            }

            // All historical payments for this subject
            $allHistory = $subj->tuitionPayments;

            $subj->calculated_weekly_hours  = $calc ? count($calc['class_sessions'] ?? []) : 0;
            $subj->calculated_monthly_hours = $billedHours;
            $subj->calculated_monthly_fee   = $monthlyFee;
            $subj->billed_classes_count     = $billedClasses;
            $subj->joined_date_formatted    = $subj->joined_date ? $subj->joined_date->format('d M Y') : 'N/A';
            $subj->effective_start          = $calc['effective_start'] ?? null;
            $subj->effective_end            = $calc['effective_end'] ?? null;
            $subj->class_sessions           = $calc['class_sessions'] ?? [];
            $subj->paid_for_month           = $paidForMonth;
            $subj->balance_for_month        = max(0, $monthlyFee - $paidForMonth);
            $subj->status_for_month         = $statusForMonth;
            $subj->is_rate_locked           = $isRateLocked;
            $subj->history_payments         = $allHistory;
            $subj->assigned_batch_model     = $batch;

            return $subj;
        });

        // Group by tab: Active/Ongoing, Completed, All
        $activeCourses    = $allCourses->where('status', 'active')->values();
        $completedCourses = $allCourses->where('status', 'completed')->values();
        $droppedCourses   = $allCourses->where('status', 'dropped')->values();

        // Financial totals for this student
        $totalLifetimePaid = $student->tuitionPayments->where('payment_status', 'paid')->sum('amount');
        $expectedThisMonth = $billingData['total_payable'];
        $paidThisMonth     = $billingData['total_paid'];
        $balanceThisMonth  = $billingData['remaining_due'];

        // Month switcher options
        $monthOptions = [];
        for ($i = -8; $i <= 4; $i++) {
            $m = Carbon::now()->addMonths($i)->format('F Y');
            $monthOptions[$m] = $m;
        }

        return view('admin.tuition_payments.student_view', compact(
            'student',
            'selectedMonth',
            'allCourses',
            'activeCourses',
            'completedCourses',
            'droppedCourses',
            'totalLifetimePaid',
            'expectedThisMonth',
            'paidThisMonth',
            'balanceThisMonth',
            'monthOptions',
            'billingData',
            'invoice'
        ));
    }

    /**
     * Master payment transaction ledger across all students.
     */
    public function transactions(Request $request)
    {
        $query = TuitionPayment::with(['studentDetail', 'application', 'tuitionSubject', 'batch'])->latest('created_at');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('transaction_id', 'like', "%{$search}%")
                  ->orWhere('payment_month', 'like', "%{$search}%")
                  ->orWhere('payment_method', 'like', "%{$search}%")
                  ->orWhere('notes', 'like', "%{$search}%")
                  ->orWhereHas('studentDetail', function ($sq) use ($search) {
                      $sq->where('enrollment_number', 'like', "%{$search}%")
                        ->orWhere('student_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        if ($request->filled('payment_month')) {
            $query->where('payment_month', 'like', "%{$request->input('payment_month')}%");
        }

        if ($request->filled('student_detail_id')) {
            $query->where('student_detail_id', $request->input('student_detail_id'));
        }

        $payments = $query->paginate(20)->withQueryString();
        $allStudents = StudentDetail::orderBy('student_name')->get();

        $stats = [
            'total_amount'   => TuitionPayment::where('payment_status', 'paid')->sum('amount'),
            'paid_count'     => TuitionPayment::where('payment_status', 'paid')->count(),
            'pending_count'  => TuitionPayment::where('payment_status', 'pending')->count(),
            'overdue_count'  => TuitionPayment::where('payment_status', 'overdue')->count(),
        ];

        return view('admin.tuition_payments.transactions', compact('payments', 'allStudents', 'stats'));
    }

    /**
     * Store a payment recorded for a specific tuition subject or general student account.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_detail_id'  => 'required|exists:student_details,id',
            'tuition_subject_id' => 'nullable|exists:tuition_subjects,id',
            'batch_id'           => 'nullable|exists:batches,id',
            'payment_month'      => 'required|string|max:50',
            'amount'             => 'required|numeric|min:0',
            'paid_date'          => 'nullable|date',
            'payment_method'     => 'required|string|max:50',
            'transaction_id'     => 'nullable|string|max:100',
            'payment_status'     => 'required|string|in:paid,pending,overdue',
            'notes'              => 'nullable|string',
        ]);

        $student = StudentDetail::findOrFail($validated['student_detail_id']);

        // Auto-link batch if not provided but tuitionSubject is enrolled in a batch
        $tuitionSubjectId = $validated['tuition_subject_id'] ?? null;
        $batchId = $validated['batch_id'] ?? null;
        $paymentType = 'individual';

        if ($tuitionSubjectId) {
            $ts = TuitionSubject::with('batches')->find($tuitionSubjectId);
            if ($ts && $ts->assigned_batch) {
                $batchId = $ts->assigned_batch->id;
                $paymentType = 'batch';
            }
        } elseif ($batchId) {
            $paymentType = 'batch';
        }

        $transactionId = !empty($validated['transaction_id']) 
            ? trim($validated['transaction_id']) 
            : ('TXN-' . strtoupper(Str::random(10)));

        TuitionPayment::create([
            'student_detail_id'  => $student->id,
            'tuition_subject_id' => $tuitionSubjectId,
            'batch_id'           => $batchId,
            'payment_type'       => $paymentType,
            'payment_month'      => $validated['payment_month'],
            'amount'             => $validated['amount'],
            'paid_date'          => $validated['paid_date'] ?? now(),
            'payment_method'     => $validated['payment_method'],
            'transaction_id'     => $transactionId,
            'payment_status'     => $validated['payment_status'],
            'notes'              => $validated['notes'] ?? null,
        ]);

        return redirect()->back()->with('success', "Payment of ₹{$validated['amount']} recorded successfully for {$student->student_name} ({$validated['payment_month']})!");
    }

    /**
     * Pay combined fees for multiple selected 1-on-1 and Batch courses together.
     */
    public function payCombined(Request $request)
    {
        $validated = $request->validate([
            'student_detail_id' => 'required|exists:student_details,id',
            'payment_month'     => 'required|string|max:50',
            'paid_date'         => 'nullable|date',
            'payment_method'    => 'required|string|max:50',
            'transaction_id'    => 'nullable|string|max:100',
            'payment_status'    => 'required|string|in:paid,pending,overdue',
            'notes'             => 'nullable|string',
            'items'             => 'required|array|min:1',
            'items.*.tuition_subject_id' => 'required|exists:tuition_subjects,id',
            'items.*.amount'             => 'required|numeric|min:0.01',
            'items.*.batch_id'           => 'nullable',
        ], [
            'items.required' => 'Please select at least one course to pay fees together.',
            'items.min'      => 'Please select at least one course to pay fees together.',
        ]);

        $student = StudentDetail::findOrFail($validated['student_detail_id']);
        $transactionId = !empty($validated['transaction_id'])
            ? trim($validated['transaction_id'])
            : ('TXN-COMB-' . strtoupper(Str::random(8)));

        $paidDate = $validated['paid_date'] ?? now();
        $month = $validated['payment_month'];
        $method = $validated['payment_method'];
        $status = $validated['payment_status'];
        $notes = $validated['notes'] ?? null;

        $totalPaid = 0.00;
        $itemsCount = count($validated['items']);

        DB::transaction(function () use ($validated, $student, $transactionId, $paidDate, $month, $method, $status, $notes, &$totalPaid) {
            foreach ($validated['items'] as $item) {
                $tsId = $item['tuition_subject_id'];
                $amt = floatval($item['amount']);
                $batchId = !empty($item['batch_id']) && is_numeric($item['batch_id']) ? $item['batch_id'] : null;

                $ts = TuitionSubject::with('batches')->find($tsId);
                if ($ts && !$batchId && $ts->assigned_batch) {
                    $batchId = $ts->assigned_batch->id;
                }

                $paymentType = $batchId ? 'batch' : 'individual';

                TuitionPayment::create([
                    'student_detail_id'  => $student->id,
                    'tuition_subject_id' => $tsId,
                    'batch_id'           => $batchId,
                    'payment_type'       => $paymentType,
                    'payment_month'      => $month,
                    'amount'             => $amt,
                    'paid_date'          => $paidDate,
                    'payment_method'     => $method,
                    'transaction_id'     => $transactionId,
                    'payment_status'     => $status,
                    'notes'              => $notes ? "{$notes} (Combined payment for {$ts->subjects})" : "Combined payment for {$ts->subjects}",
                ]);

                $totalPaid += $amt;
            }
        });

        return redirect()->back()->with('success', "Combined fee of ₹" . number_format($totalPaid, 2) . " successfully paid for {$itemsCount} courses together (Ref: {$transactionId})!");
    }

    /**
     * Return JSON history of payments for a single tuition subject.
     */
    public function courseHistory($tuitionSubjectId)
    {
        $subject = TuitionSubject::with(['studentDetail', 'batches', 'faculty.user'])->findOrFail($tuitionSubjectId);
        $payments = TuitionPayment::where('tuition_subject_id', $tuitionSubjectId)
            ->latest('paid_date')
            ->get();

        return response()->json([
            'success'  => true,
            'subject'  => [
                'id'           => $subject->id,
                'name'         => $subject->subjects,
                'is_individual'=> $subject->is_individual,
                'batch_name'   => $subject->assigned_batch?->batch_name,
                'batch_code'   => $subject->assigned_batch?->batch_code,
                'hourly_fee'   => $subject->hourly_fee,
                'faculty_name' => $subject->faculty?->user?->name ?? 'Unassigned',
                'student_name' => $subject->studentDetail?->student_name,
            ],
            'payments' => $payments,
            'total_paid' => $payments->where('payment_status', 'paid')->sum('amount'),
        ]);
    }

    /**
     * Update an existing payment transaction record.
     */
    public function update(Request $request, $id)
    {
        $payment = TuitionPayment::findOrFail($id);

        $validated = $request->validate([
            'payment_month'  => 'required|string|max:50',
            'amount'         => 'required|numeric|min:0',
            'paid_date'      => 'nullable|date',
            'payment_method' => 'required|string|max:50',
            'transaction_id' => 'nullable|string|max:100',
            'payment_status' => 'required|string|in:paid,pending,overdue',
            'notes'          => 'nullable|string',
        ]);

        $payment->update($validated);

        return redirect()->back()->with('success', 'Payment record updated successfully!');
    }

    /**
     * Delete a payment record.
     */
    public function destroy($id)
    {
        $payment = TuitionPayment::findOrFail($id);
        $payment->delete();

        return redirect()->back()->with('success', 'Payment record deleted successfully.');
    }

    /**
     * Generate single consolidated monthly invoice with Razorpay payment link.
     */
    public function generateInvoice($id, Request $request, TuitionBillingService $billingService, RazorpayService $razorpayService)
    {
        $student = StudentDetail::findOrFail($id);
        $month = $request->input('month', date('F Y'));
        $invoiceType = $request->input('invoice_type', 'monthly_advance');

        $result = $billingService->generateOrUpdateInvoice($student, $month, [
            'invoice_type'         => $invoiceType,
            'create_razorpay_link' => true,
            'razorpay_service'     => $razorpayService,
        ]);

        if (!empty($result['skipped']) && !$result['invoice']) {
            return back()->with('error', 'Total payable fee is ₹0.00. Please verify tuition hourly rates and schedules.');
        }

        $invoice = $result['invoice'];
        if ($result['success'] && !empty($invoice?->payment_url)) {
            return back()->with('success', "Invoice #{$invoice->invoice_number} generated successfully! Razorpay Payment Link: {$invoice->payment_url}");
        }

        return back()->with('success', "Invoice #{$invoice->invoice_number} created, but Razorpay link could not be generated: " . ($result['error'] ?? 'Check API keys'));
    }

    /**
     * Send monthly consolidated invoice and Razorpay payment link via WhatsApp.
     */
    public function sendWhatsAppInvoice($id, Request $request, TuitionBillingService $billingService, RazorpayService $razorpayService)
    {
        $student = StudentDetail::findOrFail($id);
        $month = $request->input('month', date('F Y'));

        $result = $billingService->generateOrUpdateInvoice($student, $month, [
            'create_razorpay_link' => true,
            'razorpay_service'     => $razorpayService,
        ]);

        $billingData = $result['billing_data'];
        $invoice     = $result['invoice'];

        if (!$invoice) {
            return back()->with('error', 'No billable invoice items found for ' . $month . '.');
        }

        // Compose itemized WhatsApp invoice message
        $lines = [];
        $lines[] = "🎓 *RADICLE STUDY - TUITION FEE INVOICE*";
        $lines[] = "Dear Parent / Student,";
        $lines[] = "Tuition fee invoice for *{$student->student_name}* (#{$student->enrollment_number}) for *{$month}* has been generated.";
        $lines[] = "";
        $lines[] = "*{$month} Regular Class Fees:*";
        foreach ($billingData['courses'] as $c) {
            $typeLabel = $c['is_individual'] ? '1-on-1' : 'Batch';
            $lines[] = "• *{$c['subject_name']}* ({$typeLabel})";
            $lines[] = "  Joined: {$c['joined_formatted']} | {$c['billed_classes']} class(es) • {$c['billed_hours']} hrs @ ₹" . number_format($c['hourly_rate'], 2) . "/hr";
            $lines[] = "  Subtotal: *₹" . number_format($c['amount'], 2) . "*";
        }
        if (!empty($billingData['previous_extra_hours'])) {
            $lines[] = "";
            $lines[] = "*Previous Month Extra Hours (Separate):*";
            foreach ($billingData['previous_extra_hours'] as $ex) {
                $lines[] = "• *{$ex['reference_month']} Extra Hours - {$ex['subject_name']}*";
                $lines[] = "  {$ex['billed_classes']} session(s) • {$ex['billed_hours']} hrs @ ₹" . number_format($ex['hourly_rate'], 2) . "/hr";
                $lines[] = "  Subtotal: *₹" . number_format($ex['amount'], 2) . "*";
            }
        }
        $lines[] = "--------------------------------------";
        $lines[] = "Total Classes: *{$billingData['total_classes']} sessions ({$billingData['total_hours']} hrs)*";
        $lines[] = "Total Payable: *₹" . number_format($billingData['total_payable'], 2) . "*";
        if ($billingData['total_paid'] > 0) {
            $lines[] = "Paid So Far: *₹" . number_format($billingData['total_paid'], 2) . "*";
        }
        $lines[] = "Remaining Due: *₹" . number_format($billingData['remaining_due'], 2) . "*";
        $lines[] = "Due Date: *{$billingData['due_date_formatted']}*";
        $lines[] = "";

        $invoicePageUrl = $invoice->public_url;

        $lines[] = "📄 *View Itemized Invoice & Pay Online:*";
        $lines[] = $invoicePageUrl;
        $lines[] = "";

        $lines[] = "Thank you for being part of Radicle Study!";
        $lines[] = "- Radicle Study Administration";

        $waText = implode("\n", $lines);

        // Clean WhatsApp destination phone number
        $phone = preg_replace('/[^0-9]/', '', $student->phone_number);
        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }

        $waUrl = "https://wa.me/{$phone}?text=" . rawurlencode($waText);

        return redirect()->away($waUrl);
    }

    /**
     * Manually mark an invoice as paid (e.g. Offline Cash or Direct Bank Transfer).
     */
    public function markInvoicePaid($invoiceId, Request $request)
    {
        $invoice = TuitionInvoice::with('studentDetail')->findOrFail($invoiceId);
        $invoice->update([
            'status'         => 'paid',
            'paid_amount'    => $invoice->total_amount,
            'balance_amount' => 0.00,
            'paid_at'        => now(),
            'notes'          => $request->input('notes', 'Marked as paid by Admin'),
        ]);

        // Record entry in tuition payments ledger
        TuitionPayment::create([
            'student_detail_id' => $invoice->student_detail_id,
            'payment_month'     => $invoice->billing_month,
            'amount'            => $invoice->total_amount,
            'paid_date'         => now(),
            'payment_method'    => $request->input('payment_method', 'Cash/Bank Transfer'),
            'transaction_id'    => 'OFFLINE-' . strtoupper(Str::random(8)),
            'payment_status'    => 'paid',
            'notes'             => "Invoice #{$invoice->invoice_number} marked paid manually",
        ]);

        return back()->with('success', "Invoice #{$invoice->invoice_number} successfully marked as PAID!");
    }

    /**
     * Razorpay checkout redirect callback after payment link completion.
     */
    public function razorpayCallback(Request $request, RazorpayService $razorpayService, Msg91WhatsAppService $whatsAppService)
    {
        $linkId = (string) $request->input('razorpay_payment_link_id', '');
        $paymentId = (string) $request->input('razorpay_payment_id', '');
        $linkStatus = (string) $request->input('razorpay_payment_link_status', '');
        $refId = (string) $request->input('razorpay_payment_link_reference_id', '');
        $signature = (string) $request->input('razorpay_signature', '');

        Log::info('Razorpay Callback Received', [
            'link_id'    => $linkId,
            'payment_id' => $paymentId,
            'status'     => $linkStatus,
            'ref_id'     => $refId,
        ]);

        if (
            !$razorpayService->verifyPaymentLinkSignature($linkId, $refId, $linkStatus, $paymentId, $signature)
            || $linkStatus !== 'paid'
        ) {
            Log::warning('Razorpay Callback rejected: invalid signature or unpaid status.', [
                'link_id'    => $linkId,
                'payment_id' => $paymentId,
                'status'     => $linkStatus,
                'ref_id'     => $refId,
            ]);
            abort(403, 'Invalid or unverified payment signature.');
        }

        $invoice = TuitionInvoice::with(['studentDetail', 'items'])
            ->where('razorpay_link_id', $linkId)
            ->first();

        if (!$invoice && $refId !== '') {
            $invoice = TuitionInvoice::with(['studentDetail', 'items'])
                ->where('invoice_number', $refId)
                ->first();
        }

        if (!$invoice) {
            abort(404, 'Invoice not found.');
        }

        // Verify directly against Razorpay API that payment is captured and matches invoice amount
        $paymentData = $razorpayService->fetchPayment($paymentId);
        $expectedPaise = (int) round(($invoice->balance_amount > 0 ? $invoice->balance_amount : $invoice->total_amount) * 100);
        $paidStatus = $paymentData['status'] ?? '';
        $paidAmountPaise = (int) ($paymentData['amount'] ?? 0);

        if ($paidStatus !== 'captured' || $paidAmountPaise < $expectedPaise) {
            Log::warning('Razorpay Callback rejected: payment not captured or amount mismatch.', [
                'invoice_id'     => $invoice->id,
                'payment_id'     => $paymentId,
                'paid_status'    => $paidStatus,
                'paid_paise'     => $paidAmountPaise,
                'expected_paise' => $expectedPaise,
            ]);
            abort(403, 'Payment could not be verified with Razorpay.');
        }

        $method = !empty($paymentData['method']) ? ucfirst($paymentData['method']) : 'Online';

        if ($invoice->status !== 'paid') {
            $invoice->update([
                'status'              => 'paid',
                'paid_amount'         => $invoice->total_amount,
                'balance_amount'      => 0.00,
                'razorpay_payment_id' => $paymentId,
                'paid_at'             => now(),
                'notes'               => "Paid via Razorpay {$method} (Payment ID: {$paymentId})",
            ]);

            // Create ledger entry if not already exists
            $paymentRecord = TuitionPayment::where('transaction_id', $paymentId)->first();
            if (!$paymentRecord) {
                $paymentRecord = TuitionPayment::create([
                    'student_detail_id' => $invoice->student_detail_id,
                    'payment_month'     => $invoice->billing_month,
                    'amount'            => $invoice->total_amount,
                    'paid_date'         => now(),
                    'payment_method'    => "Razorpay ({$method})",
                    'transaction_id'    => $paymentId,
                    'payment_status'    => 'paid',
                    'notes'             => "Online Payment for Invoice #{$invoice->invoice_number} via Razorpay",
                ]);
            }

            // Automated MSG91 WhatsApp Payment Confirmation
            if ($invoice->studentDetail) {
                try {
                    $whatsAppService->sendPaymentConfirmation($invoice->studentDetail, $invoice, $paymentRecord);
                } catch (\Throwable $e) {
                    Log::error("Failed to auto-send payment confirmation WhatsApp: " . $e->getMessage());
                }
            }
        }

        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect()->route('admin.payments.student', [
                'id'    => $invoice->student_detail_id,
                'month' => $invoice->billing_month,
            ])->with('success', "Payment of ₹" . number_format($invoice->total_amount, 2) . " captured successfully via Razorpay ({$method})! Invoice status updated to PAID and WhatsApp confirmation sent.");
        }

        return redirect()->to($invoice->public_url)
            ->with('success', "Payment of ₹" . number_format($invoice->total_amount, 2) . " received successfully! Thank you.");
    }

    /**
     * Webhook listener for background Razorpay events (e.g. payment_link.paid).
     */
    public function razorpayWebhook(Request $request, RazorpayService $razorpayService, Msg91WhatsAppService $whatsAppService)
    {
        $rawBody = $request->getContent();
        $webhookSignature = (string) $request->header('X-Razorpay-Signature', '');

        if ($razorpayService->hasWebhookSecret()) {
            if (!$razorpayService->verifyWebhookSignature($rawBody, $webhookSignature)) {
                Log::warning('Razorpay Webhook rejected: invalid X-Razorpay-Signature.');
                return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
            }
        } else {
            Log::warning('Razorpay Webhook: RAZORPAY_WEBHOOK_SECRET is not configured; falling back to strict Razorpay API verification.');
        }

        $payload = $request->all();
        Log::info('Razorpay Webhook Received', ['event' => $payload['event'] ?? null]);

        $event = $payload['event'] ?? '';

        if ($event === 'payment_link.paid' || $event === 'payment.captured') {
            $entity = $payload['payload']['payment_link']['entity'] ?? [];
            $linkId = $entity['id'] ?? null;
            $paymentId = $payload['payload']['payment']['entity']['id'] ?? ($entity['payment_id'] ?? null);
            $refId = $entity['reference_id'] ?? null;

            $invoice = null;
            if ($linkId) {
                $invoice = TuitionInvoice::with(['studentDetail', 'items'])->where('razorpay_link_id', $linkId)->first();
            }
            if (!$invoice && $refId) {
                $invoice = TuitionInvoice::with(['studentDetail', 'items'])->where('invoice_number', $refId)->first();
            }

            if ($invoice) {
                if (empty($paymentId)) {
                    Log::warning('Razorpay Webhook rejected: missing payment_id.', ['invoice_id' => $invoice->id]);
                    return response()->json(['status' => 'error', 'message' => 'Missing payment id'], 422);
                }

                // Always verify payment status and amount directly via Razorpay API
                $paymentData = $razorpayService->fetchPayment((string) $paymentId);
                $expectedPaise = (int) round(($invoice->balance_amount > 0 ? $invoice->balance_amount : $invoice->total_amount) * 100);
                $paidStatus = $paymentData['status'] ?? '';
                $paidAmountPaise = (int) ($paymentData['amount'] ?? 0);

                if ($paidStatus !== 'captured' || $paidAmountPaise < $expectedPaise) {
                    Log::warning('Razorpay Webhook rejected: API verification failed.', [
                        'invoice_id'     => $invoice->id,
                        'payment_id'     => $paymentId,
                        'paid_status'    => $paidStatus,
                        'paid_paise'     => $paidAmountPaise,
                        'expected_paise' => $expectedPaise,
                    ]);
                    return response()->json(['status' => 'error', 'message' => 'Payment verification failed'], 403);
                }

                if ($linkId) {
                    $linkData = $razorpayService->fetchPaymentLink((string) $linkId);
                    if (($linkData['status'] ?? '') !== 'paid' || (!empty($linkData['reference_id']) && $linkData['reference_id'] !== $invoice->invoice_number)) {
                        Log::warning('Razorpay Webhook rejected: payment link verification failed.', [
                            'invoice_id' => $invoice->id,
                            'link_id'    => $linkId,
                        ]);
                        return response()->json(['status' => 'error', 'message' => 'Payment link verification failed'], 403);
                    }
                }

                $method = !empty($paymentData['method']) ? ucfirst($paymentData['method']) : 'Online';

                if ($invoice->status !== 'paid') {
                    $invoice->update([
                        'status'              => 'paid',
                        'paid_amount'         => $invoice->total_amount,
                        'balance_amount'      => 0.00,
                        'razorpay_payment_id' => $paymentId,
                        'paid_at'             => now(),
                        'notes'               => "Webhook capture via Razorpay {$method} (ID: {$paymentId})",
                    ]);

                    $paymentRecord = TuitionPayment::where('transaction_id', $paymentId)->first();
                    if (!$paymentRecord) {
                        $paymentRecord = TuitionPayment::create([
                            'student_detail_id' => $invoice->student_detail_id,
                            'payment_month'     => $invoice->billing_month,
                            'amount'            => $invoice->total_amount,
                            'paid_date'         => now(),
                            'payment_method'    => "Razorpay ({$method})",
                            'transaction_id'    => $paymentId,
                            'payment_status'    => 'paid',
                            'notes'             => "Automated webhook capture for Invoice #{$invoice->invoice_number}",
                        ]);
                    }

                    // Automated WhatsApp confirmation
                    if ($invoice->studentDetail) {
                        try {
                            $whatsAppService->sendPaymentConfirmation($invoice->studentDetail, $invoice, $paymentRecord);
                        } catch (\Throwable $e) {
                            Log::error("Webhook: Failed to auto-send payment confirmation WhatsApp: " . $e->getMessage());
                        }
                    }
                }
            }
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Send 1st Payment Reminder via MSG91 WhatsApp (Scheduled last day of the previous month)
     */
    public function sendFirstReminderWhatsApp($id, Request $request, TuitionBillingService $billingService, RazorpayService $razorpayService, Msg91WhatsAppService $whatsAppService)
    {
        $student = StudentDetail::findOrFail($id);
        $month = $request->input('month', date('F Y'));

        $result = $billingService->generateOrUpdateInvoice($student, $month, [
            'create_razorpay_link' => true,
            'razorpay_service'     => $razorpayService,
        ]);

        $invoice = $result['invoice'];
        if (!$invoice || empty($invoice->payment_url)) {
            return back()->with('error', 'Failed to generate Razorpay Link: ' . ($result['error'] ?? 'Check keys'));
        }

        $res = $whatsAppService->sendMonthlyFirstReminder($student, $invoice);

        if ($res['success']) {
            $invoice->update(['first_reminder_sent_at' => now()]);
            return back()->with('success', "1st Payment Reminder sent successfully to {$student->student_name} via MSG91 WhatsApp!");
        }

        return back()->with('error', 'Failed to send WhatsApp 1st reminder: ' . json_encode($res['error'] ?? 'Unknown error'));
    }

    /**
     * Send 2nd Payment Reminder via MSG91 WhatsApp (Scheduled 5th of the month)
     */
    public function sendSecondReminderWhatsApp($id, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $student = StudentDetail::findOrFail($id);
        $month = $request->input('month', date('F Y'));
        $invoice = TuitionInvoice::with('items')->where('student_detail_id', $student->id)->where('billing_month', $month)->first();

        if (!$invoice || empty($invoice->payment_url)) {
            return back()->with('error', 'Invoice or Razorpay payment link not found for ' . $month . '. Please generate invoice first.');
        }

        $res = $whatsAppService->sendMonthlySecondReminder($student, $invoice);

        if ($res['success']) {
            $invoice->update(['second_reminder_sent_at' => now()]);
            return back()->with('success', "2nd Payment Reminder sent successfully to {$student->student_name} via MSG91 WhatsApp!");
        }

        return back()->with('error', 'Failed to send WhatsApp 2nd reminder: ' . json_encode($res['error'] ?? 'Unknown error'));
    }

    /**
     * Send Final Payment Reminder via MSG91 WhatsApp (Scheduled 7th of the month)
     */
    public function sendFinalReminderWhatsApp($id, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $student = StudentDetail::findOrFail($id);
        $month = $request->input('month', date('F Y'));
        $invoice = TuitionInvoice::with('items')->where('student_detail_id', $student->id)->where('billing_month', $month)->first();

        if (!$invoice || empty($invoice->payment_url)) {
            return back()->with('error', 'Invoice or Razorpay payment link not found for ' . $month . '. Please generate invoice first.');
        }

        $res = $whatsAppService->sendMonthlyFinalReminder($student, $invoice);

        if ($res['success']) {
            $invoice->update([
                'final_reminder_sent_at' => now(),
                'final_reminder_notes'   => 'Final reminder dispatched manually on ' . now()->format('d M Y H:i'),
            ]);
            return back()->with('success', "Final Payment Reminder sent successfully to {$student->student_name} via MSG91 WhatsApp!");
        }

        return back()->with('error', 'Failed to send WhatsApp final reminder: ' . json_encode($res['error'] ?? 'Unknown error'));
    }

    /**
     * Manually send Payment Confirmation via MSG91 WhatsApp (Template: payment_confirmation_student)
     */
    public function sendConfirmationWhatsApp($id, Request $request, Msg91WhatsAppService $whatsAppService)
    {
        $student = StudentDetail::findOrFail($id);
        $month = $request->input('month', date('F Y'));
        $invoice = TuitionInvoice::with('items')->where('student_detail_id', $student->id)->where('billing_month', $month)->first();

        if (!$invoice) {
            return back()->with('error', 'No invoice record found for ' . $month);
        }

        $payment = TuitionPayment::where('student_detail_id', $student->id)->where('payment_month', $month)->latest('paid_date')->first();

        $res = $whatsAppService->sendPaymentConfirmation($student, $invoice, $payment);

        if ($res['success']) {
            return back()->with('success', "Payment Confirmation sent successfully to {$student->student_name} via MSG91 WhatsApp!");
        }

        return back()->with('error', 'Failed to send WhatsApp confirmation: ' . json_encode($res['error'] ?? 'Unknown error'));
    }

    /**
     * Update hourly fee and joined date directly from billing screen.
     */
    public function updateSubjectRate(Request $request, $id)
    {
        $subject = TuitionSubject::with('studentDetail')->findOrFail($id);
        $validated = $request->validate([
            'hourly_fee'  => 'required|numeric|min:0',
            'joined_date' => 'nullable|date',
            'month'       => 'nullable|string|max:50',
        ]);

        $month = trim((string) ($validated['month'] ?? ''));
        if ($month === '') {
            $month = date('F Y');
        } else {
            try {
                Carbon::createFromFormat('!F Y', $month);
            } catch (\Throwable $e) {
                $month = date('F Y');
            }
        }

        if ($this->isSubjectRateLocked($subject, $month)) {
            return back()->with('error', "Billing rate for {$subject->subjects} cannot be changed because payment for {$month} is already completed.");
        }

        $updateData = ['hourly_fee' => $validated['hourly_fee']];
        if (array_key_exists('joined_date', $validated)) {
            $updateData['joined_date'] = $validated['joined_date'];
        }

        $subject->update($updateData);

        return back()->with('success', "Billing rate for {$subject->subjects} updated to ₹" . number_format($subject->hourly_fee, 2) . "/hr!");
    }

    /**
     * Determine whether the full billing month has already been paid.
     */
    protected function isMonthFullyPaid(?TuitionInvoice $invoice, array $billingData): bool
    {
        return ($invoice && $invoice->status === 'paid')
            || ($billingData['remaining_due'] <= 0
                && $billingData['total_paid'] >= $billingData['total_payable']
                && $billingData['total_payable'] > 0);
    }

    /**
     * Determine whether rate editing is locked for a subject in the given billing month.
     */
    protected function isSubjectRateLocked(TuitionSubject $subject, string $month): bool
    {
        $invoice = TuitionInvoice::where('student_detail_id', $subject->student_detail_id)
            ->where('billing_month', $month)
            ->first();

        if ($invoice && $invoice->status === 'paid') {
            return true;
        }

        $hasPaidSubjectPayment = TuitionPayment::where('tuition_subject_id', $subject->id)
            ->where('payment_month', $month)
            ->where('payment_status', 'paid')
            ->where('amount', '>', 0)
            ->exists();

        if ($hasPaidSubjectPayment) {
            return true;
        }

        if ($subject->studentDetail) {
            $billingData = app(TuitionBillingService::class)->calculateStudentBilling(
                $subject->studentDetail,
                $month,
                ['invoice' => $invoice]
            );

            if ($this->isMonthFullyPaid($invoice, $billingData)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve or auto-generate a consolidated TuitionInvoice for the student and month.
     */
    protected function resolveStudentInvoice(StudentDetail $student, string $month): ?TuitionInvoice
    {
        $invoice = TuitionInvoice::with('items')
            ->where('student_detail_id', $student->id)
            ->where('billing_month', $month)
            ->first();

        if ($invoice) {
            return $invoice;
        }

        $result = app(TuitionBillingService::class)->generateOrUpdateInvoice($student, $month, [
            'create_razorpay_link' => false,
        ]);

        return $result['invoice'];
    }

    /**
     * View official invoice for student and month.
     */
    public function viewInvoice($studentId, $month, Request $request)
    {
        $student = StudentDetail::findOrFail($studentId);
        $invoice = $this->resolveStudentInvoice($student, $month);

        if (!$invoice) {
            return redirect()->route('admin.payments.student', ['id' => $studentId, 'month' => $month])
                ->with('error', "No invoice could be generated or found for {$month}.");
        }

        $queryParam = $request->query('download') ? '?download=1' : '';
        return redirect()->to($invoice->public_url . $queryParam);
    }

    /**
     * Download official invoice PDF for student and month.
     */
    public function downloadInvoice($studentId, $month, Request $request)
    {
        $student = StudentDetail::findOrFail($studentId);
        $invoice = $this->resolveStudentInvoice($student, $month);

        if (!$invoice) {
            return redirect()->route('admin.payments.student', ['id' => $studentId, 'month' => $month])
                ->with('error', "No invoice could be generated or found for {$month}.");
        }

        return redirect()->to($invoice->public_url . '?download=1');
    }

    /**
     * View invoice by payment transaction record ID.
     */
    public function viewInvoiceByPayment($paymentId, Request $request)
    {
        $payment = TuitionPayment::findOrFail($paymentId);
        return $this->viewInvoice($payment->student_detail_id, $payment->payment_month, $request);
    }

    /**
     * Download invoice by payment transaction record ID.
     */
    public function downloadInvoiceByPayment($paymentId, Request $request)
    {
        $payment = TuitionPayment::findOrFail($paymentId);
        return $this->downloadInvoice($payment->student_detail_id, $payment->payment_month, $request);
    }
}

