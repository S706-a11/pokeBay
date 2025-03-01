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

document.getElementById("searchInput").addEventListener("input", async function () {
    const searchQuery = this.value.trim().toLowerCase();
    if (searchQuery.length < 1) return; // Avoid empty requests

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
 * Creates a Pokémon card element with 3D model support and animations.
 */
function createPokemonCard(pokemon, index) {
    const card = document.createElement("div");
    card.className =
        "pokemon-card bg-white border-4 border-black rounded-lg p-5 text-center shadow-lg shadow-black flex flex-col justify-between h-full transition-transform transform hover:scale-105 hover:shadow-xl duration-300 opacity-0 translate-y-5";

    // Construct the Pokémon image (prioritize 3D model)
    const threeDModelUrl = `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/showdown/${pokemon.id}.gif`;
    const defaultImageUrl = pokemon.image;

    const pokemonImage = document.createElement("img");
    pokemonImage.src = threeDModelUrl;
    pokemonImage.alt = pokemon.name;
    pokemonImage.className = " p-2 rounded-zmd mx-auto animate-floating";
    pokemonImage.onerror = function () {
        this.onerror = null; // Prevent infinite loop
        this.src = defaultImageUrl;
    };

    const abilitiesHTML = pokemon.abilities
        .map((ability) => `<li class="bg-black text-white px-3 py-1 rounded-lg">${capitalize(ability.name)}</li>`)
        .join("");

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

    card.innerHTML = `
        <div>
            ${pokemonImage.outerHTML}
            <h2 class="text-2xl text-red-600 font-bold drop-shadow-md">${capitalize(pokemon.name)}</h2>
            <p class="text-lg"><strong>Height:</strong> ${pokemon.height} m</p>
            <p class="text-lg"><strong>Weight:</strong> ${pokemon.weight} kg</p>
            <p class="text-lg font-bold">Types:</p>
            <ul class="flex flex-wrap justify-center gap-2">
                ${firstType} ${secondType}
            </ul>
            <p class="text-lg font-bold">Abilities:</p>
            <ul class="flex flex-wrap justify-center gap-2">
                ${abilitiesHTML}
            </ul>
        </div>
        <p class="text-xl font-bold text-green-700 mt-3">$${parseFloat(pokemon.price).toFixed(2)}</p>
        <p class="text-lg font-bold ${pokemon.quantity_available > 0 ? "text-blue-600" : "text-red-600"}">
            Stock: ${pokemon.quantity_available > 0 ? pokemon.quantity_available : "Out of Stock"}
        </p>
        <a href="/pokemon/${pokemon.id}" class="bg-red-600 text-white px-5 py-2 text-lg font-bold border-4 border-black rounded-lg shadow-md hover:bg-red-800 transition-transform transform hover:scale-105 mt-4">
            Buy Now
        </a>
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
