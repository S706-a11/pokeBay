<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use App\Models\PromotionUsage;
use App\Models\CartItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PromotionController extends Controller
{
    public function applyPromoToCart(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string',
        ]);

        $user = $request->user();
        $code = $request->promo_code;

        // Find the promotion code
        $promotion = $this->findValidPromotion($code);

        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promotion code.'
            ], 400);
        }

        // Check if the user has collected this code
        if (!$this->hasUserCollectedPromotion($user, $promotion)) {
            return response()->json([
                'success' => false,
                'message' => 'You must collect this promotion code before using it.'
            ], 400);
        }

        // Check if the usage limit has been reached
        if ($this->isPromotionUsageLimitReached($promotion)) {
            return response()->json([
                'success' => false,
                'message' => 'Promotion code usage limit reached.'
            ], 400);
        }

        // Get cart items
        $cartItems = $user->cartItems;
        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.'
            ], 400);
        }

        // Get conditions for this promotion
        $conditions = $promotion->conditions;

        // If there are conditions, check if any Pokémon in cart meets them
        if ($conditions->isNotEmpty()) {
            $hasValidPokemon = false;

            foreach ($cartItems as $cartItem) {
                if ($this->pokemonMeetsConditions($cartItem->pokemon, $conditions)) {
                    $hasValidPokemon = true;
                    break;
                }
            }

            if (!$hasValidPokemon) {
                return response()->json([
                    'success' => false,
                    'message' => 'None of the Pokémon in your cart qualify for this promotion.'
                ], 400);
            }
        }

        // Calculate subtotal
        $subtotal = $cartItems->sum(function ($item) {
            return $item->pokemon->price * $item->quantity;
        });

        // Calculate the discount
        $discountAmount = $this->calculateDiscount($promotion, $subtotal);

        // Store the applied promotion in session
        session([
            'applied_promotion' => [
                'id' => $promotion->id,
                'code' => $promotion->code,
                'discount_amount' => $discountAmount
            ]
        ]);

        // Return success response
        return response()->json([
            'success' => true,
            'message' => 'Promotion code applied successfully!',
            'discount_amount' => $discountAmount,
            'new_total' => $subtotal - $discountAmount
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
        return $promotion->usage_limit > 0 && $promotion->times_used >= $promotion->usage_limit;
    }

    private function pokemonMeetsConditions($pokemon, $conditions)
    {
        foreach ($conditions as $condition) {
            if ($this->checkCondition($condition, $pokemon)) {
                return true; // If any condition is met, the Pokémon qualifies
            }
        }

        return false;
    }

    private function checkCondition($condition, $pokemon)
    {
        switch ($condition->condition_type) {
            case 'pokemon_type':
                return $this->checkPokemonType($condition, $pokemon);

            case 'is_legendary':
            case 'is_mythical':
            case 'is_mega':
            case 'is_gigantamax':
                return $this->checkSpecialAttribute($condition, $pokemon);

            default:
                return false;
        }
    }

    private function checkPokemonType($condition, $pokemon)
    {
        // Get the type IDs from poke_type table
        $pokeType = $pokemon->pokeType;

        if (!$pokeType) {
            return false;
        }

        // Load the actual type names
        $types = [];
        if ($pokeType->firstType) {
            $types[] = $pokeType->firstType->name;
        }
        if ($pokeType->secondType) {
            $types[] = $pokeType->secondType->name;
        }

        return in_array($condition->condition_value, $types);
    }

    private function checkSpecialAttribute($condition, $pokemon)
    {
        // Get the special attributes for this Pokémon
        $specialAttributes = $pokemon->specialPokemon;

        if (!$specialAttributes) {
            return false;
        }

        $attribute = str_replace('is_', '', $condition->condition_type);
        return $specialAttributes->{$attribute} == ($condition->condition_value === 'true');
    }

    private function calculateDiscount($promotion, $subtotal)
    {
        if ($promotion->discount_type === 'percentage') {
            return $subtotal * ($promotion->discount_value / 100);
        } else {
            return min($promotion->discount_value, $subtotal); // Ensure discount doesn't exceed subtotal
        }
    }

    public function collectPromotionCode(Request $request, $code)
    {
        $user = $request->user();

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
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promotion code collected successfully.',
        ]);
    }

    // Method to get applicable promotions for the user's cart
    public function getApplicablePromotions(Request $request)
    {
        $user = $request->user();
        $cartItems = $user->cartItems;

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty'
            ]);
        }

        // Get all promotions collected by the user
        $collectedPromotions = $user->promotions()
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->where(function ($query) {
                $query->where('usage_limit', 0)
                    ->orWhereRaw('times_used < usage_limit');
            })
            ->get();

        $applicablePromotions = [];

        foreach ($collectedPromotions as $promotion) {
            $conditions = $promotion->conditions;

            // If no conditions, the promotion applies to all Pokémon
            if ($conditions->isEmpty()) {
                $applicablePromotions[] = $promotion;
                continue;
            }

            // Check if any Pokémon in cart meets any condition
            foreach ($cartItems as $cartItem) {
                if ($this->pokemonMeetsConditions($cartItem->pokemon, $conditions)) {
                    $applicablePromotions[] = $promotion;
                    break;
                }
            }
        }

        return response()->json([
            'success' => true,
            'promotions' => $applicablePromotions
        ]);
    }
}