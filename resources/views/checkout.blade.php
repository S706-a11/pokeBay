@extends('layouts.app')

@section('title', 'Checkout - PokéBay')

@section('content')
<head>
    @vite('resources/css/checkout.css')
    @vite('resources/js/checkout.js')
</head>
<!-- Checkout Section -->
<div class="container mx-auto p-6 fade-in">
    <div class="bg-mesh-gradient p-8 rounded-2xl shadow-2xl border border-gray-700 max-w-3xl mx-auto slide-in">
        <div class="flex items-center justify-center mb-8">
            <div class="relative">
                <div class="absolute inset-0 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full opacity-75 animate-pulse"></div>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-900 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-yellow-400 ml-3">Order Summary</h2>
        </div>

        @if ($cartItems->count() > 0)
            <ul class="space-y-6">
                @foreach ($cartItems as $index => $item)
                    @php
                        $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$item->pokemon->id}.gif";
                        $imageUrl = $item->pokemon->image;
                        $abilityId = $abilityIds[$item->id] ?? null;
                        $ability = $item->ability;
                        $isDiscounted = isset(session('applied_promotion')['applicable_items']) && in_array($item->id, session('applied_promotion')['applicable_items']);
                    @endphp
                    <li class="order-item flex flex-col md:flex-row items-center bg-gray-800 p-5 rounded-xl shadow-lg border border-gray-700 gap-6 hover-scale"
                        style="animation-delay: {{ $index * 0.1 }}s; animation: slideIn 0.5s ease-out {{ $index * 0.1 }}s both;">
                        <div class="relative overflow-hidden rounded-lg border-2 border-yellow-500">
                            <div class="absolute inset-0 bg-gradient-to-br from-blue-400/20 to-purple-500/20 animate-pulse"></div>
                            <img src="{{ $threeDModelUrl }}" alt="{{ $item->pokemon->name }}"
                                class="pokemon-image w-24 h-24 object-cover rounded-lg p-1 relative z-10 float"
                                onerror="this.onerror=null; this.src='{{ $imageUrl }}';" loading="lazy">
                        </div>

                        <div class="flex-1 space-y-3 text-center md:text-left">
                            <h3 class="text-2xl font-bold text-yellow-400 flex flex-col md:flex-row md:items-center gap-2">
                                {{ ucfirst($item->pokemon->name) }}
                                <span class="text-lg text-green-400 font-medium px-3 py-1 bg-gray-700 rounded-full md:ml-2 inline-block">
                                    ${{ number_format($item->pokemon->price, 2) }} × {{ $item->quantity }}
                                </span>
                            </h3>
                            
                            <div class="flex flex-wrap gap-2 justify-center md:justify-start">
                                @if($item->pokemon->pokeType)
                                    <span class="inline-block px-3 py-1 rounded-full bg-gray-700 text-blue-300 text-xs font-medium">
                                        {{ ucfirst($item->pokemon->pokeType->firstType->name) }}
                                    </span>
                                    @if($item->pokemon->pokeType->secondType)
                                        <span class="inline-block px-3 py-1 rounded-full bg-gray-700 text-purple-300 text-xs font-medium">
                                            {{ ucfirst($item->pokemon->pokeType->secondType->name) }}
                                        </span>
                                    @endif
                                @endif
                                
                                @if($ability)
                                    <span class="inline-block px-3 py-1 rounded-full bg-gray-700 text-yellow-300 text-xs font-medium">
                                        Ability: {{ ucfirst($ability->name) }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <span class="text-xl font-bold bg-gradient-to-r from-green-400 to-green-600 text-gray-900 px-4 py-2 rounded-lg">
                            ${{ number_format($item->pokemon->price * $item->quantity, 2) }}
                        </span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-10 border-t-2 border-gray-700 pt-6">
                <div class="flex justify-between items-center slide-in" style="animation-delay: 0.4s;">
                    <span class="text-xl font-semibold text-white">Subtotal:</span>
                    <span class="text-xl font-bold text-green-400">
                        ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}
                    </span>
                </div>

                @if($isDiscounted)
            <span class="absolute top-2 right-2 bg-green-500 text-gray-900 text-xs font-bold px-2 py-1 rounded-full">
                Discount Applied
            </span>
        @endif
                
             
                <!-- Display Discount Details -->
@if(session('applied_promotion'))
    <div class="flex justify-between items-center mt-2 slide-in" style="animation-delay: 0.5s;">
        <span class="text-xl font-semibold text-white">
            Discount ({{ session('applied_promotion')['code'] }}):
            <span class="text-sm text-gray-400">
                Applied to qualifying items
            </span>
        </span>
        <span class="text-xl font-bold text-red-400">
            -${{ number_format(session('applied_promotion')['discount_amount'], 2) }}
        </span>
    </div>
@endif
                
                
                
                <div class="flex justify-between items-center mt-4 slide-in" style="animation-delay: 0.7s;">
    <span class="text-2xl font-bold text-white">Total:</span>
    <span class="text-2xl font-bold bg-gradient-to-r from-green-400 to-green-600 text-gray-900 px-4 py-2 rounded-lg pulse">
        ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity) - (session('applied_promotion')['discount_amount'] ?? 0), 2) }}
    </span>
</div>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST" class="mt-10 text-center slide-in" style="animation-delay: 0.8s;">
                @csrf
                @foreach ($cartItems as $item)
                    <input type="hidden" name="ability_id[{{ $item->id }}]" value="{{ $abilityIds[$item->id] ?? '' }}">
                @endforeach
                
                <div class="flex flex-col items-center">
                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label for="payment_method" class="block text-gray-300 mb-2">Payment Method</label>
                        <select name="payment_method" id="payment_method" class="w-full p-3 bg-gray-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400">
                            <option value="credit_card">Credit Card</option>
                            <option value="paypal">PayPal</option>
                            <option value="stripe">Stripe</option>
                        </select>
                    </div>

                    <!-- Shipping Address -->
                    <div class="mb-6">
                        <label for="shipping_address" class="block text-gray-300 mb-2">Shipping Address</label>
                        <textarea name="shipping_address" id="shipping_address" rows="3" class="w-full p-3 bg-gray-700 text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400" required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 px-6 rounded-lg hover:bg-yellow-500 transition-all duration-300">
                        Place Order
                    </button>
                </div>
                
                <!-- Terms and Conditions -->
                <p class="text-gray-400 mt-4 text-sm max-w-md">
                    By placing this order, you agree to PokéBay's 
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 underline">Terms of Service</a> and 
                    <a href="#" class="text-yellow-400 hover:text-yellow-300 underline">Privacy Policy</a>.
                </p>
            </form>
        @else
            <div class="text-center fade-in">
                <div class="mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 mx-auto text-gray-500 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <p class="text-3xl font-bold text-yellow-400 mb-4">Nothing to checkout!</p>
                <p class="text-xl text-gray-300 mb-8">Looks like your cart is empty.</p>
                <a href="{{ route('pokemons.index') }}" class="inline-block bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 font-bold px-8 py-4 rounded-xl transition duration-300 transform hover:scale-105">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                        Return to Shop
                    </div>
                </a>
            </div>
        @endif
    </div>
</div>
@endsection