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
            console.log(data.data);
            const pokemonGrid = document.querySelector('.grid');
            pokemonGrid.innerHTML = ''; // Clear the current Pokémon grid

            data.data.forEach((pokemon, index) => {
                const abilities = pokemon.abilities.map(ability =>
                    `<li class="bg-black text-white px-3 py-1 rounded-lg">${ability.name.charAt(0).toUpperCase() + ability.name.slice(1)}</li>`
                ).join('');

                const firstTypeName = pokemon.poke_type?.first_type?.name.toLowerCase();
                const secondTypeName = pokemon.poke_type?.second_type?.name.toLowerCase();

                const firstType = firstTypeName ?
                    `<li class="${typeColors[firstTypeName] || 'bg-gray-400'} text-white px-3 py-1 rounded-lg">
                        ${firstTypeName.charAt(0).toUpperCase() + firstTypeName.slice(1)}
                    </li>` : '';

                const secondType = secondTypeName ?
                    `<li class="${typeColors[secondTypeName] || 'bg-gray-400'} text-white px-3 py-1 rounded-lg">
                        ${secondTypeName.charAt(0).toUpperCase() + secondTypeName.slice(1)}
                    </li>` : '';

                const card = `
                    <div class="pokemon-card bg-white border-4 border-black rounded-lg p-5 text-center shadow-lg shadow-black flex flex-col justify-between h-full 
                                     transition-transform transform hover:scale-105 hover:shadow-xl duration-300">
                        <div>
                            <img src="${pokemon.image}" alt="${pokemon.name}" class="border-4 border-black bg-gray-200 p-2 rounded-md mx-auto animate-floating">
                            <h2 class="text-2xl text-red-600 font-bold drop-shadow-md">${pokemon.name.charAt(0).toUpperCase() + pokemon.name.slice(1)}</h2>
                            <p class="text-lg"><strong>Height:</strong> ${pokemon.height} m</p>
                            <p class="text-lg"><strong>Weight:</strong> ${pokemon.weight} kg</p>
                            <p class="text-lg font-bold">Types:</p>
                            <ul class="flex flex-wrap justify-center gap-2">
                                ${firstType} ${secondType}
                            </ul>
                            <p class="text-lg font-bold">Abilities:</p>
                            <ul class="flex flex-wrap justify-center gap-2">
                                ${abilities}
                            </ul>
                        </div>
                        <p class="text-xl font-bold text-green-700 mt-3">$ ${parseFloat(pokemon.price).toFixed(2)}</p>
                         <p class="text-lg font-bold text-blue-600">Stock: ${pokemon.quantity_available || 'Out of Stock'}</p>
                        <a href="/pokemon/${pokemon.id}" class="bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 mt-4">
                            Buy Now
                        </a>
                    </div>
                `;

                pokemonGrid.innerHTML += card;

                // Add a delay to each card's animation
                setTimeout(() => {
                    const cards = document.querySelectorAll('.pokemon-card');
                    const currentCard = cards[index];
                    currentCard.style.opacity = 1;
                    currentCard.style.transform = 'translateY(0)';
                    currentCard.classList.add('animate-fade-in'); // Add animation class
                }, index * 150); // Delay each card by 150ms
            });
        })
        .catch(error => console.error('Error fetching Pokémon:', error));
});