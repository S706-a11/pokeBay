<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pokemon;
use App\Models\CartItem;
use App\Models\Promotion;
use Auth;
use DB;
use PDF;

class OrderController extends Controller
{

    public function createOrder(Request $request)
    {
        DB::beginTransaction();

        try {
            // Fetch cart items
            $cartItems = CartItem::with(['pokemon', 'ability'])
                ->whereHas('cart', function ($query) {
                    $query->where('user_id', Auth::id());
                })->get();

            // Validate cart items
            if ($cartItems->isEmpty()) {
                return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
            }

            // Calculate total price
            $totalPrice = $cartItems->sum(fn($item) => $item->quantity * $item->pokemon->price);

            // Get applied promo from session
            $appliedPromotion = session('applied_promotion');
            $totalDiscount = 0;

            if ($appliedPromotion) {
                $promotion = Promotion::where('id', $appliedPromotion['id'])
                    ->where('active', true)
                    ->where('starts_at', '<=', now())
                    ->where('expires_at', '>=', now())
                    ->first();

                if ($promotion) {
                    // Ensure user has not exceeded usage limit
                    $usageCount = DB::table('promotion_usages')
                        ->where('user_id', Auth::id())
                        ->where('promotion_id', $promotion->id)
                        ->count();

                    if ($usageCount === 0 && ($promotion->usage_limit == 0 || $promotion->times_used < $promotion->usage_limit)) {
                        $discountAmount = ($promotion->discount_type === 'percentage')
                            ? ($totalPrice * $promotion->discount_value) / 100
                            : $promotion->discount_value;

                        $totalDiscount = $discountAmount;
                    }
                }
            }

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total_price' => $totalPrice - $totalDiscount,
                'status' => 'pending',
            ]);

            // Record promotion usage and delete from user_pokemon
            if ($appliedPromotion && isset($promotion)) {
                DB::table('promotion_usages')->insert([
                    'order_id' => $order->id,
                    'promotion_id' => $promotion->id,
                    'user_id' => Auth::id(),
                    'discount_amount' => $totalDiscount,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('promotions')
                    ->where('id', $promotion->id)
                    ->increment('times_used');

                // Delete the promo from user_promotions
                DB::table('user_promotions')
                    ->where('user_id', Auth::id())
                    ->where('promotion_id', $promotion->id)
                    ->delete();
            }

            // Process cart items
            foreach ($cartItems as $cartItem) {
                $abilityId = $request->input("ability_id.{$cartItem->id}");

                if (!$abilityId) {
                    throw new \Exception("Ability ID not found for cart item: {$cartItem->id}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'pokemon_id' => $cartItem->pokemon_id,
                    'quantity' => $cartItem->quantity,
                    'ability_id' => $abilityId,
                    'price' => $cartItem->pokemon->price,
                ]);

                // Update inventory
                Pokemon::where('id', $cartItem->pokemon_id)
                    ->decrement('quantity_available', $cartItem->quantity);

                // Update or insert into user_pokemon
                $userPokemon = DB::table('user_pokemon')
                    ->where('user_id', Auth::id())
                    ->where('pokemon_id', $cartItem->pokemon_id)
                    ->first();

                if ($userPokemon) {
                    DB::table('user_pokemon')
                        ->where('id', $userPokemon->id)
                        ->update([
                            'quantity' => $userPokemon->quantity + $cartItem->quantity,
                            'ability_id' => $abilityId,
                            'updated_at' => now(),
                        ]);
                } else {
                    DB::table('user_pokemon')->insert([
                        'user_id' => Auth::id(),
                        'pokemon_id' => $cartItem->pokemon_id,
                        'ability_id' => $abilityId,
                        'quantity' => $cartItem->quantity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            // Clear the cart
            CartItem::whereHas('cart', fn($query) => $query->where('user_id', Auth::id()))->delete();

            // Clear applied promo from session
            session()->forget('applied_promotion');

            DB::commit();

            return redirect()->route('checkout.success', ['orderId' => $order->id])
                ->with('success', 'Order placed successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error("Order creation failed: " . $e->getMessage());
            return redirect()->route('cart.index')->with('error', 'Failed to place order. Please try again.');
        }
    }


    public function showOrderSuccess($orderId)
    {
        $order = Order::with(['orderItems.pokemon'])
            ->where('user_id', auth()->id())
            ->where('id', $orderId)
            ->first();

        if (!$order) {
            return redirect()->route('pokemons.index')->with('error', 'No recent orders found.');
        }

        // Calculate subtotal
        $order->subtotal = $order->orderItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Fetch applied promotion and discount (if exists)
        $promotionUsage = DB::table('promotion_usages')
            ->where('order_id', $order->id)
            ->first();

        $order->discount = $promotionUsage ? $promotionUsage->discount_amount : 0;
        $order->promotion_code = $promotionUsage ? Promotion::find($promotionUsage->promotion_id)->code ?? null : null;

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

        // Calculate subtotal
        $order->subtotal = $order->orderItems->sum(function ($item) {
            return $item->price * $item->quantity;
        });

        // Fetch applied promotion and discount (if exists)
        $promotionUsage = DB::table('promotion_usages')
            ->where('order_id', $order->id)
            ->first();

        $order->discount = $promotionUsage ? $promotionUsage->discount_amount : 0;
        $order->promotion_code = $promotionUsage ? Promotion::find($promotionUsage->promotion_id)->code ?? null : null;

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