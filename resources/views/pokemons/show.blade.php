<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pokemon->name }} - PokéBay</title>
    @vite('resources/css/app.css')
    @vite('resources/css/showAnimation.css')
    @vite('resources/js/typeColors.js')
    @vite('resources/js/chart.js')
    <script>
        window.pokemonId = {{ $pokemon->id ?? 'null' }};
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="bg-gray-900 text-white font-sans">

    <!-- Notification Section -->
    @if (session('success'))
        <div
            class="fixed top-5 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in-out z-10">
            {{ session('success') }}
        </div>
    @endif

    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Title -->
            <a href="{{ route('pokemons.index') }}">
                <div class="text-4xl font-bold text-yellow-400 hover:text-yellow-300 transition-colors">
                    PokéBay
                </div>
            </a>

            <!-- User Section -->
            <div class="flex items-center space-x-4">
                @auth
                                <!-- Cart Button -->
                                <div class="relative">
                                    <a href="{{ route('cart.index') }}" class="text-lg hover:text-yellow-400 transition-colors">
                                        <i class="fas fa-shopping-cart"></i>
                                    </a>
                                    @php
                                        $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                                        $cartCount = $cart ? $cart->cartItems()->sum('quantity') : 0;
                                    @endphp
                                    @if ($cartCount > 0)
                                        <span
                                            class="absolute top-0 right-0 -mt-2 -mr-2 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                                            {{ $cartCount }}
                                        </span>
                                    @endif
                                </div>

                                <!-- User Dropdown -->
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <!-- Button to Toggle Dropdown -->
                                    <button @click="open = !open" @keydown.escape.window="open = false"
                                        class="px-5 py-2 text-lg font-bold hover:text-yellow-400 transition-transform transform hover:scale-105">
                                        <i class="fas fa-user"></i>
                                    </button>

                                    <!-- Dropdown Menu -->
                                    <div x-show="open" x-cloak @click.away="open = false" x-transition
                                        class="absolute right-0 mt-2 w-44 bg-white divide-y divide-gray-100 rounded-lg shadow-lg dark:bg-gray-700 z-10">
                                        <ul class="py-2 text-sm text-gray-700 dark:text-gray-200">
                                            <li>
                                                <a href="{{ route('profile.index') }}"
                                                    class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                    Profile
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('user.pokemon') }}"
                                                    class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                    Pokémon
                                                </a>
                                            </li>
                                            <li>
                                                <a href="{{ route('reviews.index') }}"
                                                    class="block px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                    Reviews
                                                </a>
                                            </li>
                                            <li>
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="block w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-yellow-400 transition-colors dark:hover:bg-gray-600">
                                                        Logout
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                @else
                    <a href="{{ route('login') }}" class="text-lg hover:text-yellow-400 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="text-lg hover:text-yellow-400 transition-colors">Register</a>
                @endauth
            </div>

        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto p-6 min-h-screen">
        <div class="rounded-lg p-8 text-center">
            <!-- Navigation Buttons -->
            <div class="flex justify-between mb-8">
                @if ($previousPokemon)
                    <a href="{{ route('pokemon.show', ['id' => $previousPokemon->id, 'q' => $search]) }}"
                        class="bg-gradient-to-r from-blue-600 to-teal-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-teal-600 transition-transform transform hover:scale-110">
                        <i class="fas fa-arrow-left"></i> Previous: {{ ucfirst($previousPokemon->name) }}
                    </a>
                @else
                    <span
                        class="bg-gray-400 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md cursor-not-allowed">
                        <i class="fas fa-arrow-left"></i> Previous
                    </span>
                @endif

                @if ($nextPokemon)
                    <a href="{{ route('pokemon.show', ['id' => $nextPokemon->id, 'q' => $search]) }}"
                        class="bg-gradient-to-r from-blue-600 to-teal-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-teal-600 transition-transform transform hover:scale-110">
                        Next: {{ ucfirst($nextPokemon->name) }} <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <span
                        class="bg-gray-400 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md cursor-not-allowed">
                        Next <i class="fas fa-arrow-right"></i>
                    </span>
                @endif
            </div>

            <!-- Pokémon Details Section -->
            <div class="flex flex-col md:flex-row items-center gap-6">
                <!-- Stats Chart -->
                <div class="w-full md:w-1/2 p-6 flex flex-col items-center animate-bounce-in">
                    <div class="w-full h-96 flex justify-center fade-in-scale">
                        <canvas id="statsChart"></canvas>
                    </div>
                    <p id="totalStats" class="text-center text-lg font-bold mt-4 text-blue-700"></p>
                </div>

                <!-- Pokémon Image and Details -->
                <div class="w-full md:w-1/2 flex flex-col items-center">
                    <!-- Pokémon Image -->
                    <div
                        class="w-64 h-64 flex justify-center items-center rounded-full transition-transform transform hover:scale-110">
                        @php
                            $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$pokemon->id}.gif";
                            $imageUrl = $pokemon->image;
                        @endphp

                        @if (@getimagesize($threeDModelUrl))
                            <img class="w-full h-full object-contain" src="{{ $threeDModelUrl }}"
                                alt="{{ $pokemon->name }}">
                        @else
                            <img class="w-full h-full object-contain" src="{{ $imageUrl }}" alt="{{ $pokemon->name }}">
                        @endif
                    </div>

                    <!-- Height and Weight -->
                    <div class="mt-6 text-center">
                        <p><strong class="text-2xl font-bold text-yellow-400 drop-shadow-md">Height:</strong>
                            <span class="text-xl font-bold text-yellow-500 drop-shadow-md">{{ $pokemon->height }}
                                m</span>
                        </p>
                        <p><strong class="text-2xl font-bold text-yellow-400 drop-shadow-md mt-2">Weight:</strong>
                            <span class="text-xl font-bold text-yellow-500 drop-shadow-md">{{ $pokemon->weight }}
                                kg</span>
                        </p>
                    </div>

                    <!-- Types -->
                    <div class="mt-6 text-center">
                        <p class="text-2xl font-bold text-yellow-400 drop-shadow-md">Types:</p>
                        <ul class="flex flex-wrap justify-center gap-2 mt-2">
                            @if ($pokemon->pokeType->firstType)
                                <li class="pokemon-type text-white px-4 py-2 rounded-full text-lg transform transition-transform hover:scale-110 animate-fade-in"
                                    data-type="{{ strtolower($pokemon->pokeType->firstType->name) }}">
                                    {{ ucfirst($pokemon->pokeType->firstType->name) }}
                                </li>
                            @endif
                            @if ($pokemon->pokeType->secondType)
                                <li class="pokemon-type text-white px-4 py-2 rounded-full text-lg transform transition-transform hover:scale-110 animate-fade-in"
                                    data-type="{{ strtolower($pokemon->pokeType->secondType->name) }}">
                                    {{ ucfirst($pokemon->pokeType->secondType->name) }}
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Abilities -->
                    <div class="mt-6 text-center">
                        <p class="text-2xl font-bold text-yellow-400 drop-shadow-md">Abilities:</p>
                        <ul class="flex flex-wrap justify-center gap-2 mt-2">
                            @foreach ($pokemon->abilities as $ability)
                                <li class="bg-gray-700 text-white px-4 py-2 rounded-full text-lg">
                                    {{ ucfirst($ability->name) }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Price, Stock, and Add to Cart Button -->
            <div class="mt-6 flex flex-col items-center gap-4">
                <div class="flex items-center gap-4">
                    <p class="text-2xl font-bold text-yellow-400">$ {{ number_format($pokemon->price, 2) }}</p>
                </div>

                @auth
                    <form action="{{ route('cart.add', $pokemon->id) }}" method="POST">
                        @csrf
                        <!-- Ability Selection Dropdown -->
                        <div class="mt-4">
                            <label for="ability" class="text-lg font-bold text-yellow-400 drop-shadow-md">Select
                                Ability:</label>
                            <select name="ability_id" id="ability"
                                class="mt-2 bg-gray-700 text-white border-2 border-gray-600 rounded-lg px-4 py-2 text-lg font-bold shadow-md focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                @foreach ($pokemon->abilities as $ability)
                                    <option value="{{ $ability->id }}">{{ ucfirst($ability->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Add to Cart Button -->
                        <div class="mt-6">
                            <button type="submit"
                                class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-gray-900 px-6 py-2 md:px-8 md:py-3 text-base md:text-lg font-bold border-4 border-black rounded-lg shadow-lg 
                                                                                        hover:from-yellow-500 hover:to-yellow-700 transition-all transform hover:scale-105 hover:shadow-xl animate-pulse">
                                Add to Cart
                            </button>
                        </div>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-6 py-2 md:px-8 md:py-3 text-base md:text-lg font-bold border-4 border-black rounded-lg shadow-lg 
                                                                                hover:from-blue-700 hover:to-purple-600 transition-all transform hover:scale-105 hover:shadow-xl animate-wiggle">
                        Login to Add to Cart
                    </a>
                @endauth

                <!-- Stock Notification -->
                <p class="text-lg font-bold px-4 py-2 rounded-full shadow-md  w-52 text-center
        {{ $pokemon->quantity_available > 0 ? 'bg-green-500 text-white' : 'bg-red-600 text-white' }}">
                    {{ $pokemon->quantity_available > 0 ? $pokemon->quantity_available . ' in Stock' : 'Out of Stock' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="flex flex-col items-center justify-center p-5 bg-gray-800 text-white mt-10 relative">
        <p class="text-center text-lg font-bold">Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                class="text-yellow-400 hover:underline">PokéAPI</a></p>
    </div>

</body>

</html>