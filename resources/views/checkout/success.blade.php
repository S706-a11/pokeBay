@extends('layouts.app')

@section('title', 'Checkout - PokéBay')

@section('content')
    <!-- Order Confirmation -->
    <div class="container mx-auto text-center p-6">
        <h2 class="text-2xl font-bold text-green-400">Your order has been placed successfully!</h2>

        <div class="bg-gray-700 shadow-lg rounded-lg p-6 mt-6 border-2 border-gray-600">
            <h3 class="text-xl font-semibold text-yellow-400">Order Details</h3>
            <p class="text-gray-300">Order ID: {{ $order->id }}</p>
            <p class="text-gray-300">Order Date: {{ $order->created_at->format('d M Y, h:i A') }}</p>

            <table class="w-full mt-4 border-collapse border border-gray-500">
                <thead>
                    <tr class="bg-gray-600 text-yellow-300">
                        <th class="p-2 border">Pokémon</th>
                        <th class="p-2 border">Price</th>
                        <th class="p-2 border">Quantity</th>
                        <th class="p-2 border">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderItems as $item)
                        <tr class="border bg-gray-800 text-white">
                            <td class="p-2 border">{{ $item->pokemon->name ?? 'N/A' }}</td>
                            <td class="p-2 border">${{ number_format($item->price, 2) }}</td>
                            <td class="p-2 border">{{ $item->quantity }}</td>
                            <td class="p-2 border font-bold text-green-400">
                                ${{ number_format($item->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="text-lg font-bold mt-4">Grand Total:
                <span class="text-green-500">${{ number_format($order->total_price, 2) }}</span>
            </p>
        </div>

        <a href="{{ route('pokemons.index') }}"
            class="mt-6 inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-purple-500 text-white text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-105">
            <i class="fas fa-arrow-left"></i> Back to Pokémon List
        </a>
    </div>

@endsection