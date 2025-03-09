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

<body class="bg-gray-900 text-white font-sans">

    <!-- Header -->
    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('cart.index') }}"
                class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Cart
            </a>
            <h1 class="text-4xl text-yellow-400 font-bold drop-shadow-md">Checkout</h1>
            <div>
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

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


    <!-- Footer -->
    <footer class="text-center p-5 bg-gray-800 text-white mt-10">
        <p class="text-lg font-bold">Gotta Buy 'Em All! |
            <a href="https://pokeapi.co/" target="_blank" class="text-yellow-400 hover:underline">PokéAPI</a>
        </p>
    </footer>
</body>

</html>