<?php

namespace App\Http\Controllers;

use App\Models\TuitionInvoice;
use App\Models\TuitionPayment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicInvoiceController extends Controller
{
    /**
     * Display public, standalone invoice webpage matching Radicle Study theme.
     * Masked URL with high-entropy secure token (Stripe / Razorpay style: /invoice/inv_sec_...).
     *
     * @param string $token
     * @param Request $request
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show($token, Request $request)
    {
        // 1. Strict lookup by high-entropy secure token only (prevents sequential invoice_number enumeration)
        $invoice = TuitionInvoice::with([
            'studentDetail' => function ($q) {
                $q->with('applications');
            },
            'items' => function ($q) {
                $q->with(['tuitionSubject', 'batch']);
            },
        ])->where('secure_token', $token)->first();

        if (!$invoice) {
            abort(404, 'Invoice not found or invalid security link.');
        }

        $student = $invoice->studentDetail;
        $items = $invoice->items;

        // Extract student details
        $curriculum = null;
        $grade = null;
        if ($student && $student->applications && $student->applications->isNotEmpty()) {
            $latestApp = $student->applications->sortByDesc('created_at')->first();
            $curriculum = $latestApp->curriculum ?? null;
            $grade = $latestApp->grade ?? null;
        }

        // Format dates
        $billingMonth = $invoice->billing_month;
        $isRegistration = ($invoice->invoice_type === 'registration');
        $dueDateFormatted = $invoice->due_date
            ? Carbon::parse($invoice->due_date)->format('d M Y')
            : Carbon::createFromFormat('F Y', $billingMonth)->startOfMonth()->format('d M Y');
        $issueDateFormatted = $invoice->created_at ? $invoice->created_at->format('d M Y') : date('d M Y');
        $paymentTermsLabel = $isRegistration
            ? 'Registration Payment (Due Before First Class)'
            : 'Monthly Advance (Due 1st of Month)';

        $regularItems   = $items->where('item_type', '!=', 'extra_hour')->values();
        $extraHourItems = $items->where('item_type', 'extra_hour')->values();
        $regularTotal   = (float) $regularItems->sum('subtotal');
        $regularHours   = (float) $regularItems->sum('billed_hours');
        $extraTotal     = (float) $extraHourItems->sum('subtotal');
        $extraHours     = (float) $extraHourItems->sum('billed_hours');

        // Due amount to pay
        $dueAmount = $invoice->balance_amount > 0 ? (float) $invoice->balance_amount : (float) $invoice->total_amount;
        $isPaid = ($invoice->status === 'paid' || $dueAmount <= 0.00);

        // Fetch corresponding payment ledger record if paid
        $paymentRecord = null;
        if ($isPaid && $student) {
            $paymentRecord = TuitionPayment::where('student_detail_id', $student->id)
                ->where('payment_month', $billingMonth)
                ->where('payment_status', 'paid')
                ->latest('paid_date')
                ->first();
        }

        $autoDownload = $request->has('download') || $request->has('print');

        return view('invoices.public_invoice', [
            'invoice'            => $invoice,
            'student'            => $student,
            'items'              => $items,
            'regularItems'       => $regularItems,
            'extraHourItems'     => $extraHourItems,
            'regularTotal'       => $regularTotal,
            'regularHours'       => $regularHours,
            'extraTotal'         => $extraTotal,
            'extraHours'         => $extraHours,
            'isRegistration'     => $isRegistration,
            'paymentTermsLabel'  => $paymentTermsLabel,
            'curriculum'         => $curriculum,
            'grade'              => $grade,
            'billingMonth'       => $billingMonth,
            'dueDateFormatted'   => $dueDateFormatted,
            'issueDateFormatted' => $issueDateFormatted,
            'dueAmount'          => $dueAmount,
            'isPaid'             => $isPaid,
            'paymentUrl'         => $invoice->payment_url,
            'paymentRecord'      => $paymentRecord,
            'autoDownload'       => $autoDownload,
        ]);
    }
}
