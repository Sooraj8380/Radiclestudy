<?php

namespace App\Console\Commands;

use App\Models\DailyClassSession;
use App\Models\Faculty;
use App\Services\Msg91WhatsAppService;
use App\Services\TimezoneService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class Send3HourClassReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'classes:send-3hour-reminders 
                            {--faculty_id= : Run for a specific faculty ID} 
                            {--force : Force send regardless of time window or prior sent status} 
                            {--dry-run : Inspect eligible classes without dispatching messages}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically send WhatsApp availability reminders to faculty and students 3 hours prior to scheduled class sessions';

    /**
     * Execute the console command.
     */
    public function handle(Msg91WhatsAppService $whatsAppService)
    {
        $facultyId = $this->option('faculty_id');
        $force = (bool) $this->option('force');
        $dryRun = (bool) $this->option('dry-run');

        $this->info("Checking class sessions requiring 3-hour prior WhatsApp reminders...");

        // 1. Ensure all active faculties have their daily sessions synchronized for today
        $facultiesQuery = Faculty::where('status', 'active');
        if (!empty($facultyId)) {
            $facultiesQuery->where('id', $facultyId);
        }
        $faculties = $facultiesQuery->get();

        $datesToCheck = [];
        foreach ($faculties as $faculty) {
            $facultyTz = TimezoneService::normalizeTimezone($faculty->timezone, $faculty->country);
            $facNow = Carbon::now($facultyTz);
            $facDateStr = $facNow->format('Y-m-d');
            $facDayName = $facNow->format('l');

            DailyClassSession::syncFacultySessions($faculty, $facDateStr, $facDayName);
            $datesToCheck[$facDateStr] = true;
        }

        if (empty($datesToCheck)) {
            $datesToCheck[Carbon::now('Asia/Kolkata')->format('Y-m-d')] = true;
        }

        // 2. Query active/available sessions for the relevant dates
        $sessionsQuery = DailyClassSession::with(['faculty.user', 'batch', 'tuitionSubject.studentDetail', 'demoClass.enquiry'])
            ->whereIn('session_date', array_keys($datesToCheck))
            ->whereNotIn('status', ['cancelled', 'completed', 'unavailable']);

        if (!empty($facultyId)) {
            $sessionsQuery->where('faculty_id', $facultyId);
        }

        // In normal mode, only check sessions where at least one reminder is still pending
        if (!$force) {
            $sessionsQuery->where(function ($q) {
                $q->whereNull('faculty_reminder_sent_at')
                  ->orWhereNull('student_reminder_sent_at');
            });
        }

        $sessions = $sessionsQuery->get();

        if ($sessions->isEmpty()) {
            $this->info("No class sessions currently pending 3-hour reminders.");
            return Command::SUCCESS;
        }

        $sentCount = 0;
        $skippedCount = 0;

        foreach ($sessions as $session) {
            $faculty = $session->faculty;
            if (!$faculty) {
                continue;
            }

            // Determine faculty timezone (defaults to Asia/Kolkata)
            $facultyTz = TimezoneService::normalizeTimezone($faculty->timezone, $faculty->country);
            $nowInFacultyTz = Carbon::now($facultyTz);

            // Determine scheduled class start time
            $startTimeStr = $session->start_time;
            if (empty($startTimeStr) && !empty($session->time_slot)) {
                $parts = explode('-', $session->time_slot);
                $startTimeStr = trim($parts[0] ?? '');
            }

            if (empty($startTimeStr)) {
                $this->warn("Skipping Session #{$session->id} ({$session->title}): Cannot determine start time.");
                $skippedCount++;
                continue;
            }

            // Parse start time anchored to the session date in faculty's timezone
            try {
                $sessionDateStr = $session->session_date ? Carbon::parse($session->session_date)->format('Y-m-d') : $nowInFacultyTz->format('Y-m-d');
                $timeFormatted = date('H:i', strtotime($startTimeStr));
                $sessionStart = Carbon::createFromFormat('Y-m-d H:i', "{$sessionDateStr} {$timeFormatted}", $facultyTz);
            } catch (\Exception $e) {
                $this->warn("Skipping Session #{$session->id}: Invalid time format ({$startTimeStr}).");
                $skippedCount++;
                continue;
            }

            // Calculate diff in minutes from now in faculty's timezone
            $minutesUntilClass = $nowInFacultyTz->diffInMinutes($sessionStart, false);

            // Eligible window: class starts in future within 3.5 hours (<= 210 minutes).
            // Once sent, timestamp flags prevent repeated sending.
            $isWithinWindow = ($minutesUntilClass > 0 && $minutesUntilClass <= 210);

            if (!$force && !$isWithinWindow) {
                if ($minutesUntilClass <= 0) {
                    $this->line("Skipping Session #{$session->id} ({$session->title}): Class already started/passed ({$minutesUntilClass} mins ago).");
                } else {
                    $this->line("Skipping Session #{$session->id} ({$session->title}): {$minutesUntilClass} mins away (outside <= 210m window).");
                }
                $skippedCount++;
                continue;
            }

            $facName = $faculty->user?->name ?? 'Faculty';
            $phone = $faculty->user?->phone ?? ($faculty->phone ?? '');

            if ($dryRun) {
                $this->line("[DRY RUN] Eligible Session #{$session->id} '{$session->title}' at {$startTimeStr} ({$minutesUntilClass} mins away in {$facultyTz}). Faculty: {$facName} ({$phone})");
                continue;
            }

            $this->line("Processing 3-hour reminders for {$session->title} ({$startTimeStr}, {$minutesUntilClass} mins away)...");

            // 1. Dispatch faculty availability reminder
            if ($force || empty($session->faculty_reminder_sent_at)) {
                $res = $whatsAppService->sendFaculty3HourReminder($faculty, $session);
                if (!empty($res['success'])) {
                    $session->update(['faculty_reminder_sent_at' => Carbon::now()]);
                    $sentCount++;
                    $this->info("✓ Sent 3-hour reminder to Faculty {$facName} for '{$session->title}'");
                    Log::info("MSG91 WhatsApp: Sent 3-hour reminder to Faculty #{$faculty->id} for Session #{$session->id}");
                } else {
                    $err = is_array($res['error'] ?? null) ? json_encode($res['error']) : ($res['error'] ?? 'Unknown error');
                    $this->error("✗ Failed to send reminder to faculty {$facName}: {$err}");
                }
            }

            // 2. Dispatch student reminder (unless session was marked unavailable or cancelled)
            if (($force || empty($session->student_reminder_sent_at)) && !in_array($session->status, ['unavailable', 'cancelled'])) {
                $recipients = $session->getRecipients();
                $stuSent = 0;
                foreach ($recipients as $rec) {
                    $resStu = $whatsAppService->sendStudent3HourReminder($rec['phone'], $rec['name'], $session, $rec['country']);
                    if (!empty($resStu['success'])) {
                        $stuSent++;
                        $this->info("✓ Sent 3-hour reminder to Student {$rec['name']} for '{$session->title}'");
                        Log::info("MSG91 WhatsApp: Sent 3-hour reminder to Student ({$rec['name']}) for Session #{$session->id}");
                    } else {
                        $err = is_array($resStu['error'] ?? null) ? json_encode($resStu['error']) : ($resStu['error'] ?? 'Unknown error');
                        $this->warn("! Could not send reminder to student {$rec['name']}: {$err}");
                    }
                }
                if ($stuSent > 0) {
                    $session->update(['student_reminder_sent_at' => Carbon::now()]);
                }
            }
        }

        $this->info("Finished 3-hour reminder check. Sent: {$sentCount}, Skipped: {$skippedCount}");

        // Also trigger 3-hour demo class meeting link reminders
        try {
            \Illuminate\Support\Facades\Artisan::call('demo:send-3hour-reminders', [
                '--dry-run' => $dryRun,
                '--force'   => $force,
            ]);
            $this->line(\Illuminate\Support\Facades\Artisan::output());
        } catch (\Throwable $e) {
            Log::warning("Could not run demo:send-3hour-reminders from Send3HourClassReminders: " . $e->getMessage());
        }

        return Command::SUCCESS;
    }
}
