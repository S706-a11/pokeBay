<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pokemon;
use App\Models\CartItem;
use Auth;
use DB;
use PDF;

class OrderController extends Controller
{
    public function createOrder(Request $request)
    {
        // Fetch cart items for the logged-in user
        $cartItems = CartItem::with(['pokemon', 'ability'])
            ->whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })->get();

        // Validate cart items
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        // Calculate total price
        $totalPrice = $cartItems->sum(function ($item) {
            return $item->quantity * $item->pokemon->price;
        });

        // Fetch active promotions
        $promotions = Promotion::where('active', true)
            ->where('starts_at', '<=', now())
            ->where('expires_at', '>=', now())
            ->get();

        $totalDiscount = 0;

        // Apply promotions
        foreach ($promotions as $promotion) {
            // Check if the promotion is applicable (e.g., minimum order amount)
            if ($totalPrice >= $promotion->condition_value) {
                // Calculate discount based on promotion type
                if ($promotion->discount_type === 'percentage') {
                    $discountAmount = ($totalPrice * $promotion->discount_value) / 100;
                } else {
                    $discountAmount = $promotion->discount_value;
                }

                // Add discount to total discount
                $totalDiscount += $discountAmount;

                // Record promotion usage
                DB::table('order_promotions')->insert([
                    'order_id' => null, // Will be updated after order creation
                    'promotion_id' => $promotion->id,
                    'discount_amount' => $discountAmount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Create a new order with the discounted total
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $totalPrice - $totalDiscount,
            'status' => 'pending',
        ]);

        // Update order_id in order_promotions table
        DB::table('order_promotions')
            ->whereNull('order_id')
            ->update(['order_id' => $order->id]);

        // Process each cart item
        foreach ($cartItems as $cartItem) {
            // Get ability_id from request (ensure it's for this cart item)
            $abilityId = $request->input("ability_id.{$cartItem->id}");

            // Debug ability ID
            if (!$abilityId) {
                \Log::error("Ability ID not found for cart item: {$cartItem->id}");
                continue; // Skip this cart item or handle the error
            }

            try {
                // Create OrderItem
                OrderItem::create([
                    'order_id' => $order->id,
                    'pokemon_id' => $cartItem->pokemon_id,
                    'quantity' => $cartItem->quantity,
                    'ability_id' => $abilityId, // Pass ability_id here
                    'price' => $cartItem->pokemon->price,
                ]);
                \Log::info("OrderItem successfully created for Pokemon ID: {$cartItem->pokemon_id}");
            } catch (\Exception $e) {
                \Log::error("Error creating OrderItem: " . $e->getMessage());
            }

            // Update inventory
            $pokemon = Pokemon::find($cartItem->pokemon_id);
            if ($pokemon) {
                $pokemon->quantity_available -= $cartItem->quantity;
                $pokemon->save();
            }

            // Store Pokémon in `user_pokemon`
            $userPokemon = DB::table('user_pokemon')
                ->where('user_id', Auth::id())
                ->where('pokemon_id', $cartItem->pokemon_id)
                ->first();

            if ($userPokemon) {
                // Update quantity if Pokémon already exists
                DB::table('user_pokemon')
                    ->where('id', $userPokemon->id)
                    ->update([
                        'quantity' => $userPokemon->quantity + $cartItem->quantity,
                        'ability_id' => $abilityId, // Update ability_id
                        'updated_at' => now(),
                    ]);
            } else {
                // Insert new Pokémon record with ability
                DB::table('user_pokemon')->insert([
                    'user_id' => Auth::id(),
                    'pokemon_id' => $cartItem->pokemon_id,
                    'ability_id' => $abilityId, // Ensure ability_id is stored
                    'quantity' => $cartItem->quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Clear the cart
        CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', Auth::id());
        })->delete();

        return redirect()->route('checkout.success', ['orderId' => $order->id])
            ->with('success', 'Order placed successfully!');
    }

    public function showOrderSuccess($orderId)
    {
        $order = Order::with('orderItems.pokemon')
            ->where('user_id', auth()->id())
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            return redirect()->route('pokemons.index')->with('error', 'No recent orders found.');
        }

        return view('checkout.success', compact('order'));
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with(['orderItems.pokemon'])
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    public function download($id)
    {
        $order = Order::where('user_id', auth()->id())
            ->with(['orderItems.pokemon'])
            ->findOrFail($id);

        $pdf = PDF::loadView('orders.pdf', compact('order'));

        return $pdf->download('pokebay-receipt-' . $order->id . '.pdf');
    }

}