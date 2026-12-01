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
        // 1. Primary lookup by secure token
        $invoice = TuitionInvoice::with([
            'studentDetail' => function ($q) {
                $q->with('applications');
            },
            'items' => function ($q) {
                $q->with(['tuitionSubject', 'batch']);
            },
        ])->where('secure_token', $token)->first();

        // 2. Backward compatibility & seamless upgrade: if requested by legacy invoice_number
        if (!$invoice) {
            $legacyInvoice = TuitionInvoice::where('invoice_number', $token)->first();
            if ($legacyInvoice) {
                if (empty($legacyInvoice->secure_token)) {
                    $legacyInvoice->secure_token = TuitionInvoice::generateSecureToken();
                    $legacyInvoice->saveQuietly();
                }
                // Redirect legacy plain invoice number to the masked secure URL
                return redirect()->route('invoice.public_view', $legacyInvoice->secure_token);
            }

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
        $dueDateFormatted = $invoice->due_date ? Carbon::parse($invoice->due_date)->format('d M Y') : date('t M Y', strtotime($billingMonth));
        $issueDateFormatted = $invoice->created_at ? $invoice->created_at->format('d M Y') : date('d M Y');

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
            'invoice'           => $invoice,
            'student'           => $student,
            'items'             => $items,
            'curriculum'        => $curriculum,
            'grade'             => $grade,
            'billingMonth'      => $billingMonth,
            'dueDateFormatted'  => $dueDateFormatted,
            'issueDateFormatted'=> $issueDateFormatted,
            'dueAmount'         => $dueAmount,
            'isPaid'            => $isPaid,
            'paymentUrl'        => $invoice->payment_url,
            'paymentRecord'     => $paymentRecord,
            'autoDownload'      => $autoDownload,
        ]);
    }
}
