<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Pokemon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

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

        // Get or create cart
        $cart = Cart::firstOrCreate(['user_id' => $user->id]);

        // Check if item is already in the cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('pokemon_id', $pokemon_id)
            ->where('ability_id', $request->ability_id) // Check for the same abilit
            ->first();

        if ($cartItem) {
            // Increase quantity if already exists
            $cartItem->quantity += 1;
        } else {
            // Create new cart item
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

        if ($request->action == 'increase') {
            $cartItem->quantity += 1;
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

        $cart = Cart::where('user_id', $user->id)->first();

        if (!$cart) {
            return view('cart.index', ['cartItems' => []]);
        }

        $cartItems = CartItem::where('cart_id', $cart->id)->with(['pokemon', 'ability'])->get();

        return view('cart.index', compact('cartItems'));
    }


}
