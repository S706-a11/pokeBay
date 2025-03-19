<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItem;
use Auth;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        // Fetch cart items for the logged-in user with the associated Pokémon and ability data
        $cartItems = CartItem::with(['pokemon', 'ability'])
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })->get();

        // Pass ability IDs from the request to the view
        $abilityIds = $request->input('ability_id', []);

        return view('checkout.index', compact('cartItems', 'abilityIds'));
    }

    public function processCheckout(Request $request)
    {
        // Delegate order creation to OrderController
        return app(OrderController::class)->createOrder($request);
    }
}