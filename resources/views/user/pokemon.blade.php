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

<body class="bg-gray-900 text-white font-sans">

    <!-- Header -->
    <nav class="bg-gray-800 p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('pokemons.index') }}"
                class="bg-yellow-500 text-black px-5 py-2 text-lg font-bold rounded-lg shadow-md hover:bg-yellow-600 transition-transform transform hover:scale-105">
                <i class="fas fa-arrow-left"></i> Back to Pokémon List
            </a>
            <h1 class="text-4xl text-yellow-400 font-bold">My Pokémon</h1>
            <div class="flex items-center gap-4">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="bg-yellow-500 text-black px-5 py-2 text-lg font-bold rounded-lg shadow-md hover:bg-yellow-600 transition-transform transform hover:scale-105">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="bg-yellow-500 text-black px-5 py-2 text-lg font-bold rounded-lg shadow-md hover:bg-yellow-600 transition-transform transform hover:scale-105">
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Pokémon List -->
    <div class="container mx-auto p-6">
        @if ($pokemons->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($pokemons as $pokemon)
                    <div class="bg-gray-800 p-6 rounded-lg shadow-xl border-4 border-black transform transition-transform hover:scale-105">
                        <!-- Pokémon Image -->
                        <div class="flex justify-center">
                            @php
                                $threeDModelUrl = "https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/{$pokemon->pokemon->id}.gif";
                                $imageUrl = $pokemon->pokemon->image;
                            @endphp
                            <img class="w-32 h-32 object-contain" src="{{ @getimagesize($threeDModelUrl) ? $threeDModelUrl : $imageUrl }}" alt="{{ $pokemon->pokemon->name }}">
                        </div>

                        <!-- Pokémon Details -->
                        <h3 class="text-2xl font-bold text-yellow-400 text-center mt-4">{{ ucfirst($pokemon->pokemon->name) }}</h3>
                        <div class="flex justify-center gap-2 mt-2">
                            @if ($pokemon->pokemon->pokeType->firstType)
                                <span class="pokemon-type px-4 py-1 rounded-full text-white font-bold text-sm" data-type="{{ strtolower($pokemon->pokemon->pokeType->firstType->name) }}">
                                    {{ ucfirst($pokemon->pokemon->pokeType->firstType->name) }}
                                </span>
                            @endif
                            @if ($pokemon->pokemon->pokeType->secondType)
                                <span class="pokemon-type px-4 py-1 rounded-full text-white font-bold text-sm" data-type="{{ strtolower($pokemon->pokemon->pokeType->secondType->name) }}">
                                    {{ ucfirst($pokemon->pokemon->pokeType->secondType->name) }}
                                </span>
                            @endif
                        </div>
                        <p class="text-center text-lg text-green-400 mt-2">Ability: <span class="font-semibold">{{ $pokemon->ability->name ?? 'Unknown' }}</span></p>
                        <p class="text-center text-lg text-green-500 font-bold mt-1">Quantity: {{ $pokemon->quantity }}</p>

                        <!-- Delete Button -->
                        <form action="{{ route('user.pokemon.delete', $pokemon->id) }}" method="POST" class="mt-4 flex justify-center">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center">
                <p class="text-2xl font-bold text-yellow-400">You don't own any Pokémon yet.</p>
                <a href="{{ route('pokemons.index') }}" class="bg-blue-600 text-white px-6 py-3 text-lg font-bold rounded-lg shadow-md hover:bg-blue-700 transition-transform transform hover:scale-105 mt-6 inline-block">
                    <i class="fas fa-shopping-cart"></i> Return to Shop
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="text-center p-5 bg-gray-800 text-white mt-10">
        <p class="text-lg font-bold">Gotta Catch 'Em All! |
            <a href="https://pokeapi.co/" target="_blank" class="text-yellow-400 hover:underline">PokéAPI</a>
        </p>
    </footer>
</body>

</html>