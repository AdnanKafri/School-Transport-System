<?php

namespace App\Jobs;


use Carbon\Carbon;
use App\Models\TripTrack;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class DeleteTripTrackJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('[TransportApp] DeleteTripTrackJob ran at ' . now());
        TripTrack::whereDate('created_at', '<', Carbon::now()->subDays(15))->delete();
    }
}
