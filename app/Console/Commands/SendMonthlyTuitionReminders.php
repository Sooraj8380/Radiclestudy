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
                            {--type=auto : The schedule action: auto, generate, first, or second}
                            {--month= : Billing month in format "F Y", defaults to current month}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically generate monthly tuition payment links (1st) and dispatch WhatsApp reminders (6th 1st reminder, 10th 2nd reminder)';

    /**
     * Execute the console command.
     */
    public function handle(
        TuitionBillingService $billingService,
        RazorpayService $razorpayService,
        Msg91WhatsAppService $whatsAppService
    ) {
        $month = $this->option('month') ?: Carbon::now()->format('F Y');
        $type = strtolower($this->option('type') ?: 'auto');
        $dayOfMonth = (int) Carbon::now()->format('j');

        $this->info("Processing monthly tuition schedule for {$month} [Mode: {$type}]...");

        if ($type === 'auto') {
            if ($dayOfMonth === 1) {
                $type = 'generate';
            } elseif ($dayOfMonth === 6) {
                $type = 'first';
            } elseif ($dayOfMonth === 10) {
                $type = 'second';
            } else {
                $this->info("Today is day {$dayOfMonth}. Automated schedule runs on 1st (generate links), 6th (1st reminder), and 10th (2nd reminder). Use --type=generate, --type=first, or --type=second to force run.");
                return Command::SUCCESS;
            }
        }

        if ($type === 'generate') {
            $this->runGeneratePaymentLinks($month, $billingService, $razorpayService);
        } elseif ($type === 'first') {
            $this->runFirstReminders($month, $billingService, $razorpayService, $whatsAppService);
        } elseif ($type === 'second') {
            $this->runSecondReminders($month, $whatsAppService);
        } else {
            $this->error("Invalid reminder type: {$type}. Supported values: auto, generate, first, second.");
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }

    /**
     * Link Generation (1st of the Month):
     * Consolidates all enrolled subjects for each student into an invoice and creates Razorpay Gateway Links.
     */
    protected function runGeneratePaymentLinks(
        string $month,
        TuitionBillingService $billingService,
        RazorpayService $razorpayService
    ) {
        $this->info("--- Generating Monthly Tuition Invoices & Payment Links (1st) for {$month} ---");

        $students = StudentDetail::whereHas('tuitionSubjects', function ($q) {
            $q->where('status', 'active');
        })->get();

        $generatedCount = 0;
        $failedCount = 0;
        $skippedCount = 0;

        foreach ($students as $student) {
            $billingData = $billingService->calculateStudentBilling($student, $month);

            if ($billingData['total_payable'] <= 0 || $billingData['remaining_due'] <= 0) {
                $skippedCount++;
                continue;
            }

            // Create or update consolidated monthly invoice
            $invoiceNumber = TuitionInvoice::generateInvoiceNumber($month, $student->id);
            $invoice = TuitionInvoice::updateOrCreate(
                [
                    'student_detail_id' => $student->id,
                    'billing_month'     => $month,
                ],
                [
                    'invoice_number' => $invoiceNumber,
                    'due_date'       => $billingData['due_date'],
                    'total_hours'    => $billingData['total_hours'],
                    'total_amount'   => $billingData['total_payable'],
                    'paid_amount'    => $billingData['total_paid'],
                    'balance_amount' => $billingData['remaining_due'],
                    'status'         => $billingData['payment_status'],
                ]
            );

            // Populate invoice items
            $invoice->items()->delete();
            foreach ($billingData['courses'] as $course) {
                $invoice->items()->create([
                    'tuition_subject_id' => $course['subject_id'],
                    'batch_id'           => $course['batch']?->id,
                    'course_name'        => $course['subject_name'],
                    'course_type'        => $course['is_individual'] ? 'individual' : 'batch',
                    'joined_date'        => $course['joined_date'],
                    'billed_classes'     => $course['billed_classes'],
                    'billed_hours'       => $course['billed_hours'],
                    'hourly_rate'        => $course['hourly_rate'],
                    'subtotal'           => $course['amount'],
                ]);
            }

            // Generate Razorpay Payment Link if not already created
            if (empty($invoice->payment_url)) {
                $dueAmount = $billingData['remaining_due'];
                $linkResult = $razorpayService->createPaymentLink(
                    $dueAmount,
                    "Radicle Study Tuition Fee - {$month} - {$student->student_name}",
                    [
                        'name'    => $student->student_name,
                        'contact' => $student->phone_number,
                        'email'   => $student->email,
                    ],
                    $invoice->invoice_number,
                    ['student_id' => (string) $student->id, 'billing_month' => $month],
                    route('payment.razorpay.callback')
                );

                if ($linkResult['success']) {
                    $invoice->update([
                        'razorpay_link_id' => $linkResult['id'],
                        'payment_url'      => $linkResult['short_url'],
                    ]);
                    $generatedCount++;
                    $this->line("  ✓ Generated Link for {$student->student_name} ({$student->phone_number}) - ₹{$invoice->total_amount}");
                    Log::info("Tuition Link Generation: Created invoice & link for {$student->student_name} (#{$student->id}) for {$month}");
                } else {
                    $this->error("Failed to generate Razorpay link for Student #{$student->id}: " . ($linkResult['error'] ?? 'Unknown error'));
                    Log::error("Tuition Link Generation: Razorpay link creation failed for Student #{$student->id}: " . ($linkResult['error'] ?? ''));
                    $failedCount++;
                }
            } else {
                $generatedCount++;
                $this->line("  ✓ Link already exists for {$student->student_name} - {$invoice->payment_url}");
            }
        }

        $this->info("Completed Link Generation: {$generatedCount} ready, {$failedCount} failed, {$skippedCount} skipped (cleared / ₹0).");
    }

    /**
     * 1st Reminder (6th of the Month):
     * Verifies invoice & link, and dispatches 1st WhatsApp reminder.
     */
    protected function runFirstReminders(
        string $month,
        TuitionBillingService $billingService,
        RazorpayService $razorpayService,
        Msg91WhatsAppService $whatsAppService
    ) {
        $this->info("--- Dispatching 1st Monthly Tuition Reminders (6th) for {$month} ---");

        // Find students with active tuition subjects
        $students = StudentDetail::whereHas('tuitionSubjects', function ($q) {
            $q->where('status', 'active');
        })->get();

        $sentCount = 0;
        $failedCount = 0;
        $skippedCount = 0;

        foreach ($students as $student) {
            $billingData = $billingService->calculateStudentBilling($student, $month);

            if ($billingData['total_payable'] <= 0 || $billingData['remaining_due'] <= 0) {
                $skippedCount++;
                continue;
            }

            // Create or update consolidated monthly invoice
            $invoiceNumber = TuitionInvoice::generateInvoiceNumber($month, $student->id);
            $invoice = TuitionInvoice::updateOrCreate(
                [
                    'student_detail_id' => $student->id,
                    'billing_month'     => $month,
                ],
                [
                    'invoice_number' => $invoiceNumber,
                    'due_date'       => $billingData['due_date'],
                    'total_hours'    => $billingData['total_hours'],
                    'total_amount'   => $billingData['total_payable'],
                    'paid_amount'    => $billingData['total_paid'],
                    'balance_amount' => $billingData['remaining_due'],
                    'status'         => $billingData['payment_status'],
                ]
            );

            // Populate invoice items
            $invoice->items()->delete();
            foreach ($billingData['courses'] as $course) {
                $invoice->items()->create([
                    'tuition_subject_id' => $course['subject_id'],
                    'batch_id'           => $course['batch']?->id,
                    'course_name'        => $course['subject_name'],
                    'course_type'        => $course['is_individual'] ? 'individual' : 'batch',
                    'joined_date'        => $course['joined_date'],
                    'billed_classes'     => $course['billed_classes'],
                    'billed_hours'       => $course['billed_hours'],
                    'hourly_rate'        => $course['hourly_rate'],
                    'subtotal'           => $course['amount'],
                ]);
            }

            // Generate Razorpay Payment Link if not already created
            if (empty($invoice->payment_url)) {
                $dueAmount = $billingData['remaining_due'];
                $linkResult = $razorpayService->createPaymentLink(
                    $dueAmount,
                    "Radicle Study Tuition Fee - {$month} - {$student->student_name}",
                    [
                        'name'    => $student->student_name,
                        'contact' => $student->phone_number,
                        'email'   => $student->email,
                    ],
                    $invoice->invoice_number,
                    ['student_id' => (string) $student->id, 'billing_month' => $month],
                    route('payment.razorpay.callback')
                );

                if ($linkResult['success']) {
                    $invoice->update([
                        'razorpay_link_id' => $linkResult['id'],
                        'payment_url'      => $linkResult['short_url'],
                    ]);
                } else {
                    $this->error("Failed to generate Razorpay link for Student #{$student->id}: " . ($linkResult['error'] ?? 'Unknown error'));
                    Log::error("Tuition 1st Reminder: Razorpay link creation failed for Student #{$student->id}: " . ($linkResult['error'] ?? ''));
                    $failedCount++;
                    continue;
                }
            }

            // If already marked paid, skip reminder
            if ($invoice->status === 'paid' || $invoice->balance_amount <= 0) {
                $skippedCount++;
                continue;
            }

            // Send WhatsApp 1st Reminder
            $res = $whatsAppService->sendMonthlyFirstReminder($student, $invoice);

            if ($res['success']) {
                $invoice->update(['first_reminder_sent_at' => now()]);
                $sentCount++;
                $this->line("  ✓ Sent 1st reminder to {$student->student_name} ({$student->phone_number}) - ₹{$invoice->total_amount}");
                Log::info("Tuition 1st Reminder: Sent WhatsApp to {$student->student_name} (#{$student->id}) for {$month}");
            } else {
                $failedCount++;
                $err = json_encode($res['error'] ?? 'Delivery failure');
                $this->error("  ✗ Failed sending to {$student->student_name}: {$err}");
                Log::error("Tuition 1st Reminder: WhatsApp failed for Student #{$student->id}: {$err}");
            }
        }

        $this->info("Completed 1st Reminders: {$sentCount} sent, {$failedCount} failed, {$skippedCount} skipped (already cleared / ₹0).");
    }

    /**
     * 2nd Reminder (10th of the Month):
     * Finds all students whose current month tuition invoice is still unpaid and sends 2nd reminder.
     */
    protected function runSecondReminders(string $month, Msg91WhatsAppService $whatsAppService)
    {
        $this->info("--- Dispatching 2nd Monthly Tuition Reminders (10th) for {$month} ---");

        $invoices = TuitionInvoice::with('studentDetail')
            ->where('billing_month', $month)
            ->where('status', '!=', 'paid')
            ->where('balance_amount', '>', 0)
            ->whereNotNull('payment_url')
            ->get();

        $sentCount = 0;
        $failedCount = 0;

        foreach ($invoices as $invoice) {
            $student = $invoice->studentDetail;
            if (!$student) {
                continue;
            }

            $res = $whatsAppService->sendMonthlySecondReminder($student, $invoice);

            if ($res['success']) {
                $invoice->update(['second_reminder_sent_at' => now()]);
                $sentCount++;
                $this->line("  ✓ Sent 2nd reminder to {$student->student_name} ({$student->phone_number}) - Due: ₹{$invoice->balance_amount}");
                Log::info("Tuition 2nd Reminder: Sent WhatsApp to {$student->student_name} (#{$student->id}) for {$month}");
            } else {
                $failedCount++;
                $err = json_encode($res['error'] ?? 'Delivery failure');
                $this->error("  ✗ Failed sending 2nd reminder to {$student->student_name}: {$err}");
                Log::error("Tuition 2nd Reminder: WhatsApp failed for Student #{$student->id}: {$err}");
            }
        }

        $this->info("Completed 2nd Reminders: {$sentCount} sent, {$failedCount} failed.");
    }
}
