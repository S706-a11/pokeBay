@extends('layouts.app')

@section('title', 'Your Cart - PokéBay')

@section('page-title', 'Your Cart')

@section('content')

    <!-- Checkout Section -->
    <div class="container mx-auto p-6">
        <div class="bg-gray-800 p-8 rounded-lg shadow-lg border-4 border-black max-w-3xl mx-auto">
            <h2 class="text-3xl font-bold text-yellow-400 mb-6 text-center">Order Summary</h2>

            @if ($cartItems->count() > 0)
                    <ul class="space-y-4">
                        @foreach ($cartItems as $item)
                                    @php
                                        $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$item->pokemon->id}.gif";
                                        $imageUrl = $item->pokemon->image;
                                        $abilityId = $abilityIds[$item->id] ?? null; // Get ability_id from request
                                        $ability = $item->ability; // Get ability from the relationship
                                    @endphp
                                    <li
                                        class="flex flex-col md:flex-row items-center bg-gray-700 p-5 rounded-lg shadow-md border-2 border-gray-600 gap-6">
                                        <img src="{{ $threeDModelUrl }}" alt="{{ $item->pokemon->name }}"
                                            class="w-24 h-24 object-cover rounded-lg p-1 border border-gray-600"
                                            onerror="this.onerror=null; this.src='{{ $imageUrl }}';" loading="lazy">

                                        <div class="flex-1 space-y-2 text-center md:text-left">
                                            <h3 class="text-xl font-bold text-yellow-400">
                                                {{ ucfirst($item->pokemon->name) }}
                                                <span class="text-lg text-green-400 font-semibold">
                                                    (${{ number_format($item->pokemon->price, 2) }})
                                                </span>
                                            </h3>


                                        </div>

                                        <span class="text-lg font-bold text-green-400">
                                            ${{ number_format($item->pokemon->price * $item->quantity, 2) }}
                                        </span>
                                    </li>
                        @endforeach
                    </ul>

                    <p class="text-2xl font-bold text-green-400 mt-6 text-center">
                        Total: ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}
                    </p>

                    <form action="{{ route('checkout.process') }}" method="POST" class="mt-8 text-center">
                        @csrf
                        @foreach ($cartItems as $item)
                            <input type="hidden" name="ability_id[{{ $item->id }}]" value="{{ $abilityIds[$item->id] ?? '' }}">
                        @endforeach
                        <button type="submit"
                            class="bg-gradient-to-r from-green-600 to-blue-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-green-700 hover:to-blue-600 transition-transform transform hover:scale-105">
                            Place Order
                        </button>
                    </form>
            @else
                <div class="text-center">
                    <p class="text-2xl font-bold text-yellow-400">Your cart is empty.</p>
                    <a href="{{ route('pokemons.index') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-105 mt-6 inline-block">
                        <i class="fas fa-shopping-cart"></i> Return to Shop
                    </a>
                </div>
            @endif
        </div>
    </div>

@endsection
