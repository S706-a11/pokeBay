<?php

namespace App\Http\Controllers;

use App\Models\Promotion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PromotionController extends Controller
{
    public function applyPromoToCart(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'promo_code' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid input.',
                'errors' => $validator->errors(),
            ], 400);
        }

        $user = $request->user();
        $code = $request->promo_code;

        // Find the promotion
        $promotion = $this->findValidPromotion($code);

        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promotion code.',
            ], 400);
        }

        // Check if the user has collected this promotion
        if (!$this->hasUserCollectedPromotion($user, $promotion)) {
            return response()->json([
                'success' => false,
                'message' => 'You must collect this promotion code before using it.',
            ], 400);
        }

        // Check if the usage limit has been reached
        if ($this->isPromotionUsageLimitReached($promotion)) {
            return response()->json([
                'success' => false,
                'message' => 'Promotion code usage limit reached.',
            ], 400);
        }

        // Get cart items
        $cartItems = $user->cartItems()->with('pokemon')->get();

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.',
            ], 400);
        }

        // Calculate subtotal
        $subtotal = $cartItems->sum(function ($item) {
            return $item->pokemon->price * $item->quantity;
        });

        // Calculate discount
        $discountAmount = $this->calculateDiscount($promotion, $subtotal);

        // Store the applied promotion in session
        session([
            'applied_promotion' => [
                'id' => $promotion->id,
                'code' => $promotion->code,
                'discount_amount' => $discountAmount,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promotion code applied successfully!',
            'discount_amount' => $discountAmount,
            'new_total' => $subtotal - $discountAmount,
        ]);
    }

    public function collectPromotionCode(Request $request, $code)
    {
        $user = $request->user();

        // Find the promotion
        $promotion = $this->findValidPromotion($code);

        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promotion code.',
            ], 400);
        }

        // Check if the user has already collected this promotion
        $alreadyCollected = $user->promotions()->where('promotion_id', $promotion->id)->exists();

        // Check if already used (based on promotion_usages)
        $alreadyUsed = \DB::table('promotion_usages')
            ->where('user_id', $user->id)
            ->where('promotion_id', $promotion->id)
            ->exists();

        if ($alreadyCollected || $alreadyUsed) {
            return response()->json([
                'success' => false,
                'message' => 'You have already collected or used this promotion code.',
            ], 400);
        }

        // Attach the promotion to the user
        $user->promotions()->attach($promotion->id, [
            'created_at' => now(),
            'updated_at' => now(),
        ]);


        return response()->json([
            'success' => true,
            'message' => 'Promotion code collected successfully.',
        ]);
    }

    public function getApplicablePromotions(Request $request)
    {
        $user = $request->user();

        // Get all collected promotions
        $collectedPromotions = $user->promotions()
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->where(function ($query) {
                $query->where('usage_limit', 0)
                    ->orWhereRaw('times_used < usage_limit');
            })
            ->get();

        return response()->json([
            'success' => true,
            'promotions' => $collectedPromotions,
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

    private function calculateDiscount($promotion, $subtotal)
    {
        if ($promotion->discount_type === 'percentage') {
            return $subtotal * ($promotion->discount_value / 100);
        } else {
            return min($promotion->discount_value, $subtotal);
        }
    }
}