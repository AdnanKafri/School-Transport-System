<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\DeleteNotificationJob;
use Illuminate\Support\Facades\Log;

class DeleteNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-notification-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('[TransportApp] DeleteTripTrackJob ran at ' . now());
        DeleteNotificationJob::dispatch();
        $this->info('The command delete-trip-track-command is done');
    }
}
