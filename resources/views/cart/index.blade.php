@extends('layouts.app')

@section('title', 'Your Cart - PokéBay')

@section('page-title', 'Your Cart')

@section('content')
    <div class="container mx-auto p-6">
        @if ($cartItems->count() > 0)
            <div class="container mx-auto p-6 flex flex-col md:flex-row gap-6">
                <!-- Cart Section -->
                <div class="flex-1 bg-gray-500 p-6 rounded-lg shadow-lg border-2 border-gray-600">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Cart</h2>
                    <ul class="space-y-4">
                        @foreach ($cartItems as $item)
                            <li
                                class="flex items-center justify-between p-3 rounded-lg shadow-md border border-gray-300 bg-gray-300">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $item->pokemon->image }}" alt="{{ $item->pokemon->name }}"
                                        class="w-10 h-10 rounded-lg">
                                    <div>
                                        <span class="text-lg font-semibold text-gray-900">{{ ucfirst($item->pokemon->name) }}
                                            x{{ $item->quantity }}</span>
                                        <p class="text-sm text-gray-600">Type:
                                            {{ ucfirst($item->pokemon->pokeType->firstType->name) }}{{ $item->pokemon->pokeType->secondType ? ', ' . ucfirst($item->pokemon->pokeType->secondType->name) : '' }}
                                        </p>
                                        <p class="text-sm text-gray-600">Ability: {{ ucfirst($item->ability->name) }}</p>
                                    </div>
                                </div>
                                <span class="text-gray-700">${{ number_format($item->pokemon->price * $item->quantity, 2) }}</span>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-red-600 font-bold text-xl">&times;</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Order Summary Section -->
                <div class="w-full md:w-1/3 bg-gray-500 p-6 rounded-lg shadow-lg border-2 border-gray-600">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Order Summary</h2>
                    <div class="flex justify-between text-lg font-semibold">
                        <span>Total Items: {{ $cartItems->sum('quantity') }}</span>
                        <span>${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}</span>
                    </div>
                    <hr class="my-4 border-gray-500">
                    <div>
                        <input type="text" placeholder="Promotion code" class="w-full p-2 border border-gray-500 rounded-lg">
                        <button class="w-full bg-red-500 text-white mt-2 p-2 rounded-lg font-bold">Apply</button>
                    </div>
                    <hr class="my-4 border-gray-500">
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total:</span>
                        <span class="text-green-400">
                            ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Proceed Button -->
            <div class="container mx-auto mt-6 text-center">
                <form action="{{ route('checkout') }}" method="GET">
                    @foreach ($cartItems as $item)
                        <input type="hidden" name="ability_id[{{ $item->id }}]" value="{{ $item->ability_id }}">
                    @endforeach
                    <button type="submit"
                        class="w-full bg-gray-700 text-white text-lg font-bold p-4 rounded-lg shadow-md">Proceed</button>
                </form>
            </div>

        @else
            <div class="text-center">
                <p class="text-2xl font-bold text-yellow-400">Your cart is empty.</p>
            </div>
        @endif
    </div>
@endsection