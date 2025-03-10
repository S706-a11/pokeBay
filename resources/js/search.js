const typeColors = {
    normal: "bg-gray-400",
    fire: "bg-red-500",
    water: "bg-blue-500",
    electric: "bg-yellow-400",
    grass: "bg-green-500",
    ice: "bg-cyan-300",
    fighting: "bg-red-700",
    poison: "bg-purple-600",
    ground: "bg-yellow-700",
    flying: "bg-indigo-400",
    psychic: "bg-pink-500",
    bug: "bg-lime-500",
    rock: "bg-yellow-800",
    ghost: "bg-indigo-800",
    dragon: "bg-purple-800",
    dark: "bg-gray-800",
    steel: "bg-gray-500",
    fairy: "bg-pink-300",
};

// Add event listener for search input
document.getElementById("searchInput").addEventListener("input", async function () {
    const searchQuery = this.value.trim().toLowerCase();
    if (searchQuery.length < 1) {
        // If the search query is empty, reset the grid or show all Pokémon
        await fetchAndDisplayPokemon();
        return;
    }

    try {
        const response = await fetch(`/search-pokemons?q=${searchQuery}`);
        const data = await response.json();
        console.log("Fetched Pokémon:", data.data);

        const pokemonGrid = document.querySelector(".grid");
        pokemonGrid.innerHTML = ""; // Clear current grid

        const fragment = document.createDocumentFragment(); // Use fragment for better performance

        data.data.forEach((pokemon, index) => {
            const card = createPokemonCard(pokemon, index);
            fragment.appendChild(card);
        });

        pokemonGrid.appendChild(fragment); // Append all cards at once (reduces reflow)
    } catch (error) {
        console.error("Error fetching Pokémon:", error);
    }
});

/**
 * Fetches and displays all Pokémon (used when the search query is empty).
 */
async function fetchAndDisplayPokemon() {
    try {
        const response = await fetch("/pokemons"); // Replace with your endpoint to fetch all Pokémon
        const data = await response.json();
        console.log("Fetched all Pokémon:", data.data);

        const pokemonGrid = document.querySelector(".grid");
        pokemonGrid.innerHTML = ""; // Clear current grid

        const fragment = document.createDocumentFragment(); // Use fragment for better performance

        data.data.forEach((pokemon, index) => {
            const card = createPokemonCard(pokemon, index);
            fragment.appendChild(card);
        });

        pokemonGrid.appendChild(fragment); // Append all cards at once (reduces reflow)
    } catch (error) {
        console.error("Error fetching all Pokémon:", error);
    }
}

/**
 * Creates a Pokémon card element with 3D model support and animations.
 */
function createPokemonCard(pokemon, index) {
    const card = document.createElement("div");
    card.className =
        "pokemon-card bg-gray-800 rounded-lg p-4 shadow-lg hover:shadow-xl transition-shadow opacity-0 translate-y-5";

    // Construct the Pokémon image (prioritize 3D model)
    const threeDModelUrl = `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/${pokemon.id}.gif`;
    const defaultImageUrl = pokemon.image;

    const pokemonImage = document.createElement("img");
    pokemonImage.src = threeDModelUrl;
    pokemonImage.alt = pokemon.name;
    pokemonImage.className = "mx-auto h-24 w-24 animate-floating";
    pokemonImage.onerror = function () {
        this.onerror = null; // Prevent infinite loop
        this.src = defaultImageUrl;
    };

    // Construct Pokémon types
    const firstTypeName = pokemon.poke_type?.first_type?.name.toLowerCase() || "";
    const secondTypeName = pokemon.poke_type?.second_type?.name.toLowerCase() || "";

    const firstType = firstTypeName
        ? `<li class="${typeColors[firstTypeName] || "bg-gray-400"} text-white px-3 py-1 rounded-lg">
            ${capitalize(firstTypeName)}
        </li>`
        : "";

    const secondType = secondTypeName
        ? `<li class="${typeColors[secondTypeName] || "bg-gray-400"} text-white px-3 py-1 rounded-lg">
            ${capitalize(secondTypeName)}
        </li>`
        : "";

    // Construct Pokémon abilities
    const abilitiesHTML = pokemon.abilities
        .map((ability) => `<li class="bg-gray-700 text-white px-2 py-1 rounded-lg text-sm">${capitalize(ability.name)}</li>`)
        .join("");

    // Construct the card's inner HTML
    card.innerHTML = `
        <div class="text-center">
            <h3 class="text-xl font-bold text-yellow-400 mb-2">${capitalize(pokemon.name)}</h3>
            <ul class="flex flex-wrap justify-center gap-2 mt-2 mb-4">
                ${firstType} ${secondType}
            </ul>
            <div class="border-2 border-gray-700 rounded-lg p-2">
                ${pokemonImage.outerHTML}
            </div>
            <p class="text-md mt-2"><strong>Height:</strong> ${pokemon.height} m</p>
            <p class="text-md"><strong>Weight:</strong> ${pokemon.weight} kg</p>
            <p class="text-md font-bold mt-2">Abilities:</p>
            <ul class="flex space-x-2 overflow-x-auto max-w-xs p-2 scrollbar-hide justify-center md:justify-start whitespace-nowrap">
                ${abilitiesHTML}
            </ul>

            <p class="text-xl font-bold text-yellow-400 mt-3">$${parseFloat(pokemon.price).toFixed(2)}</p>
            <a href="/pokemon/${pokemon.id}" class=" bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 active:scale-95 duration-200 mt-2 block">
                ${pokemon.quantity_available > 0 ? "Buy Now" : "Out of Stock"}
            </a>
        </div>
    `;

    // Add animation delay for staggered effect
    setTimeout(() => {
        card.style.opacity = "1";
        card.style.transform = "translateY(0)";
    }, index * 150);

    return card;
}

/**
 * Capitalizes the first letter of a string.
 */
function capitalize(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Fetch and display all Pokémon on page load
document.addEventListener("DOMContentLoaded", fetchAndDisplayPokemon);