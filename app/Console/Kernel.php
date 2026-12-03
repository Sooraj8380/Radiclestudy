<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Check and send WhatsApp admission link reminders for completed enquiries pending 5+ days
        $schedule->command('enquiry:send-admission-reminders')->dailyAt('10:00');

        // Check and send automated WhatsApp 3-hour prior class availability reminders to faculty
        $schedule->command('classes:send-3hour-reminders')->everyFifteenMinutes();

        // Check and send automated WhatsApp 3-hour prior demo meeting links to students
        $schedule->command('demo:send-3hour-reminders')->everyFifteenMinutes();

        // Automated monthly tuition billing: generate next month invoice on last day of month,
        // 1st reminder on 5th, 2nd reminder on 10th, final reminder on 12th
        $schedule->command('tuition:send-payment-reminders')
            ->dailyAt('10:00')
            ->timezone('Asia/Kolkata');
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
