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
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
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
    <div class="bg-gradient-to-r from-red-700 to-yellow-500 p-5 text-center border-b-4 border-black shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('pokemons.index', ['q' => $search]) }}"
                class="bg-gradient-to-r from-yellow-500 to-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-yellow-600 hover:to-red-700 transition-transform transform hover:scale-110">
                Back to Pokémon List
            </a>
            <h1 class="text-5xl text-white font-bold drop-shadow-lg ">PokéBay</h1>
            <div class="flex items-center gap-4">

                @auth
                            <a href="{{ route('cart.index') }}"
                                class="bg-gradient-to-r from-green-600 to-blue-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-green-700 hover:to-blue-600 transition-transform transform hover:scale-110 relative">
                                <i class="fas fa-shopping-cart"></i>
                                @auth
                                                @php
                                                    $cart = \App\Models\Cart::where('user_id', auth()->id())->first();
                                                    $cartCount = $cart ? $cart->cartItems()->sum('quantity') : 0;
                                                @endphp

                                                @if ($cartCount > 0)
                                                    <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-2 py-1 rounded-full">
                                                        {{ $cartCount }}
                                                    </span>
                                                @endif
                                @endauth

                            </a>
                @endauth
                @guest
                    <a href="{{ route('login') }}"
                        class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-110">
                        Login
                    </a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto p-6 min-h-screen bg-cover bg-center bg-no-repeat border-4 border-black rounded-lg mt-3"
        style="background-image: url('{{ asset('img/showBackground.jpg') }}');">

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
            <div class="flex  md:flex-row items-center gap-6">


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
                        <p><strong class="text-2xl font-bold text-red-500 drop-shadow-md">Height:</strong>
                            <span class="text-xl font-bold text-red-900 drop-shadow-md">{{ $pokemon->height }} m</span>
                        </p>
                        <p><strong class="text-2xl font-bold text-red-500 drop-shadow-md mt-2">Weight:</strong>
                            <span class="text-xl font-bold text-red-900 drop-shadow-md">{{ $pokemon->weight }} kg</span>
                        </p>
                    </div>

                    <!-- Types -->
                    <div class="mt-6 text-center">
                        <p class="text-2xl font-bold text-red-600 drop-shadow-md">Types:</p>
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
                        <p class="text-2xl font-bold text-red-600 drop-shadow-md">Abilities:</p>
                        <ul class="flex flex-wrap justify-center gap-2 mt-2">
                            @foreach ($pokemon->abilities as $ability)
                                <li class="bg-black text-white px-4 py-2 rounded-full text-lg">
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
                    <p class="text-2xl font-bold text-green-700">$ {{ number_format($pokemon->price, 2) }}</p>
                </div>

                @auth
                    <form action="{{ route('cart.add', $pokemon->id) }}" method="POST">
                        @csrf
                        <!-- Ability Selection Dropdown -->
                        <div class="mt-4">
                            <label for="ability" class="text-lg font-bold text-red-600 drop-shadow-md">Select
                                Ability:</label>
                            <select name="ability_id" id="ability"
                                class="mt-2 bg-white border-2 border-black rounded-lg px-4 py-2 text-lg font-bold shadow-md focus:outline-none focus:ring-2 focus:ring-yellow-500">
                                @foreach ($pokemon->abilities as $ability)
                                    <option value="{{ $ability->id }}">{{ ucfirst($ability->name) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Add to Cart Button -->
                        <div class="mt-6">
                            <button type="submit"
                                class="bg-gradient-to-r from-red-600 to-yellow-500 text-white px-6 py-2 md:px-8 md:py-3 text-base md:text-lg font-bold border-4 border-black rounded-lg shadow-lg 
                                            hover:from-red-700 hover:to-yellow-600 transition-all transform hover:scale-105 hover:shadow-xl animate-pulse">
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
    <div class="flex flex-col items-center justify-center p-5 bg-black text-white mt-10 relative">
        @auth
            <div class="absolute left-5 bottom-5">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                        Logout
                    </button>
                </form>
            </div>
        @endauth

        <p class="text-center text-lg font-bold">Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                class="text-yellow-400 hover:underline">PokéAPI</a></p>

    </div>

</body>

</html>