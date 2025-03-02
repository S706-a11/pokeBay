<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - PokéBay</title>
    @vite('resources/css/app.css')
    @vite('resources/js/typeColors.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="bg-yellow-400 font-comic text-black">
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Back to Pokémon List Button -->
            <a href="{{ route('pokemons.index') }}"
                class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Pokémon List
            </a>

            <!-- Page Title -->
            <h1 class="text-4xl text-white font-bold drop-shadow-md">Your Cart</h1>

            <!-- Right Side Buttons -->
            <div class="flex items-center gap-4">
                <!-- My Pokémon Button -->
                @auth
                    <a href="{{ route('user.pokemon') }}"
                        class="bg-blue-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-blue-800 transition-transform transform hover:scale-105">
                        <i class="fas fa-box"></i> My Pokémon
                    </a>
                @endauth

                <!-- Logout/Login Button -->
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </div>


    <!-- Cart Items -->
    <div class="container mx-auto p-6">
        @if ($cartItems->count() > 0)
            <div class="bg-white p-8 rounded-lg shadow-lg border-4 border-black max-w-3xl mx-auto">
                <h2 class="text-3xl font-bold text-red-600 mb-6 text-center">Your Pokémon</h2>
                <ul class="space-y-4">
                    @foreach ($cartItems as $item)
                                @php
                                    $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$item->pokemon->id}.gif";
                                    $imageUrl = $item->pokemon->image;
                                    $pokemonPrice = $item->pokemon->price;
                                    $subtotal = $pokemonPrice * $item->quantity;
                                @endphp
                                <li
                                    class="flex flex-col md:flex-row items-center bg-gray-100 p-5 rounded-lg shadow-md border-2 border-black gap-6">
                                    <!-- Pokémon Image -->
                                    <img src="{{ $threeDModelUrl }}" alt="{{ $item->pokemon->name }}"
                                        class="w-24 h-24 object-cover rounded-lg p-1 border border-black"
                                        onerror="this.onerror=null; this.src='{{ $imageUrl }}';" loading="lazy">

                                    <!-- Pokémon Info -->
                                    <div class="flex-1 space-y-2 text-center md:text-left">
                                        <h3 class="text-xl font-bold">
                                            {{ ucfirst($item->pokemon->name) }}
                                            <span
                                                class="text-lg text-green-700 font-semibold">(${{ number_format($pokemonPrice, 2) }})</span>
                                        </h3>

                                        <!-- Pokémon Types -->
                                        <div class="flex flex-wrap justify-center md:justify-start gap-2">
                                            <p class="text-lg font-bold text-red-600">Types:</p>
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

                                        <!-- Selected Ability -->
                                        <div class="flex items-center justify-center md:justify-start gap-2">
                                            <p class="text-lg font-bold text-red-600">Ability:</p>
                                            <span class="bg-black text-white px-4 py-1 rounded-full text-sm font-semibold">
                                                {{ $item->ability->name }}
                                            </span>
                                        </div>

                                        <!-- Subtotal -->
                                        <p class="text-lg font-bold text-green-700">Subtotal: ${{ number_format($subtotal, 2) }}</p>
                                    </div>

                                    <!-- Quantity Controls -->
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" name="action" value="decrease"
                                                class="bg-red-600 text-white w-10 h-10 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105">
                                                −
                                            </button>
                                        </form>
                                        <span class="text-xl font-bold">{{ $item->quantity }}</span>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" name="action" value="increase"
                                                class="bg-green-600 text-white w-10 h-10 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-green-800 transition-transform transform hover:scale-105">
                                                +
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Remove Button -->
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="bg-red-600 text-white px-4 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105">
                                            Remove
                                        </button>
                                    </form>
                                </li>
                    @endforeach
                </ul>

                <!-- Cart Summary -->
                <div class="text-center mt-6">
                    <p class="text-2xl font-bold text-green-700">
                        Total:
                        ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}
                    </p>
                    <a href="{{ route('checkout') }}"
                        class="bg-green-600 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-green-800 transition-transform transform hover:scale-105 mt-4 inline-block">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        @else
            <div class="text-center">
                <p class="text-2xl font-bold text-red-600">Your cart is empty.</p>
                <a href="{{ route('pokemons.index') }}"
                    class="bg-blue-600 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-blue-800 transition-transform transform hover:scale-105 mt-6 inline-block">
                    <i class="fas fa-shopping-cart"></i> Return to Shop
                </a>
            </div>
        @endif
    </div>



    <!-- Footer -->
    <footer class="text-center p-5 bg-black text-white mt-10">
        <p class="text-lg font-bold">Gotta Buy 'Em All! |
            <a href="https://pokeapi.co/" target="_blank" class="text-yellow-400 hover:underline">PokéAPI</a>
        </p>
    </footer>
</body>

</html>