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

    public function viewCart()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in to view your cart.');
        }

        $cart = $this->getUserCart($user);

        if (!$cart) {
            return view('cart.index', ['cartItems' => []]);
        }

        $cartItems = $this->getCartItems($cart);

        // Check and adjust stock quantities
        $stockUpdates = $this->checkAndAdjustStockQuantities($cartItems);

        // Store stock updates in the session
        if (!empty($stockUpdates)) {
            session()->flash('stockUpdates', $stockUpdates);
        }

        // Calculate cart total and discount
        $cartTotal = $this->calculateCartTotal($cartItems);
        $discountAmount = $this->getDiscountAmount($user);

        // Fetch user's collected promo codes
        $collectedPromoCodes = $user->promotions()
            ->where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->get();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
            'discountAmount' => $discountAmount,
            'collectedPromoCodes' => $collectedPromoCodes,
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
            return redirect()->back()->with('error', 'Invalid or expired promotion code.');
        }

        // Check if the user has collected this code
        if (!$user->promotions()->where('promotion_id', $promotion->id)->exists()) {
            return redirect()->back()->with('error', 'You must collect this promotion code before using it.');
        }

        // Calculate the discount
        $cartTotal = $user->cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity);
        $discountAmount = $this->calculateDiscount($promotion, $cartTotal);

        // Store the discount in the session
        session([
            'discount' => [
                'code' => $promotion->code,
                'amount' => $discountAmount,
            ]
        ]);

        return redirect()->back()->with('success', 'Promotion code applied successfully.');
    }

    private function calculateDiscount($promotion, $cartTotal)
    {
        if ($promotion->discount_type === 'percentage') {
            return $cartTotal * ($promotion->discount_value / 100);
        } else {
            return $promotion->discount_value; // Fixed amount
        }
    }
}