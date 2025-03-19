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
        $cartItems = $user->cart->cartItems()->with(['pokemon.pokeType.firstType', 'pokemon.pokeType.secondType', 'ability', 'pokemon.specialPokemon'])->get();

        // Get the subtotal
        $cartTotal = $cartItems->sum(function ($item) {
            return $item->pokemon->price * $item->quantity;
        });

        // Get discount if any promo was applied
        $appliedPromotion = session('applied_promotion');
        $discountAmount = $appliedPromotion['discount_amount'] ?? 0;

        // Get all collected promo codes
        $collectedPromoCodes = collect();

        if ($cartItems->isNotEmpty()) {
            // Get user collected promotions
            $userPromotions = $user->promotions()
                ->where('active', true)
                ->where('starts_at', '<=', now())
                ->where('expires_at', '>=', now())
                ->where(function ($query) {
                    $query->where('usage_limit', 0)
                        ->orWhereRaw('times_used < usage_limit');
                })
                ->with('conditions')
                ->get();

            // Filter promotions applicable to cart items
            foreach ($userPromotions as $promotion) {
                $conditions = $promotion->conditions;

                // If no conditions, the promotion applies to all Pokémon
                if ($conditions->isEmpty()) {
                    $collectedPromoCodes->push($promotion);
                    continue;
                }

                // Check if any Pokémon in cart meets any condition
                $applicable = false;
                foreach ($cartItems as $cartItem) {
                    $pokemon = $cartItem->pokemon;

                    // Check if Pokemon meets any of the conditions
                    foreach ($conditions as $condition) {
                        $conditionType = $condition->condition_type;
                        $conditionValue = $condition->condition_value;

                        if ($conditionType === 'pokemon_type') {
                            // Check if Pokemon has this type
                            $firstTypeName = $pokemon->pokeType->firstType->name ?? null;
                            $secondTypeName = $pokemon->pokeType->secondType->name ?? null;

                            if ($firstTypeName === $conditionValue || $secondTypeName === $conditionValue) {
                                $applicable = true;
                                break 2; // Break both loops
                            }
                        } elseif (in_array($conditionType, ['is_legendary', 'is_mythical', 'is_mega', 'is_gigantamax'])) {
                            // Check special attributes
                            $specialPokemon = $pokemon->specialPokemon;
                            if ($specialPokemon) {
                                $attribute = str_replace('is_', '', $conditionType);
                                if ($specialPokemon->{$attribute} == ($conditionValue === 'true')) {
                                    $applicable = true;
                                    break 2; // Break both loops
                                }
                            }
                        }
                    }
                }

                if ($applicable) {
                    $collectedPromoCodes->push($promotion);
                }
            }
        }

        return view('cart.index', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'discountAmount' => $discountAmount,
            'finalTotal' => $cartTotal - $discountAmount,
            'collectedPromoCodes' => $collectedPromoCodes,
            'appliedPromotion' => $appliedPromotion,
        ]);
    }

    private function calculateCartTotal($cartItems)
    {
        return $cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity);
    }

    private function getDiscountAmount($user)
    {
        $discount = session('discount');
        return $discount['amount'] ?? 0;
    }

    private function getUserCart($user)
    {
        return Cart::where('user_id', $user->id)->first();
    }

    private function getCartItems($cart)
    {
        return CartItem::where('cart_id', $cart->id)->with(['pokemon', 'ability'])->get();
    }

    private function checkAndAdjustStockQuantities($cartItems)
    {
        $pokemonQuantities = $this->groupCartItemsByPokemon($cartItems);
        $stockUpdates = [];
        $cartsNeedUpdating = false;

        foreach ($pokemonQuantities as $pokemonId => $data) {
            $pokemon = $data['pokemon'];
            $totalQuantity = $data['total_quantity'];

            if ($totalQuantity > $pokemon->quantity_available) {
                $cartsNeedUpdating = true;
                $reductionFactor = $pokemon->quantity_available > 0 ?
                    $pokemon->quantity_available / $totalQuantity : 0;

                $stockUpdates[] = "The total quantity of {$pokemon->name} in your cart exceeds available stock. Quantities have been adjusted.";

                $this->adjustCartItemQuantities($cartItems, $pokemonId, $reductionFactor);
            }
        }

        if ($cartsNeedUpdating) {
            $cartItems = $this->getCartItems($cartItems->first()->cart);
        }

        return $stockUpdates;
    }

    private function groupCartItemsByPokemon($cartItems)
    {
        $pokemonQuantities = [];

        foreach ($cartItems as $item) {
            $pokemonId = $item->pokemon_id;
            if (!isset($pokemonQuantities[$pokemonId])) {
                $pokemonQuantities[$pokemonId] = [
                    'pokemon' => $item->pokemon,
                    'total_quantity' => 0
                ];
            }
            $pokemonQuantities[$pokemonId]['total_quantity'] += $item->quantity;
        }

        return $pokemonQuantities;
    }

    private function adjustCartItemQuantities($cartItems, $pokemonId, $reductionFactor)
    {
        foreach ($cartItems as $item) {
            if ($item->pokemon_id == $pokemonId) {
                $newQuantity = floor($item->quantity * $reductionFactor);
                if ($newQuantity > 0) {
                    $item->quantity = $newQuantity;
                    $item->save();
                } else {
                    $item->delete();
                }
            }
        }
    }

    public function applyPromo(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|string',
        ]);

        $promoCode = $request->input('promo_code');
        $user = $request->user();

        // Find the promotion code
        $promotion = Promotion::where('code', $promoCode)
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->first();

        if (!$promotion) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired promotion code.'
            ], 400);
        }

        // Check if the user has collected this code
        if (!$user->promotions()->where('promotion_id', $promotion->id)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'You must collect this promotion code before using it.'
            ], 400);
        }

        // Get cart items
        $cartItems = $user->cart->cartItems;
        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty.'
            ], 400);
        }

        // Get conditions for this promotion
        $conditions = $promotion->conditions;

        // Calculate the discount based on applicable items
        $discountAmount = 0;
        $applicableItemsValue = 0;
        $applicableItems = [];

        foreach ($cartItems as $cartItem) {
            // Check if this item meets promotion conditions
            if ($conditions->isEmpty() || $this->pokemonMeetsConditions($cartItem->pokemon, $conditions)) {
                $itemValue = $cartItem->pokemon->price * $cartItem->quantity;
                $applicableItemsValue += $itemValue;
                $applicableItems[] = $cartItem->id;
            }
        }

        // If no items are applicable for this promotion
        if ($applicableItemsValue == 0) {
            return response()->json([
                'success' => false,
                'message' => 'None of the Pokémon in your cart qualify for this promotion.'
            ], 400);
        }

        // Calculate the discount for applicable items only
        $discountAmount = $this->calculateDiscount($promotion, $applicableItemsValue);

        // Get cart total (all items)
        $cartTotal = $cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity);

        // Store the applied promotion in session with details about applicable items
        session([
            'applied_promotion' => [
                'id' => $promotion->id,
                'code' => $promotion->code,
                'discount_amount' => $discountAmount,
                'applicable_items' => $applicableItems
            ]
        ]);

        // Return success response with JSON
        return response()->json([
            'success' => true,
            'message' => 'Promotion code applied successfully!',
            'discount_amount' => $discountAmount,
            'applicable_items' => $applicableItems,
            'new_total' => $cartTotal - $discountAmount
        ]);
    }

    private function pokemonMeetsConditions($pokemon, $conditions)
    {
        foreach ($conditions as $condition) {
            switch ($condition->condition_type) {
                case 'pokemon_type':
                    // Check if Pokémon has the specified type
                    $pokemonTypes = [];
                    if ($pokemon->pokeType && $pokemon->pokeType->firstType) {
                        $pokemonTypes[] = strtolower($pokemon->pokeType->firstType->name);
                    }
                    if ($pokemon->pokeType && $pokemon->pokeType->secondType) {
                        $pokemonTypes[] = strtolower($pokemon->pokeType->secondType->name);
                    }
                    if (in_array(strtolower($condition->condition_value), $pokemonTypes)) {
                        return true;
                    }
                    break;

                case 'ability':
                    // Check if Pokémon has the specified ability
                    if ($pokemon->abilities()->where('name', $condition->condition_value)->exists()) {
                        return true;
                    }
                    break;

                case 'is_legendary':
                case 'is_mythical':
                case 'is_mega':
                case 'is_gigantamax':
                    // Check special attributes
                    $attribute = str_replace('is_', '', $condition->condition_type);
                    if ($pokemon->specialPokemon && $pokemon->specialPokemon->{$attribute} == ($condition->condition_value === 'true')) {
                        return true;
                    }
                    break;
            }
        }

        return false;
    }

    private function calculateDiscount($promotion, $applicableTotal)
    {
        if ($promotion->discount_type === 'percentage') {
            return $applicableTotal * ($promotion->discount_value / 100);
        } else {
            return min($promotion->discount_value, $applicableTotal); // Ensure discount doesn't exceed applicable total
        }
    }
}