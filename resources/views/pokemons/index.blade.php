<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéBay</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-yellow-400 font-comic text-black">

    <!-- Header -->
    <div class="bg-gradient-to-r from-red-600 to-yellow-400 p-5 text-center border-b-4 border-black">
        <h1 class="text-4xl text-white font-bold drop-shadow-md">PokéBay</h1>
    </div>

    <!-- Search Bar -->
    <div class="container mx-auto p-6">
        <input type="text" id="searchInput" placeholder="Search Pokémon..."
            class="w-full p-3 border-4 border-black rounded-lg shadow-md focus:outline-none focus:border-red-600">
    </div>

    <!-- Pokémon Grid -->
    <div class="container mx-auto p-6">
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach ($pokemons as $pokemon)
                <div
                    class="pokemon-card bg-white border-4 border-black rounded-lg p-5 text-center shadow-lg shadow-black flex flex-col justify-between h-full">
                    <div>
                        <img src="{{ $pokemon->image }}" alt="{{ $pokemon->name }}"
                            class="border-4 border-black bg-gray-200 p-2 rounded-md mx-auto">
                        <h2 class="text-2xl text-red-600 font-bold drop-shadow-md">{{ ucfirst($pokemon->name) }}</h2>
                        <p class="text-lg"><strong>Height:</strong> {{ $pokemon->height }} dm</p>
                        <p class="text-lg"><strong>Weight:</strong> {{ $pokemon->weight }} hg</p>

                        <p class="text-lg font-bold">Types:</p>
                        <ul class="flex flex-wrap justify-center gap-2">
                            @if ($pokemon->firstType)
                                <li class="bg-blue-600 text-white px-3 py-1 rounded-lg">{{ ucfirst($pokemon->firstType->name) }}
                                </li>
                            @endif
                            @if ($pokemon->secondType)
                                <li class="bg-green-600 text-white px-3 py-1 rounded-lg">
                                    {{ ucfirst($pokemon->secondType->name) }}
                                </li>
                            @endif
                        </ul>

                        <p class="text-lg font-bold">Abilities:</p>
                        <ul class="flex flex-wrap justify-center gap-2">
                            @foreach ($pokemon->abilities as $ability)
                                <li class="bg-black text-white px-3 py-1 rounded-lg">{{ ucfirst($ability->name) }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <p class="text-xl font-bold text-green-700 mt-3">$ {{ number_format($pokemon->price, 2) }}</p>
                    <button
                        class="bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 mt-4">
                        Buy Now
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Pagination -->
    <div
        class="fixed bottom-5 left-1/2 transform -translate-x-1/2 bg-white py-3 px-5 rounded-lg shadow-md border-4 border-black">
        <div class="flex justify-center space-x-3">
            {{ $pokemons->onEachSide(1)->links('vendor.pagination.tailwind') }}
        </div>
    </div>

    <!-- Footer -->
    <div class="text-center p-5 bg-black text-white mt-10">
        <p>Gotta Buy 'Em All! | <a href="https://pokeapi.co/" target="_blank"
                class="text-yellow-400 hover:underline">PokéAPI</a></p>
    </div>

    <!-- JavaScript for Search -->
    <script>
        const typeColors = {
            normal: 'bg-gray-400',
            fire: 'bg-red-500',
            water: 'bg-blue-500',
            electric: 'bg-yellow-400',
            grass: 'bg-green-500',
            ice: 'bg-cyan-300',
            fighting: 'bg-red-700',
            poison: 'bg-purple-600',
            ground: 'bg-yellow-700',
            flying: 'bg-indigo-400',
            psychic: 'bg-pink-500',
            bug: 'bg-lime-500',
            rock: 'bg-yellow-800',
            ghost: 'bg-indigo-800',
            dragon: 'bg-purple-800',
            dark: 'bg-gray-800',
            steel: 'bg-gray-500',
            fairy: 'bg-pink-300',
        };

        document.getElementById('searchInput').addEventListener('input', function () {
            const searchQuery = this.value.toLowerCase();

            fetch(`/search-pokemons?q=${searchQuery}`)
                .then(response => response.json())
                .then(data => {
                    const pokemonGrid = document.querySelector('.grid');
                    pokemonGrid.innerHTML = ''; // Clear the current Pokémon grid

                    data.data.forEach(pokemon => {
                        const abilities = pokemon.abilities.map(ability =>
                            `<li class="bg-black text-white px-3 py-1 rounded-lg">${ability.name.charAt(0).toUpperCase() + ability.name.slice(1)}</li>`
                        ).join('');


                        // Accessing types from poke_type object
                        const firstType = pokemon.poke_type.first_type ?
                            `<li class="${typeColors[pokemon.poke_type.first_type.name]} text-white px-3 py-1 rounded-lg">${pokemon.poke_type.first_type.name.charAt(0).toUpperCase() + pokemon.poke_type.first_type.name.slice(1)}</li>`
                            : '';

                        const secondType = pokemon.poke_type.second_type ?
                            `<li class="${typeColors[pokemon.poke_type.second_type.name]} text-white px-3 py-1 rounded-lg">${pokemon.poke_type.second_type.name.charAt(0).toUpperCase() + pokemon.poke_type.second_type.name.slice(1)}</li>`
                            : '';
 
                        const card = `
        <div class="pokemon-card bg-white border-4 border-black rounded-lg p-5 text-center shadow-lg flex flex-col justify-between h-full">
            <div>
                <img src="${pokemon.image}" alt="${pokemon.name}" class="border-4 border-black bg-gray-200 p-2 rounded-md mx-auto">
                <h2 class="text-2xl text-red-600 font-bold drop-shadow-md">${pokemon.name.charAt(0).toUpperCase() + pokemon.name.slice(1)}</h2>
                <p class="text-lg"><strong>Height:</strong> ${pokemon.height} dm</p>
                <p class="text-lg"><strong>Weight:</strong> ${pokemon.weight} hg</p>
                <p class="text-lg font-bold">Types:</p>
                <ul class="flex flex-wrap justify-center gap-2">
                    ${firstType} ${secondType}  <!-- Insert types dynamically -->
                </ul>
                <p class="text-lg font-bold">Abilities:</p>
                <ul class="flex flex-wrap justify-center gap-2">
                    ${abilities}  <!-- Insert abilities dynamically -->
                </ul>
            </div>
            <p class="text-xl font-bold text-green-700 mt-3">$ ${parseFloat(pokemon.price).toFixed(2)}</p>
            <button class="bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 mt-4">
                Buy Now
            </button>
        </div>
    `;

                        pokemonGrid.innerHTML += card;
                    });

                })
                .catch(error => console.error('Error fetching Pokémon:', error));
        });
    </script>


</body>

</html>