<?php

namespace App\Console\Commands;

use App\Models\Rental;
use Illuminate\Console\Command;

class UpdateRentalStatuses extends Command
{
    protected $signature = 'rentals:update-statuses';
    protected $description = 'Update rental statuses and car availability';

    public function handle()
    {
        $this->info('Updating rental statuses...');

        // Get all active rentals that have ended
        $endedRentals = Rental::where('status', 'active')
            ->whereDate('end_date', '<', now())
            ->get();

        $count = 0;
        foreach ($endedRentals as $rental) {
            $rental->endRental();
            $count++;
        }

        $this->info("Updated {$count} rental(s).");
    }
} 