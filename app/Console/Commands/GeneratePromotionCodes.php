<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Promotion;
use App\Models\PromotionCondition;
use Illuminate\Support\Str;


class GeneratePromotionCodes extends Command
{
    protected $signature = 'generate:promotion-codes 
                        {count : Number of promotion codes to generate}
                        {--discount_type= : Discount type (percentage or fixed_amount)}
                        {--discount_value= : Discount value (e.g., 10 for 10% or $10)}
                        {--starts_at= : Start date (YYYY-MM-DD)}
                        {--expires_at= : Expiration date (YYYY-MM-DD)}
                        {--usage_limit= : Maximum number of times the code can be used}
                        {--condition_type= : Condition type (e.g., pokemon_type, ability, is_legendary)}
                        {--condition_value= : Condition value (e.g., fire, Solar Power, true)}';

    protected $description = 'Generate promotion codes and store them in the database';

    public function handle()
    {
        $count = $this->argument('count');
        $discountType = $this->option('discount_type');
        $discountValue = $this->option('discount_value');
        $startsAt = $this->option('starts_at');
        $expiresAt = $this->option('expires_at');
        $usageLimit = $this->option('usage_limit');
        $conditionType = $this->option('condition_type');
        $conditionValue = $this->option('condition_value');

        // Validate required options
        if (!$discountType || !$discountValue || !$startsAt || !$expiresAt || !$usageLimit) {
            $this->error('All options (discount_type, discount_value, starts_at, expires_at, usage_limit) are required.');
            return;
        }

        // Generate promotion codes
        for ($i = 0; $i < $count; $i++) {
            $code = Str::upper(Str::random(8)); // Generate a random 8-character code
            $description = "{$discountValue}" . ($discountType === 'percentage' ? '% off' : ' USD off');

            // Create the promotion
            $promotion = Promotion::create([
                'code' => $code,
                'description' => $description,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'starts_at' => $startsAt,
                'expires_at' => $expiresAt,
                'usage_limit' => $usageLimit,
                'active' => true,
            ]);

            // Add promotion conditions if provided
            if ($conditionType && $conditionValue) {
                PromotionCondition::create([
                    'promotion_id' => $promotion->id,
                    'condition_type' => $conditionType,
                    'condition_value' => $conditionValue,
                ]);
            }

            $this->info("Generated Promotion Code: {$code} - {$description}");
        }

        $this->info("Successfully generated {$count} promotion codes.");
    }
}