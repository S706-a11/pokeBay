<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - PokéBay</title>
    @vite('resources/css/app.css')
    @vite('resources/js/typeColors.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="bg-gradient-to-r from-yellow-300 to-orange-500 font-comic text-black">
    <!-- Notification Section -->
    @if (session('success'))
        <div
            class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in-out z-10">
            {{ session('success') }}
        </div>
    @endif

    <!-- Header -->
    <header class="bg-gradient-to-r from-red-700 to-yellow-500 p-5 border-b-4 border-black shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('cart.index') }}"
                class="bg-gradient-to-r from-yellow-500 to-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-600 hover:to-red-700 transition-transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Cart
            </a>
            <h1 class="text-5xl text-white font-bold drop-shadow-lg">Checkout</h1>
            <div>
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-gradient-to-r from-yellow-500 to-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-600 hover:to-red-700 transition-transform hover:scale-105">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform hover:scale-105">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Checkout Form -->
    <main class="container mx-auto p-6">
        <div
            class="bg-white p-8 rounded-lg shadow-2xl border-4 border-black transform transition-transform hover:scale-105">
            <h2 class="text-3xl font-bold text-red-600 mb-6">Order Summary</h2>

            @if ($cartItems->count() > 0)
                    <ul class="space-y-4">
                        @foreach ($cartItems as $item)
                                    @php
                                        $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$item->pokemon->id}.gif";
                                        $imageUrl = $item->pokemon->image;
                                    @endphp
                                    <li
                                        class="flex flex-col md:flex-row items-center bg-gray-100 p-4 rounded-lg shadow-md gap-4 border-2 border-black">
                                        <!-- Pokémon Image -->
                                        <img src="{{ $threeDModelUrl }}" alt="{{ $item->pokemon->name }}"
                                            class="w-16 h-16 object-cover rounded-lg p-1"
                                            onerror="this.onerror=null; this.src='{{ $imageUrl }}';" loading="lazy">

                                        <!-- Pokémon Details -->
                                        <div class="flex-1 text-center md:text-left">
                                            <h3 class="text-lg font-semibold">{{ ucfirst($item->pokemon->name) }}</h3>
                                            <div class="flex flex-wrap justify-center md:justify-start gap-2 mt-2">
                                                <p class="text-sm font-bold text-red-600">Types:</p>
                                                @if ($item->pokemon->pokeType->firstType)
                                                    <span class="pokemon-type px-4 py-1 rounded-full text-white font-semibold"
                                                        data-type="{{ strtolower($item->pokemon->pokeType->firstType->name) }}">
                                                        {{ ucfirst($item->pokemon->pokeType->firstType->name) }}
                                                    </span>
                                                @endif
                                                @if ($item->pokemon->pokeType->secondType)
                                                    <span class="pokemon-type px-4 py-1 rounded-full text-white font-semibold"
                                                        data-type="{{ strtolower($item->pokemon->pokeType->secondType->name) }}">
                                                        {{ ucfirst($item->pokemon->pokeType->secondType->name) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div class="flex items-center justify-center md:justify-start gap-2 mt-2">
                                                <p class="text-sm font-bold text-red-600">Ability:</p>
                                                <span class="bg-black text-white px-4 py-1 rounded-full text-sm font-semibold">
                                                    {{ $item->ability->name }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Price -->
                                        <span class="text-lg font-bold text-green-700">
                                            ${{ number_format($item->pokemon->price * $item->quantity, 2) }}
                                        </span>

                                        <!-- Hidden Input for Ability -->
                                        <input type="hidden" name="ability_id[{{ $item->id }}]" value="{{ $item->ability->id }}">
                                    </li>
                        @endforeach

                    </ul>
                    <p class="text-2xl font-bold text-green-700 mt-6">Total:
                        ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}</p>
                    <form action="{{ route('checkout.process') }}" method="POST" class="mt-8">
                        @csrf
                        @foreach ($cartItems as $item)
                            <input type="hidden" name="ability_id[{{ $item->id }}]" value="{{ $item->ability->id }}">
                        @endforeach
                        <button type="submit"
                            class="bg-gradient-to-r from-green-600 to-blue-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-green-700 hover:to-blue-600 transition-transform hover:scale-105 w-full">
                            Place Order
                        </button>
                    </form>
            @else
                <div class="text-center">
                    <p class="text-2xl font-bold text-red-600">Your cart is empty.</p>
                    <a href="{{ route('pokemons.index') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform hover:scale-105 mt-6 inline-block">
                        <i class="fas fa-shopping-cart"></i> Return to Shop
                    </a>
                </div>
            @endif
        </div>
    </main>
</body>

</html>