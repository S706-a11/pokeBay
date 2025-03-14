<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Promotion;
use Carbon\Carbon;

class DeactivateExpiredPromotions extends Command
{
    protected $signature = 'promotions:deactivate-expired';
    protected $description = 'Deactivate expired promotions';

    public function handle()
    {
        // Get the current date and time
        $now = Carbon::now();

        // Find promotions that are expired and still active
        $expiredPromotions = Promotion::where('expires_at', '<', $now)
            ->where('active', 1)
            ->get();

        // Deactivate expired promotions
        foreach ($expiredPromotions as $promotion) {
            $promotion->update(['active' => 0]);
            $this->info("Deactivated promotion: {$promotion->code} (Expired on {$promotion->expires_at})");
        }

        $this->info("Successfully deactivated {$expiredPromotions->count()} expired promotions.");
    }
}