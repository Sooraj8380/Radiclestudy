<?php

namespace App\Console\Commands;

use App\Models\EnquiryDemoClass;
use App\Services\Msg91WhatsAppService;
use Illuminate\Console\Command;

class SendDemoClassWhatsApp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:send-whatsapp 
                            {id : The ID of the EnquiryDemoClass} 
                            {--dry-run : Display the message variables without dispatching}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send 30_minute_free_demo_class_student WhatsApp invitation for an approved/scheduled demo class';

    /**
     * Execute the console command.
     */
    public function handle(Msg91WhatsAppService $whatsAppService)
    {
        $id = $this->argument('id');
        $dryRun = (bool) $this->option('dry-run');

        $demoClass = EnquiryDemoClass::with(['enquiry', 'faculty.user'])->find($id);

        if (!$demoClass) {
            $this->error("EnquiryDemoClass with ID {$id} not found.");
            return Command::FAILURE;
        }

        $enquiry = $demoClass->enquiry;
        if (!$enquiry) {
            $this->error("Enquiry record not associated with DemoClass #{$id}.");
            return Command::FAILURE;
        }

        if (empty($enquiry->whatsapp_number)) {
            $this->error("No WhatsApp number found for student {$enquiry->student_name}.");
            return Command::FAILURE;
        }

        $this->info("=== 30-Minute Free Demo Class WhatsApp ===");
        $this->line("Student: " . ($enquiry->student_name ?: 'Student'));
        $this->line("Phone:   " . $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country));
        $this->line("Date:    " . ($demoClass->demo_date ? $demoClass->demo_date->format('d M Y') : 'N/A'));
        $this->line("Time:    " . $demoClass->time_slot);
        $this->line("Subject: " . $demoClass->subject);
        $this->line("Grade:   " . ($demoClass->grade ?: ($enquiry->grade ?: '-')));
        $this->line("Link:    " . $demoClass->meet_link);

        if ($dryRun) {
            $this->warn("[DRY RUN] Message was not dispatched.");
            return Command::SUCCESS;
        }

        $result = $whatsAppService->send30MinDemoClassStudent($enquiry, $demoClass);

        if (!empty($result['success'])) {
            $this->info("WhatsApp invitation sent successfully!");
            return Command::SUCCESS;
        }

        $error = is_array($result['error'] ?? null) ? json_encode($result['error']) : ($result['error'] ?? 'Unknown error');
        $this->error("Failed to send WhatsApp message: " . $error);
        return Command::FAILURE;
    }
}
