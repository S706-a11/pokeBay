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

<body class="bg-gray-900 text-white font-sans">

    <!-- Header -->
    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Back to Pokémon List Button -->
            <a href="{{ route('pokemons.index') }}"
                class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-500 hover:to-yellow-700 transition-transform transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Pokémon List
            </a>

            <!-- Page Title -->
            <h1 class="text-4xl text-yellow-400 font-bold drop-shadow-md">Your Cart</h1>

            <!-- Right Side Buttons -->
            <div class="flex items-center gap-4">
                <!-- My Pokémon Button -->
                @auth
                    <a href="{{ route('user.pokemon') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-105">
                        <i class="fas fa-box"></i> My Pokémon
                    </a>
                @endauth

                <!-- Logout/Login Button -->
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

    <!-- Cart Items -->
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
                                <span
                                    class="text-gray-700">${{ number_format($item->pokemon->price * $item->quantity, 2) }}</span>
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
                        <input type="text" placeholder="Promotion code"
                            class="w-full p-2 border border-gray-500 rounded-lg">
                        <button class="w-full bg-red-500 text-white mt-2 p-2 rounded-lg font-bold">Apply</button>
                    </div>
                    <hr class="my-4 border-gray-500">
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total:</span>
                        <span
                            class="text-green-600">${{ number_format($cartItems->sum(fn($item) => $item->pokemon->price * $item->quantity), 2) }}</span>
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
                <a href="{{ route('pokemons.index') }}"
                    class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-105 mt-6 inline-block">
                    <i class="fas fa-shopping-cart"></i> Return to Shop
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
        <!-- i want it to be at the bottom of the page -->
    <footer class="bg-gray-800 p-4 text-center absolute bottom-0 w-full">
    <p class="text-lg font-bold">Gotta Buy 'Em All! |
            <a href="https://pokeapi.co/" target="_blank" class="text-yellow-400 hover:underline">PokéAPI</a>
        </p>
    </footer>
    <!-- End of Footer -->
</body>

</html>