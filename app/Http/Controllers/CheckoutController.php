<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        // Fetch cart items for the logged-in user with the associated Pokémon data
        $cartItems = CartItem::with('pokemon')
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->get();

        // Pass cart items to the view
        return view('checkout', compact('cartItems'));
    }

    public function processCheckout(Request $request)
    {
        // Fetch cart items for the logged-in user
        $cartItems = CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', Auth::id());
        })->get();

        // Process the checkout (e.g., create an order, clear the cart, etc.)
        // Example: Clear the cart after checkout
        CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', Auth::id());
        })->delete();

        return redirect()->route('checkout.success')->with('success', 'Order placed successfully!');
    }

    public function success()
    {
        return view('checkout.success');
    }
}