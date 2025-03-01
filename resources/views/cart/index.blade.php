<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - PokéBay</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="bg-yellow-400 font-comic text-black">
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('pokemons.index') }}"
                class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Pokémon List
            </a>
            <h1 class="text-4xl text-white font-bold drop-shadow-md">Your Cart</h1>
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

    <!-- Cart Items -->
    <div class="container mx-auto p-6">
        @if ($cartItems->count() > 0)
            <div class="bg-white p-8 rounded-lg shadow-lg border-4 border-black">
                <h2 class="text-3xl font-bold text-red-600 mb-6 text-center">Your Pokémon</h2>
                <ul class="space-y-4">
                    @foreach ($cartItems as $item)
                                @php
                                    $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$item->pokemon->id}.gif";
                                    $imageUrl = $item->pokemon->image;
                                @endphp

                                <li class="flex items-center bg-gray-100 p-4 rounded-lg shadow-md border-2 border-black gap-4">
                                    <!-- Pokémon Image -->
                                    <img src="{{ $threeDModelUrl }}" alt="{{ $item->pokemon->name }}"
                                        class="w-16 h-16 object-cover rounded-lg p-1"
                                        onerror="this.onerror=null; this.src='{{ $imageUrl }}';" loading="lazy">

                                    <!-- Pokémon Name -->
                                    <span class="text-lg font-semibold flex-1">{{ $item->pokemon->name }}</span>

                                    <!-- Quantity Controls -->
                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" name="action" value="decrease"
                                                class="bg-red-600 text-white px-3 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105">
                                                -
                                            </button>
                                        </form>
                                        <span class="text-xl font-bold">{{ $item->quantity }}</span>
                                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" name="action" value="increase"
                                                class="bg-green-600 text-white px-3 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-green-800 transition-transform transform hover:scale-105">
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
                    <p class="text-2xl font-bold text-green-700">Total:
                        ${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}</p>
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