<?php

namespace App\Console\Commands;

use App\Services\GoogleMeetService;
use App\Models\GoogleMeetLink;
use Illuminate\Console\Command;

class ProvisionGoogleMeetLinks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'meet:provision';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Provision persistent, reusable Google Meet links for batches and 1-on-1 tuitions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Google Meet links provisioning...');

        $result = GoogleMeetService::provisionMissingLinks();

        $this->info("Batches provisioned: {$result['batches_provisioned']}");
        $this->info("Tuitions provisioned: {$result['tuitions_provisioned']}");
        $this->info("Total active meeting links in DB: " . GoogleMeetLink::count());

        return Command::SUCCESS;
    }
}
