<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Pokemon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Promotion;

class CartController extends Controller
{
    public function addToCart(Request $request, $pokemon_id)
    {
        $user = Auth::user();

        // Ensure user is logged in
        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in to add items to cart.');
        }

        // Validate the request
        $request->validate([
            'ability_id' => 'required|exists:abilities,id', // Ensure the ability exists
        ]);

        // Check Pokemon availability
        $pokemon = Pokemon::findOrFail($pokemon_id);

        // Calculate the total quantity of this Pokémon in cart across all ability variations
        $totalInCart = CartItem::whereHas('cart', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->where('pokemon_id', $pokemon_id)
            ->sum('quantity');

        // Check if adding one more would exceed available stock
        if ($totalInCart + 1 > $pokemon->quantity_available) {
            return redirect()->back()->with('error', 'Cannot add more of this Pokémon. Only ' . $pokemon->quantity_available . ' available in stock.');
        }

        // Get or create cart
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // Check if item with the same ability is already in the cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('pokemon_id', $pokemon_id)
            ->where('ability_id', $request->ability_id)
            ->first();

        if ($cartItem) {
            // Increase quantity if already exists with the same ability
            $cartItem->quantity += 1;
        } else {
            // Create new cart item for this ability
            $cartItem = new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->pokemon_id = $pokemon_id;
            $cartItem->ability_id = $request->ability_id;
            $cartItem->quantity = 1;
        }

        $cartItem->save();

        return redirect()->back()->with('success', 'Pokémon added to cart!');
    }

    public function removeFromCart(Request $request, $id)
    {
        $cartItem = CartItem::find($id);

        if ($cartItem) {
            $cartItem->delete();
        }

        return redirect()->back()->with('success', 'Pokémon removed from cart!');
    }

    public function updateCart(Request $request, $id)
    {
        $cartItem = CartItem::find($id);

        if (!$cartItem) {
            return back()->with('error', 'Cart item not found.');
        }

        // Get the Pokemon to check stock
        $pokemon = Pokemon::findOrFail($cartItem->pokemon_id);

        // Calculate total quantity of this Pokémon in cart across all abilities EXCEPT this cart item
        $otherQuantityInCart = CartItem::whereHas('cart', function ($query) use ($cartItem) {
            $query->where('user_id', Auth::id());
        })
            ->where('pokemon_id', $cartItem->pokemon_id)
            ->where('id', '!=', $cartItem->id)
            ->sum('quantity');

        if ($request->action == 'increase') {
            // Check if increasing would exceed available stock
            $newQuantity = $cartItem->quantity + 1;
            $totalQuantity = $otherQuantityInCart + $newQuantity;

            if ($totalQuantity > $pokemon->quantity_available) {
                return back()->with('error', 'Cannot add more of this Pokémon. Only ' .
                    $pokemon->quantity_available . ' total available in stock, and you have ' .
                    $otherQuantityInCart . ' of this Pokémon with different abilities in your cart.');
            }

            $cartItem->quantity = $newQuantity;
        } else {
            $cartItem->quantity = max(1, $cartItem->quantity - 1);
        }

        $cartItem->save();

        return back()->with('success', 'Cart updated.');
    }


    public function index(Request $request)
    {
        $user = $request->user();

        // Fetch cart items
        $cartItems = $user->cart->cartItems()->with(['pokemon.pokeType.firstType', 'pokemon.pokeType.secondType', 'ability', 'pokemon.specialPokemon'])->get();

        // Calculate cart total
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->pokemon->price * $item->quantity;
        });

        // Get applied promotion from session
        $appliedPromotion = session('applied_promotion');
        $discountAmount = 0;

        // Recalculate discount if a promo code is applied
        if ($appliedPromotion) {
            $promotion = Promotion::find($appliedPromotion['id']);
            if ($promotion) {
                $discountAmount = $this->calculateDiscount($promotion, $cartTotal);
                // Update the session with the new discount amount
                session([
                    'applied_promotion' => [
                        'id' => $promotion->id,
                        'code' => $promotion->code,
                        'discount_amount' => $discountAmount,
                        'discount_type' => $promotion->discount_type,
                        'discount_value' => $promotion->discount_value,
                    ],
                ]);
            } else {
                // If the promotion is no longer valid, clear it from the session
                session()->forget('applied_promotion');
            }
        }

        // Fetch all collected promotions (no conditions)
        $collectedPromoCodes = $user->promotions()
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->get();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'discountAmount' => $discountAmount,
            'finalTotal' => $cartTotal - $discountAmount,
            'collectedPromoCodes' => $collectedPromoCodes,
            'appliedPromotion' => $appliedPromotion,
        ]);
    }

    public function applyPromo(Request $request)
    {

        $user = $request->user();
        // Check if this is a removal request
        if ($request->has('remove_promo')) {
            session()->forget('applied_promotion');
            return response()->json([
                'success' => true,
                'message' => 'Promotion code removed successfully',
                'discount_amount' => 0,
                'new_total' => $this->calculateCartTotal($request->user()->cart->cartItems),
            ]);
        }

        // Validate promo code
        $request->validate([
            'promo_code' => 'required|string',
        ]);

        $promoCode = $request->input('promo_code');
        $user = $request->user();

        // Find the promotion in user_promotions
        $promotion = $user->promotions()
            ->where('code', $promoCode)
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->first();

        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promotion code.',
            ], 400);
        }

        session()->forget('applied_promotion');

        // Calculate discount
        $cartTotal = $this->calculateCartTotal($user->cart->cartItems);
        $discountAmount = $this->calculateDiscount($promotion, $cartTotal);

        // Store applied promotion in session
        session([
            'applied_promotion' => [
                'id' => $promotion->id,
                'code' => $promotion->code,
                'discount_amount' => $discountAmount,
                'discount_type' => $promotion->discount_type,
                'discount_value' => $promotion->discount_value,
            ],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Promotion code applied successfully!',
            'discount_amount' => $discountAmount,
            'new_total' => $cartTotal - $discountAmount,
            'discount_type' => $promotion->discount_type,
            'discount_value' => $promotion->discount_value,
        ]);
    }

    private function calculateDiscount($promotion, $cartTotal)
    {
        if ($promotion->discount_type === 'percentage') {
            // Calculate percentage discount
            $discountAmount = $cartTotal * ($promotion->discount_value / 100);
            return round($discountAmount, 2); // Round to 2 decimal places
        } else { // fixed_amount
            // For fixed amounts, ensure discount doesn't exceed cart total
            return min($promotion->discount_value, $cartTotal);
        }
    }

    private function calculateCartTotal($cartItems)
    {
        return $cartItems->sum(function ($item) {
            return $item->pokemon->price * $item->quantity;
        });
    }

    public function clearPromo(Request $request)
    {
        // Check if the request is to clear the promo code
        if ($request->input('clear_promo')) {
            // Remove the applied promotion from the session
            session()->forget('applied_promotion');

            return response()->json([
                'success' => true,
                'message' => 'Promo code cleared successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid request.'
        ], 400);
    }
}