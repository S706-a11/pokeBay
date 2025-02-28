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

<body class="bg-yellow-400 font-comic text-black">

    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('pokemons.index', ['q' => $search]) }}"
                class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                Back to Pokémon List
            </a>
            <h1 class="text-4xl text-white font-bold drop-shadow-md">PokéBay</h1>
            <a href="{{ route('pokemons.index', ['q' => $search]) }}"
                class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                USER
            </a>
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


            <!-- Price and Purchase Button -->
            <div class="mt-6">
                <p class="text-2xl font-bold text-green-700">$ {{ number_format($pokemon->price, 2) }}</p>
                <button
                    class="bg-red-600 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 mt-4 wiggle">
                    Confirm Purchase
                </button>
            </div>
            <div class="mt-3">
                <p class="text-lg font-bold {{ $pokemon->quantity_available > 0 ? 'text-blue-600' : 'text-red-600' }}">
                    Stock:
                    {{ $pokemon->quantity_available > 0 ? $pokemon->quantity_available . ' left' : 'Out of Stock' }}
                </p>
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