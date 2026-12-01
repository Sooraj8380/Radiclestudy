<?php

namespace App\Console\Commands;

use App\Models\Enquiry;
use App\Services\Msg91WhatsAppService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendAdmissionReminderWhatsApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'enquiry:send-admission-reminders 
                            {--enquiry_id= : Send reminder to a specific enquiry ID} 
                            {--force : Force send even if 5 days have not passed or reminder already sent} 
                            {--dry-run : Inspect eligible enquiries without sending WhatsApp messages}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically send WhatsApp admission link reminders to students 5 days after enquiry completion if application is not received';

    /**
     * Execute the console command.
     */
    public function handle(Msg91WhatsAppService $whatsAppService)
    {
        $enquiryId = $this->option('enquiry_id');
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');

        $this->info("Checking for enquiries requiring admission link WhatsApp reminder (5-day threshold)...");

        $query = Enquiry::with('application')
            ->where('status', 'completed');

        if (!empty($enquiryId)) {
            $query->where('id', $enquiryId);
        } else {
            // Only enquiries where an application has NOT been submitted (no application in applications table)
            $query->whereDoesntHave('application');

            if (!$force) {
                // Must not have already received the reminder
                $query->whereNull('admission_reminder_sent_at');

                // Must have been marked as completed at least 5 days ago
                $threshold = Carbon::now()->subDays(5);
                $query->where(function ($q) use ($threshold) {
                    $q->whereNotNull('completed_at')
                      ->where('completed_at', '<=', $threshold);
                });
            }
        }

        $enquiries = $query->get();
        $total = $enquiries->count();

        if ($total === 0) {
            $this->info("No eligible enquiries found for 5-day admission reminder.");
            return Command::SUCCESS;
        }

        $this->info("Found {$total} enquiry(ies) eligible for reminder.");

        $sentCount = 0;
        $failedCount = 0;

        foreach ($enquiries as $enquiry) {
            $code = $enquiry->enquiry_code ?? ('RSENQ-' . $enquiry->id);
            $completedDate = $enquiry->completed_at ? $enquiry->completed_at->format('d-m-Y H:i') : 'N/A';

            if ($enquiry->application) {
                $this->line("Skipping {$code}: Student has already submitted an application.");
                continue;
            }

            if (empty($enquiry->whatsapp_number)) {
                $this->warn("Skipping {$code}: WhatsApp number is empty.");
                continue;
            }

            if ($dryRun) {
                $this->line("[DRY RUN] Would send reminder to {$code} ({$enquiry->student_name}, Phone: {$enquiry->whatsapp_number}, Completed: {$completedDate})");
                continue;
            }

            $this->line("Sending reminder to {$code} ({$enquiry->student_name}, {$enquiry->whatsapp_number})...");
            $result = $whatsAppService->sendStudentAdmissionReminder($enquiry);

            if (!empty($result['success'])) {
                $enquiry->update([
                    'admission_reminder_sent_at' => Carbon::now(),
                ]);

                $sentCount++;
                $this->info("✓ Reminder sent successfully to {$code} ({$enquiry->whatsapp_number})");
                Log::info("MSG91 WhatsApp: 5-Day Admission link reminder sent to Enquiry #{$enquiry->id} ({$code})");
            } else {
                $failedCount++;
                $err = is_array($result['error'] ?? null) 
                    ? json_encode($result['error']) 
                    : ($result['error'] ?? 'Unknown error');
                $this->error("✗ Failed to send reminder to {$code}: {$err}");
                Log::error("MSG91 WhatsApp: Failed to send 5-day reminder to Enquiry #{$enquiry->id} ({$code}): {$err}");
            }
        }

        if (!$dryRun) {
            $this->info("Reminder run finished. Sent: {$sentCount}, Failed: {$failedCount}");
        } else {
            $this->info("Dry run finished. Total checked: {$total}");
        }

        return Command::SUCCESS;
    }
}
