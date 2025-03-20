@extends('layouts.app')

@section('title', 'Your Cart - PokéBay')

@section('page-title', 'Your Cart')

@section('content')

    <head>
        @vite('resources/css/cart.css')
        @vite('resources/js/cart.js')
        @vite('resources/js/cart_promotion.js')

    </head>
    <div class="container mx-auto p-6 fade-in">
        @if ($cartItems->count() > 0)
            <div class="container mx-auto p-6 flex flex-col md:flex-row gap-8">
                <!-- Cart Section -->
                <div
                    class="flex-1 bg-gradient-to-br from-gray-700 to-gray-900 p-6 rounded-2xl shadow-xl border border-gray-600 slide-in">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Your Pokémon
                    </h2>
                    <ul class="space-y-4">
                        @foreach ($cartItems as $index => $item)
                            <li class="cart-item flex items-center justify-between p-4 rounded-xl shadow-md border border-gray-600 bg-gradient-to-r from-gray-800 to-gray-700 hover-scale"
                                style="animation-delay: {{ $index * 0.1 }}s; animation: slideIn 0.5s ease-out {{ $index * 0.1 }}s both;">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <div
                                            class="absolute inset-0 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full opacity-75 animate-pulse">
                                        </div>
                                        <img src="{{ $item->pokemon->image }}" alt="{{ $item->pokemon->name }}"
                                            class="w-16 h-16 rounded-full relative z-10 border-2 border-yellow-400">
                                    </div>
                                    <div>
                                        <span class="text-xl font-bold text-white">{{ ucfirst($item->pokemon->name) }}
                                            <span
                                                class="ml-2 px-2 py-1 bg-gray-600 text-yellow-400 text-sm font-semibold rounded-full">x{{ $item->quantity }}</span>
                                        </span>
                                        <p class="text-sm text-gray-300 mt-1">
                                            <span class="inline-block px-2 py-0.5 rounded-full bg-gray-600 text-white text-xs mr-1">
                                                {{ ucfirst($item->pokemon->pokeType->firstType->name) }}
                                            </span>
                                            @if($item->pokemon->pokeType->secondType)
                                                <span class="inline-block px-2 py-0.5 rounded-full bg-gray-600 text-white text-xs">
                                                    {{ ucfirst($item->pokemon->pokeType->secondType->name) }}
                                                </span>
                                            @endif
                                        </p>
                                        <p class="text-sm text-gray-300 mt-1">
                                            <span class="font-semibold text-yellow-400">Ability:</span>
                                            {{ ucfirst($item->ability->name) }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    class="text-xl font-bold text-green-400">${{ number_format($item->pokemon->price * $item->quantity, 2) }}</span>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="remove-btn w-8 h-8 flex items-center justify-center text-red-400 bg-gray-800 rounded-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                            fill="currentColor">
                                            <path fill-rule="evenodd"
                                                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Order Summary Section -->
                <div class="w-full md:w-1/3 bg-gradient-to-br from-gray-700 to-gray-900 p-6 rounded-2xl shadow-xl border border-gray-600 slide-in"
                    style="animation-delay: 0.2s;">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-6 flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Order Summary
                    </h2>
                    <div class="flex justify-between text-lg font-semibold text-white mb-3">
                        <span>Total Items:</span>
                        <span class="bg-gray-800 px-3 py-1 rounded-lg">{{ $cartItems->sum('quantity') }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-semibold text-white">
                        <span>Subtotal:</span>
                        <span class="bg-gray-800 px-3 py-1 rounded-lg">
                            ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}
                        </span>
                    </div>
                    <hr class="my-6 border-gray-600">


                    <!-- Promo Code Form -->
                    <form id="apply-promo-form" action="{{ route('cart.apply-promo') }}" method="POST">
                        @csrf
                        <input type="hidden" name="promo_code" id="promo_code_input">
                        <div class="group hover-scale">
                            <label for="promo" class="block text-sm font-medium text-gray-300 mb-2">Have a promo code?</label>

                            <!-- Promo Code Popup Trigger Button -->
                            <button id="promo-code-popup-trigger" type="button"
                                class="bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 font-bold px-4 py-2 rounded-lg transition duration-300 transform hover:scale-105">
                                Use Collected Promo Code
                            </button>

                            <div class="mt-4">
                                <span class="text-white">Applied Promo Code: </span>
                                <div class="flex items-center">
                                    <span id="applied-promo"
                                        class="bg-yellow-400 text-gray-900 font-bold px-3 py-1 rounded-lg {{ isset($appliedPromotion) ? '' : 'hidden' }}">
                                        {{ $appliedPromotion['code'] ?? '' }}
                                    </span>
                                    <button id="remove-promo" type="button"
                                        class="ml-2 bg-gradient-to-r from-red-500 to-red-700 hover:from-red-600 hover:to-red-800 text-white px-3 py-1 rounded-lg transition duration-300 transform hover:scale-105 {{ isset($appliedPromotion) ? '' : 'hidden' }}">
                                        Remove
                                    </button>
                                </div>
                            </div>

                            <!-- Promo Code Popup -->
                            <div id="promo-code-popup"
                                class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 transition-opacity duration-300 ease-in-out opacity-0 scale-95 flex items-center justify-center p-4">
                                <div
                                    class="bg-gradient-to-br from-gray-800 to-gray-900 p-6 rounded-2xl shadow-xl w-full max-w-md mx-auto transform transition-transform duration-300">
                                    <h2 class="text-2xl font-bold text-yellow-400 mb-6 text-center">Select a Promo Code</h2>

                                    <div class="max-h-64 overflow-y-auto">
                                        <ul class="space-y-4">
                                            @foreach ($collectedPromoCodes as $promo)
                                                <li
                                                    class="flex items-center justify-between p-4 rounded-xl shadow-md border border-gray-600 bg-gradient-to-r from-gray-700 to-gray-800 hover:from-gray-600 hover:to-gray-700 transition duration-300">
                                                    <div>
                                                        <span class="text-lg font-bold text-white">{{ $promo->code }}</span>
                                                        @if($promo->discount_type == 'percentage')
                                                            <p class="text-sm text-gray-300">{{ $promo->discount_value }}% off</p>
                                                        @else
                                                            <p class="text-sm text-gray-300">
                                                                ${{ number_format($promo->discount_value, 2) }} off</p>
                                                        @endif
                                                        <p class="text-xs text-gray-400">Expires:
                                                            {{ \Carbon\Carbon::parse($promo->expires_at)->format('M d, Y') }}
                                                        </p>
                                                    </div>
                                                    <button type="button"
                                                        class="select-promo-code bg-gradient-to-r from-green-400 to-green-600 hover:from-green-500 hover:to-green-700 text-gray-900 font-bold px-4 py-2 rounded-lg transition duration-300 transform hover:scale-105"
                                                        data-promo-code="{{ $promo->code }}">
                                                        Use
                                                    </button>
                                                </li>
                                            @endforeach
                                            @if(count($collectedPromoCodes) == 0)
                                                <li class="p-4 text-center text-gray-300">
                                                    No promo codes available
                                                </li>
                                            @endif
                                        </ul>
                                    </div>

                                    <!-- Close Button -->
                                    <button type="button" id="close-promo-code-popup"
                                        class="mt-6 w-full bg-gradient-to-r from-red-500 to-red-700 hover:from-red-600 hover:to-red-800 text-white p-3 rounded-lg font-bold transition duration-300 transform hover:scale-105">
                                        Close
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>


                    <hr class="my-6 border-gray-600">

                    <!-- Display Discount and Total -->
                    <div class="flex justify-between text-lg font-semibold text-white mb-3">
                        <span>Discount:</span>
                        <span class="bg-gray-800 px-3 py-1 rounded-lg" id="discount-amount">
                            -${{ number_format($discountAmount ?? 0, 2) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-white">Total:</span>
                        <span
                            class="text-2xl font-bold bg-gradient-to-r from-green-400 to-green-600 text-gray-900 px-4 py-2 rounded-lg pulse"
                            id="total-amount">
                            ${{ number_format($cartTotal - ($discountAmount ?? 0), 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Proceed Button -->
            <div class="container mx-auto mt-8 text-center slide-in" style="animation-delay: 0.4s;">
                <form action="{{ route('checkout.index') }}" method="GET">
                    @foreach ($cartItems as $item)
                        <input type="hidden" name="ability_id[{{ $item->id }}]" value="{{ $item->ability_id }}">
                    @endforeach
                    <button type="submit"
                        class="w-full md:w-2/3 lg:w-1/2 bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 text-xl font-bold p-4 rounded-xl shadow-lg transition duration-300 transform hover:scale-105 hover:shadow-xl">
                        <div class="flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                            Proceed to Checkout
                        </div>
                    </button>
                </form>
            </div>

        @else
            <div class="text-center fade-in">
                <div class="mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-gray-500 animate-bounce" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-yellow-400 mb-4">Your Pokéball is empty!</p>
                <p class="text-xl text-gray-300 mb-8">Time to catch some Pokémon for your collection.</p>
                <a href="{{ route('pokemons.index') }}"
                    class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 font-bold px-8 py-4 rounded-xl transition duration-300 transform hover:scale-105">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                        Browse Pokémon
                    </div>
                </a>
            </div>
        @endif
    </div>
@endsection