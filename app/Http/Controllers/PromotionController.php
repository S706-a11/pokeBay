<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function applyPromotionCode(Request $request, Order $order)
    {
        $request->validate([
            'code' => 'required|string',
        ]);

        $user = $request->user(); // Get the authenticated user
        $code = $request->input('code');

        // Find the promotion code
        $promotion = $this->findValidPromotion($code);

        if (!$promotion) {
            return response()->json(['message' => 'Invalid or expired promotion code.'], 400);
        }

        // Check if the user has collected this code
        if (!$this->hasUserCollectedPromotion($user, $promotion)) {
            return response()->json(['message' => 'You must collect this promotion code before using it.'], 400);
        }

        // Check if the usage limit has been reached
        if ($this->isPromotionUsageLimitReached($promotion)) {
            return response()->json(['message' => 'Promotion code usage limit reached.'], 400);
        }

        // Apply the discount
        $discountAmount = $this->calculateDiscount($promotion, $order);

        // Update the order total
        $order->total -= $discountAmount;
        $order->save();

        // Increment the usage count
        $promotion->increment('times_used');

        return response()->json([
            'message' => 'Promotion code applied successfully.',
            'discount_amount' => $discountAmount,
            'new_total' => $order->total,
        ]);
    }

    private function findValidPromotion($code)
    {
        return Promotion::where('code', $code)
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->first();
    }

    private function hasUserCollectedPromotion($user, $promotion)
    {
        return $user->promotions()->where('promotion_id', $promotion->id)->exists();
    }

    private function isPromotionUsageLimitReached($promotion)
    {
        return $promotion->times_used >= $promotion->usage_limit;
    }

    private function checkCondition($condition, $order)
    {
        $pokemon = $order->pokemon;

        switch ($condition->condition_type) {
            case 'pokemon_type':
                return $this->checkPokemonType($condition, $pokemon);

            case 'ability':
                return $this->checkAbility($condition, $pokemon);

            case 'is_legendary':
            case 'is_mythical':
            case 'is_mega':
            case 'is_gigantamax':
                return $this->checkSpecialAttribute($condition, $pokemon);

            case 'min_stat':
            case 'max_stat':
                return $this->checkStatRange($condition, $pokemon);

            case 'specific_stat':
                return $this->checkSpecificStat($condition, $pokemon);

            case 'generation':
                return $this->checkGeneration($condition, $pokemon);

            case 'all':
                return true;

            default:
                return false;
        }
    }

    private function checkPokemonType($condition, $pokemon)
    {
        $types = $pokemon->types->pluck('name')->toArray();
        return in_array($condition->condition_value, $types);
    }

    private function checkAbility($condition, $pokemon)
    {
        $abilities = $pokemon->abilities->pluck('name')->toArray();
        return in_array($condition->condition_value, $abilities);
    }

    private function checkSpecialAttribute($condition, $pokemon)
    {
        $specialAttributes = $pokemon->specialPokemon;
        $attribute = str_replace('is_', '', $condition->condition_type); // e.g., "legendary"
        return $specialAttributes->{$attribute} === (bool) $condition->condition_value;
    }

    private function checkStatRange($condition, $pokemon)
    {
        $totalStats = $pokemon->stats->hp + $pokemon->stats->attack + $pokemon->stats->defense +
            $pokemon->stats->special_attack + $pokemon->stats->special_defense + $pokemon->stats->speed;

        if ($condition->condition_type === 'min_stat') {
            return $totalStats >= (int) $condition->condition_value;
        } else {
            return $totalStats <= (int) $condition->condition_value;
        }
    }

    private function checkSpecificStat($condition, $pokemon)
    {
        $statName = $condition->condition_value; // e.g., "hp", "attack"
        $statValue = $pokemon->stats->{$statName} ?? 0; // Default to 0 if stat doesn't exist
        return $statValue >= (int) $condition->condition_value;
    }

    private function checkGeneration($condition, $pokemon)
    {
        return $pokemon->generation === (int) $condition->condition_value;
    }

    private function calculateDiscount($promotion, $order)
    {
        if ($promotion->discount_type === 'percentage') {
            return $order->total * ($promotion->discount_value / 100);
        } else {
            return $promotion->discount_value;
        }
    }

    public function collectPromotionCode(Request $request, $code)
    {
        $user = $request->user(); // Get the authenticated user

        // Find the promotion code
        $promotion = $this->findValidPromotion($code);

        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promotion code.',
            ], 400);
        }

        // Check if the user has already collected this code
        if ($user->promotions()->where('promotion_id', $promotion->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You have already collected this promotion code.',
            ], 400);
        }

        // Attach the promotion to the user with timestamps
        $user->promotions()->attach($promotion->id, [
            'created_at' => now(), // Manually set the created_at timestamp
            'updated_at' => now(), // Manually set the updated_at timestamp
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promotion code collected successfully.',
        ]);
    }
}
