<?php

namespace App\Console\Commands;

use App\Models\EnquiryDemoClass;
use App\Services\Msg91WhatsAppService;
use App\Services\TimezoneService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class Send3HourDemoReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:send-3hour-reminders 
                            {--demo_id= : Run for a specific EnquiryDemoClass ID} 
                            {--force : Force send regardless of time window or prior sent status} 
                            {--dry-run : Inspect eligible demo classes without dispatching}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically send WhatsApp demo meeting link to students 3 hours prior to scheduled demo class';

    /**
     * Execute the console command.
     */
    public function handle(Msg91WhatsAppService $whatsAppService)
    {
        $demoId = $this->option('demo_id');
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');

        $this->info("Checking demo classes requiring 3-hour prior WhatsApp meeting links...");

        $query = EnquiryDemoClass::with(['enquiry', 'faculty.user'])
            ->where('status', 'scheduled')
            ->whereNotNull('meet_link');

        if (!empty($demoId)) {
            $query->where('id', $demoId);
        }

        // In normal mode, only check demo classes where meeting link hasn't been sent yet
        if (!$force) {
            $query->whereNull('whatsapp_link_sent_at');
        }

        $demos = $query->get();

        if ($demos->isEmpty()) {
            $this->info("No scheduled demo classes currently pending 3-hour meeting link reminders.");
            return Command::SUCCESS;
        }

        $sentCount = 0;
        $skippedCount = 0;

        foreach ($demos as $demo) {
            $enquiry = $demo->enquiry;
            if (!$enquiry || empty($enquiry->whatsapp_number)) {
                $this->warn("Skipping Demo #{$demo->id}: No student enquiry or WhatsApp number found.");
                $skippedCount++;
                continue;
            }

            $faculty = $demo->faculty;
            $facultyTz = TimezoneService::normalizeTimezone($faculty?->timezone, $faculty?->country);
            $nowInFacultyTz = Carbon::now($facultyTz);

            // Determine start time string
            $startTimeStr = $demo->start_time;
            if (empty($startTimeStr) && !empty($demo->time_slot)) {
                $parts = explode('-', $demo->time_slot);
                $startTimeStr = trim($parts[0] ?? '');
            }

            if (empty($startTimeStr)) {
                $this->warn("Skipping Demo #{$demo->id} ({$demo->subject}): Cannot determine start time from slot '{$demo->time_slot}'.");
                $skippedCount++;
                continue;
            }

            // Determine demo date
            try {
                $demoDateStr = $demo->demo_date ? Carbon::parse($demo->demo_date)->format('Y-m-d') : '';
                if (empty($demoDateStr)) {
                    $this->warn("Skipping Demo #{$demo->id}: Missing demo date.");
                    $skippedCount++;
                    continue;
                }
                $timeFormatted = date('H:i', strtotime($startTimeStr));
                $demoStart = Carbon::createFromFormat('Y-m-d H:i', "{$demoDateStr} {$timeFormatted}", $facultyTz);
            } catch (\Throwable $e) {
                $this->warn("Skipping Demo #{$demo->id}: Invalid date/time format ({$demo->demo_date} {$startTimeStr}) - {$e->getMessage()}");
                $skippedCount++;
                continue;
            }

            // Calculate diff in minutes from now
            $minutesUntilDemo = $nowInFacultyTz->diffInMinutes($demoStart, false);

            // Eligible window: class starts in future within 3.5 hours (<= 210 minutes and > 0).
            // (180 minutes = 3 hours. 210 minutes gives a 30-min window for 15-minute cron runs).
            $isWithinWindow = ($minutesUntilDemo > 0 && $minutesUntilDemo <= 210);

            if (!$force && !$isWithinWindow) {
                if ($minutesUntilDemo <= 0) {
                    $this->line("Skipping Demo #{$demo->id} ({$demo->subject}): Demo time already passed ({$minutesUntilDemo} mins ago).");
                } else {
                    $this->line("Skipping Demo #{$demo->id} ({$demo->subject}): {$minutesUntilDemo} mins away (outside <= 210m 3-hour window).");
                }
                $skippedCount++;
                continue;
            }

            $studentName = $enquiry->student_name ?: 'Student';
            $formattedPhone = $whatsAppService->formatPhoneNumber($enquiry->whatsapp_number, $enquiry->country);

            if ($dryRun) {
                $this->line("[DRY RUN] Eligible Demo #{$demo->id} for '{$studentName}' ({$demo->subject}) at {$timeFormatted} ({$minutesUntilDemo} mins away in {$facultyTz}). Phone: {$formattedPhone}, Link: {$demo->meet_link}");
                continue;
            }

            $this->line("Dispatching 3-hour demo meeting link for Demo #{$demo->id} to {$studentName} ({$formattedPhone})...");

            $res = $whatsAppService->sendDemoMeetingLink($enquiry, $demo);

            if (!empty($res['success'])) {
                $demo->update(['whatsapp_link_sent_at' => Carbon::now()]);
                $sentCount++;
                $this->info("✓ Sent 3-hour demo meeting link to {$studentName} ({$formattedPhone}) for '{$demo->subject}'");
                Log::info("MSG91 WhatsApp: Successfully sent 3-hour demo meeting link for Demo #{$demo->id} to {$studentName} ({$formattedPhone})");
            } else {
                $err = is_array($res['error'] ?? null) ? json_encode($res['error']) : ($res['error'] ?? 'Unknown error');
                $this->error("✗ Failed to send demo meeting link to {$studentName}: {$err}");
            }
        }

        $this->info("Finished 3-hour demo meeting link check. Sent: {$sentCount}, Skipped: {$skippedCount}");

        return Command::SUCCESS;
    }
}

