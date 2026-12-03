<?php

namespace App\Console\Commands;

use App\Models\StudentDetail;
use App\Models\TuitionInvoice;
use App\Services\Msg91WhatsAppService;
use App\Services\RazorpayService;
use App\Services\TuitionBillingService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendMonthlyTuitionReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tuition:send-payment-reminders 
                            {--type=auto : The schedule action: auto, generate, first, second, or final}
                            {--month= : Billing month in format "F Y", defaults based on schedule}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate next month advance invoices on the last day of the month and dispatch WhatsApp reminders (5th 1st, 10th 2nd, 12th final)';

    /**
     * Execute the console command.
     */
    public function handle(
        TuitionBillingService $billingService,
        RazorpayService $razorpayService,
        Msg91WhatsAppService $whatsAppService
    ) {
        $today      = Carbon::now('Asia/Kolkata');
        $dayOfMonth = (int) $today->format('j');
        $type       = strtolower($this->option('type') ?: 'auto');
        $monthOpt   = $this->option('month');

        if ($type === 'auto') {
            if ($today->isLastOfMonth()) {
                $type  = 'generate';
                $month = $monthOpt ?: $today->copy()->addMonthNoOverflow()->format('F Y');
            } elseif ($dayOfMonth === 5) {
                $type  = 'first';
                $month = $monthOpt ?: $today->format('F Y');
            } elseif ($dayOfMonth === 10) {
                $type  = 'second';
                $month = $monthOpt ?: $today->format('F Y');
            } elseif ($dayOfMonth === 12) {
                $type  = 'final';
                $month = $monthOpt ?: $today->format('F Y');
            } else {
                $this->info("Today is {$today->format('d M Y')}. Automated schedule runs on the last day of the month (generate next month's invoice), 5th (1st reminder), 10th (2nd reminder), and 12th (final reminder). Use --type=generate, --type=first, --type=second, or --type=final to force run.");
                return Command::SUCCESS;
            }
        } else {
            if ($monthOpt) {
                $month = $monthOpt;
            } elseif ($type === 'generate') {
                $month = $today->copy()->addMonthNoOverflow()->format('F Y');
            } else {
                $month = $today->format('F Y');
            }
        }

        $this->info("Processing monthly tuition schedule for {$month} [Mode: {$type}]...");

        if ($type === 'generate') {
            $this->runGeneratePaymentLinks($month, $billingService, $razorpayService);
        } elseif ($type === 'first') {
            $this->runFirstReminders($month, $billingService, $razorpayService, $whatsAppService);
        } elseif ($type === 'second') {
            $this->runInvoiceStageReminder($month, 'second', $whatsAppService);
        } elseif ($type === 'final') {
            $this->runInvoiceStageReminder($month, 'final', $whatsAppService);
        } else {
            $this->error("Invalid reminder type: {$type}. Supported values: auto, generate, first, second, final.");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Advance Invoice & Link Generation (Last Day of Previous Month):
     * Consolidates next month's regular classes + previous month's extra hours (as separate items)
     * and creates Razorpay Gateway Links.
     */
    protected function runGeneratePaymentLinks(
        string $month,
        TuitionBillingService $billingService,
        RazorpayService $razorpayService
    ) {
        $this->info("--- Generating Monthly Advance Tuition Invoices & Payment Links for {$month} ---");

        $students = StudentDetail::whereHas('tuitionSubjects', function ($q) {
            $q->where('status', 'active');
        })->get();

        $generatedCount = 0;
        $failedCount    = 0;
        $skippedCount   = 0;

        foreach ($students as $student) {
            $result = $billingService->generateOrUpdateInvoice($student, $month, [
                'invoice_type'         => 'monthly_advance',
                'create_razorpay_link' => true,
                'razorpay_service'     => $razorpayService,
            ]);

            if (!empty($result['skipped'])) {
                $skippedCount++;
                continue;
            }

            $invoice = $result['invoice'];
            if ($result['success'] && $invoice && !empty($invoice->payment_url)) {
                $generatedCount++;
                $this->line("  ✓ Ready invoice #{$invoice->invoice_number} for {$student->student_name} ({$student->phone_number}) - ₹{$invoice->total_amount}");
                Log::info("Tuition Advance Link Generation: Ready invoice #{$invoice->invoice_number} for {$student->student_name} (#{$student->id}) for {$month}");
            } else {
                $failedCount++;
                $err = $result['error'] ?? 'Unknown error';
                $this->error("  ✗ Failed to generate Razorpay link for Student #{$student->id}: {$err}");
                Log::error("Tuition Advance Link Generation: Razorpay link creation failed for Student #{$student->id}: {$err}");
            }
        }

        $this->info("Completed Link Generation: {$generatedCount} ready, {$failedCount} failed, {$skippedCount} skipped (cleared / ₹0).");
    }

    /**
     * 1st Reminder (5th of the Month):
     * Ensures advance invoice & Razorpay link are synced and dispatches 1st WhatsApp reminder.
     */
    protected function runFirstReminders(
        string $month,
        TuitionBillingService $billingService,
        RazorpayService $razorpayService,
        Msg91WhatsAppService $whatsAppService
    ) {
        $this->info("--- Dispatching 1st Monthly Tuition Reminders (5th) for {$month} ---");

        $students = StudentDetail::whereHas('tuitionSubjects', function ($q) {
            $q->where('status', 'active');
        })->get();

        $sentCount    = 0;
        $failedCount  = 0;
        $skippedCount = 0;

        foreach ($students as $student) {
            $result = $billingService->generateOrUpdateInvoice($student, $month, [
                'invoice_type'         => 'monthly_advance',
                'create_razorpay_link' => true,
                'razorpay_service'     => $razorpayService,
            ]);

            if (!empty($result['skipped'])) {
                $skippedCount++;
                continue;
            }

            $invoice = $result['invoice'];
            if (!$invoice || empty($invoice->payment_url)) {
                $failedCount++;
                $this->error("  ✗ Failed preparing invoice/link for Student #{$student->id}: " . ($result['error'] ?? 'Unknown error'));
                continue;
            }

            if ($invoice->status === 'paid' || $invoice->balance_amount <= 0) {
                $skippedCount++;
                continue;
            }

            $res = $whatsAppService->sendMonthlyFirstReminder($student, $invoice);

            if (!empty($res['success'])) {
                $invoice->update(['first_reminder_sent_at' => now()]);
                $sentCount++;
                $this->line("  ✓ Sent 1st reminder to {$student->student_name} ({$student->phone_number}) - ₹{$invoice->balance_amount}");
                Log::info("Tuition 1st Reminder: Sent WhatsApp to {$student->student_name} (#{$student->id}) for {$month}");
            } else {
                $failedCount++;
                $err = json_encode($res['error'] ?? 'Delivery failure');
                $this->error("  ✗ Failed sending 1st reminder to {$student->student_name}: {$err}");
                Log::error("Tuition 1st Reminder: WhatsApp failed for Student #{$student->id}: {$err}");
            }
        }

        $this->info("Completed 1st Reminders: {$sentCount} sent, {$failedCount} failed, {$skippedCount} skipped (already cleared / ₹0).");
    }

    /**
     * 2nd Reminder (10th of the Month) & Final Reminder (12th of the Month):
     * Finds unpaid invoices for the billing month and dispatches the corresponding reminder.
     */
    protected function runInvoiceStageReminder(
        string $month,
        string $stage,
        Msg91WhatsAppService $whatsAppService
    ) {
        $label = $stage === 'final' ? 'Final (12th)' : '2nd (10th)';
        $this->info("--- Dispatching {$label} Monthly Tuition Reminders for {$month} ---");

        $invoices = TuitionInvoice::with(['studentDetail', 'items'])
            ->where('billing_month', $month)
            ->where('status', '!=', 'paid')
            ->where('balance_amount', '>', 0)
            ->whereNotNull('payment_url')
            ->get();

        $sentCount   = 0;
        $failedCount = 0;

        foreach ($invoices as $invoice) {
            $student = $invoice->studentDetail;
            if (!$student) {
                continue;
            }

            $res = $stage === 'final'
                ? $whatsAppService->sendMonthlyFinalReminder($student, $invoice)
                : $whatsAppService->sendMonthlySecondReminder($student, $invoice);

            if (!empty($res['success'])) {
                $column = $stage === 'final' ? 'final_reminder_sent_at' : 'second_reminder_sent_at';
                $invoice->update([$column => now()]);
                $sentCount++;
                $this->line("  ✓ Sent {$stage} reminder to {$student->student_name} ({$student->phone_number}) - Due: ₹{$invoice->balance_amount}");
                Log::info("Tuition {$stage} Reminder: Sent WhatsApp to {$student->student_name} (#{$student->id}) for {$month}");
            } else {
                $failedCount++;
                $err = json_encode($res['error'] ?? 'Delivery failure');
                $this->error("  ✗ Failed sending {$stage} reminder to {$student->student_name}: {$err}");
                Log::error("Tuition {$stage} Reminder: WhatsApp failed for Student #{$student->id}: {$err}");
            }
        }

        $this->info("Completed {$label} Reminders: {$sentCount} sent, {$failedCount} failed.");
    }
}
