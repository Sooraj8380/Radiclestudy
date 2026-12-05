<?php

namespace App\Console\Commands;

use App\Services\GoogleMeetService;
use Illuminate\Console\Command;

class ResyncGoogleCalendarEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google:resync-calendar-events
                            {--cleanup-orphans : Also remove orphaned Radicle Study daily-recurring (FREQ=DAILY;COUNT=365) events from connected Google Calendars}
                            {--dry-run : Preview actions without modifying Google Calendar or database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Replace legacy 365-day daily Google Calendar events with exact scheduled weekday/date timings';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $cleanupOrphans = (bool) $this->option('cleanup-orphans');

        $res = GoogleMeetService::resyncAllCalendarEvents(
            $cleanupOrphans,
            $dryRun,
            function (string $level, string $message): void {
                if (method_exists($this, $level)) {
                    $this->{$level}($message);
                } else {
                    $this->line($message);
                }
            }
        );

        if (empty($res['success'])) {
            $this->error($res['error'] ?? 'Google Calendar resync failed.');
            return Command::FAILURE;
        }

        $this->info(sprintf(
            'Google Calendar resync complete. Classrooms synced: %d, cancelled: %d, failed: %d | Demos synced: %d, removed: %d | Orphaned daily events deleted: %d',
            $res['links_synced'],
            $res['links_cancelled'],
            $res['links_failed'],
            $res['demos_synced'],
            $res['demos_removed'],
            $res['orphans_deleted']
        ));

        return Command::SUCCESS;
    }
}
