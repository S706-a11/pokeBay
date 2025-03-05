<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Pokémon - PokéBay</title>
    @vite('resources/css/app.css')
    @vite('resources/js/typeColors.js')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>

<body class="bg-gradient-to-r from-yellow-300 to-orange-500 font-comic text-black">
    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('pokemons.index') }}"
                class="bg-yellow-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-yellow-800 transition-transform transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Pokémon List
            </a>
            <h1 class="text-4xl text-white font-bold drop-shadow-md">My Pokémon</h1>
            <div class="flex items-center gap-4">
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

    <!-- Pokémon List -->
    <div class="container mx-auto p-6">
        @if ($pokemons->count() > 0)
            <div class="bg-white p-8 rounded-lg shadow-2xl border-4 border-black max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold text-red-600 mb-8 text-center">Your Pokémon</h2>
                <ul class="space-y-6">
                    @foreach ($pokemons as $pokemon)
                                <li
                                    class="flex flex-col md:flex-row items-center bg-gray-100 p-6 rounded-lg shadow-md border-2 border-black gap-6 transform transition-transform hover:scale-105">
                                    <!-- Pokémon Image -->
                                    <div
                                        class="w-60 h-60 flex justify-center items-center rounded-full transition-transform transform hover:scale-110">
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

                                    <!-- Pokémon Details -->
                                    <div class="flex-1 text-center md:text-left">
                                        <!-- Pokémon Name -->
                                        <h3 class="text-2xl font-bold text-red-600 mb-2">
                                            {{ $pokemon->pokemon->name ?? 'Unknown Pokémon' }}
                                        </h3>

                                        <!-- Pokémon Types -->
                                        <div class="flex flex-wrap justify-center md:justify-start gap-2 mb-4 ">
                                            <p class="text-lg font-bold text-red-600">Type:</p>
                                            @if ($pokemon->pokemon->pokeType->firstType)
                                                <span class="pokemon-type px-4 py-2 rounded-full text-white font-bold text-sm"
                                                    data-type="{{ strtolower($pokemon->pokemon->pokeType->firstType->name) }}">
                                                    {{ ucfirst($pokemon->pokemon->pokeType->firstType->name) }}
                                                </span>
                                            @endif
                                            @if ($pokemon->pokemon->pokeType->secondType)
                                                <span class="pokemon-type px-4 py-2 rounded-full text-white font-bold text-sm"
                                                    data-type="{{ strtolower($pokemon->pokemon->pokeType->secondType->name) }}">
                                                    {{ ucfirst($pokemon->pokemon->pokeType->secondType->name) }}
                                                </span>
                                            @endif
                                        </div>

                                        <!-- Ability -->
                                        <div class="flex items-center justify-center md:justify-start gap-2 mb-4">
                                            <p class="text-lg font-bold text-red-600">Ability:</p>
                                            <span class="bg-black text-white px-4 py-2 rounded-full text-lg font-semibold">
                                                {{ $pokemon->ability->name ?? 'Unknown' }}
                                            </span>
                                        </div>

                                        <!-- Quantity -->
                                        <div class="flex items-center justify-center md:justify-start gap-2">
                                            <p class="text-lg font-bold text-green-700">Quantity:</p>
                                            <span class="text-2xl font-bold text-green-900">{{ $pokemon->quantity }}</span>
                                        </div>
                                    </div>

                                    <!-- Delete Button -->
                                    <form action="{{ route('user.pokemon.delete', $pokemon->id) }}" method="POST" class="ml-auto">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="bg-red-600 text-white px-6 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </li>
                    @endforeach
                </ul>
            </div>
        @else
            <div class="text-center">
                <p class="text-2xl font-bold text-red-600">You don't own any Pokémon yet.</p>
                <a href="{{ route('pokemons.index') }}"
                    class="bg-gradient-to-r from-blue-600 to-purple-500 text-white px-8 py-3 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:from-blue-700 hover:to-purple-600 transition-transform transform hover:scale-105 mt-6 inline-block">
                    <i class="fas fa-shopping-cart"></i> Return to Shop
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="text-center p-5 bg-black text-white mt-10">
        <p class="text-lg font-bold">Gotta Catch 'Em All! |
            <a href="https://pokeapi.co/" target="_blank" class="text-yellow-400 hover:underline">PokéAPI</a>
        </p>
    </footer>
</body>

</html>