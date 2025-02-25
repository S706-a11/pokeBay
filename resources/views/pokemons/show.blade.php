<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pokemon->name }} - PokéBay</title>
    @vite('resources/css/app.css')
    @vite('resources/js/typeColors.js')
    <!-- Add FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="bg-yellow-400 font-comic text-black">

    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Back to Pokémon List Button -->
            <div>
                <a href="{{ route('pokemons.index', ['q' => $search]) }}"
                    class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                    Back to Pokémon List
                </a>
            </div>

            <!-- Title (Centered) -->
            <div class="flex-1 text-center">
                <h1 class="text-4xl text-white font-bold drop-shadow-md">
                    PokéBay
                </h1>
            </div>

            <!-- User Button -->
            <div>
                <a href="{{ route('pokemons.index', ['q' => $search]) }}"
                    class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                    USER
                </a>
            </div>
        </div>
    </div>

    <!-- Pokémon Detail -->
    <div class="container mx-auto p-6">
        <div class="bg-white border-4 border-black rounded-lg p-8 text-center shadow-lg shadow-black">

            <!-- Navigation Buttons -->
            <div class="flex justify-between mb-8">
                @if ($previousPokemon)
                    <a href="{{ route('pokemon.show', ['id' => $previousPokemon->id, 'q' => $search]) }}"
                        class="bg-blue-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-blue-800 transition-transform transform hover:scale-105">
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
                        class="bg-blue-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-blue-800 transition-transform transform hover:scale-105">
                        Next: {{ ucfirst($nextPokemon->name) }} <i class="fas fa-arrow-right"></i>
                    </a>
                @else
                    <span
                        class="bg-gray-400 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md cursor-not-allowed">
                        Next <i class="fas fa-arrow-right"></i>
                    </span>
                @endif
            </div>


            <!-- Pokémon Details -->
            <div class="text-center mb-8">

                <img src="{{ $pokemon->image }}" alt="{{ $pokemon->name }}"
                    class="border-4 border-black bg-gray-200 p-2 rounded-full mx-auto w-48 h-48 object-cover transition-transform duration-300 ease-in-out transform hover:scale-150 hover:shadow-lg">
                <h2 class="relative z-10 text-4xl text-red-600 font-bold drop-shadow-md mt-12">
                    {{ ucfirst($pokemon->name) }}
                </h2>
            </div>

            <!-- Height and Weight -->
            <div class="mt-6 text-center">
                <p><strong class="text-2xl font-bold text-red-500 drop-shadow-md">Height:</strong>
                    <span class="text-xl font-bold text-red-900 drop-shadow-md">{{ $pokemon->height }} m </span>
                </p>
                <p><strong class="text-2xl font-bold text-red-500 drop-shadow-md mt-2">Weight:</strong>
                    <span class="text-xl font-bold text-red-900 drop-shadow-md"> {{ $pokemon->weight }} kg</span>
                </p>
            </div>

            <!-- Types -->
            <div class="mt-6 text-center">
                <p class="text-2xl font-bold text-red-600 drop-shadow-md">Types:</p>
                <ul class="flex flex-wrap justify-center gap-2 mt-2">
                    @if ($pokemon->pokeType->firstType)
                        <li class="pokemon-type text-white px-4 py-2 rounded-full text-lg"
                            data-type="{{ strtolower($pokemon->pokeType->firstType->name) }}">
                            {{ ucfirst($pokemon->pokeType->firstType->name) }}
                        </li>
                    @endif
                    @if ($pokemon->pokeType->secondType)
                        <li class="pokemon-type text-white px-4 py-2 rounded-full text-lg"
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
                        <li class="bg-black text-white px-4 py-2 rounded-full text-lg">{{ ucfirst($ability->name) }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Pokémon Stats -->
            <div class="mt-8 w-full">
                <h3 class="text-3xl font-bold text-red-600 drop-shadow-md text-center">Stats</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6 mt-6">
                    <div
                        class="bg-gray-100 border-2 border-black rounded-lg p-4 text-center hover:bg-gray-200 transition-colors">
                        <p class="text-xl font-bold">HP</p>
                        <p class="text-2xl">{{ $pokemon->stats->hp }}</p>
                    </div>
                    <div
                        class="bg-gray-100 border-2 border-black rounded-lg p-4 text-center hover:bg-gray-200 transition-colors">
                        <p class="text-xl font-bold">Attack</p>
                        <p class="text-2xl">{{ $pokemon->stats->attack }}</p>
                    </div>
                    <div
                        class="bg-gray-100 border-2 border-black rounded-lg p-4 text-center hover:bg-gray-200 transition-colors">
                        <p class="text-xl font-bold">Defense</p>
                        <p class="text-2xl">{{ $pokemon->stats->defense }}</p>
                    </div>
                    <div
                        class="bg-gray-100 border-2 border-black rounded-lg p-4 text-center hover:bg-gray-200 transition-colors">
                        <p class="text-xl font-bold">Special Attack</p>
                        <p class="text-2xl">{{ $pokemon->stats->special_attack }}</p>
                    </div>
                    <div
                        class="bg-gray-100 border-2 border-black rounded-lg p-4 text-center hover:bg-gray-200 transition-colors">
                        <p class="text-xl font-bold">Special Defense</p>
                        <p class="text-2xl">{{ $pokemon->stats->special_defense }}</p>
                    </div>
                    <div
                        class="bg-gray-100 border-2 border-black rounded-lg p-4 text-center hover:bg-gray-200 transition-colors">
                        <p class="text-xl font-bold">Speed</p>
                        <p class="text-2xl">{{ $pokemon->stats->speed }}</p>
                    </div>
                </div>
            </div>

            <!-- Price and Purchase Button -->
            <div class="mt-6">
                <p class="text-2xl font-bold text-green-700">$ {{ number_format($pokemon->price, 2) }}</p>
                <button
                    class="bg-red-600 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 mt-4">
                    Confirm Purchase
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center p-5 bg-black text-white mt-10">
        <p>Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                class="text-yellow-400 hover:underline">PokéAPI</a></p>
    </div>

</body>

</html>