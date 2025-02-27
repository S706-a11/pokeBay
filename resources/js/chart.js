document.addEventListener("DOMContentLoaded", async function () {
    console.log("Pokemon ID:", window.pokemonId); // Debugging line

    const pokemonId = window.pokemonId || null; // Ensure the Pokémon ID is set globally

    if (!pokemonId) {
        console.error("Pokemon ID not found!");
        return;
    }

    try {
        // Fetch stats from the API
        const response = await fetch(`/stats-pokemons/${pokemonId}`);

        const data = await response.json();

        // Calculate and display total stats
        const totalStats = data.hp + data.attack + data.defense + data.special_attack + data.special_defense + data.speed;
        document.getElementById("totalStats").innerText = `Total Stats: ${totalStats}`;

        // Chart.js Radar Chart
        const ctx = document.getElementById("statsChart").getContext("2d");

        new Chart(ctx, {
            type: "radar",
            data: {
                labels: [
                    `HP ${data.hp}`,
                    `Attack ${data.attack}`,
                    `Defense ${data.defense}`,
                    `Sp. Atk ${data.special_attack}`,
                    `Sp. Def ${data.special_defense}`,
                    `Speed ${data.speed}`,
                ],
                datasets: [
                    {
                        label: "Pokemon Stats",
                        data: [
                            data.hp,
                            data.attack,
                            data.defense,
                            data.special_attack,
                            data.special_defense,
                            data.speed,
                        ],
                        backgroundColor: "rgb(163, 203, 248)",
                        borderColor: "rgba(54, 162, 235, 1)",
                        borderWidth: 2,
                        pointBackgroundColor: "rgba(255, 99, 132, 1)",
                        pointBorderColor: "#fff",
                        pointRadius: 5,
                        pointHoverRadius: 8,
                        pointHoverBackgroundColor: "yellow",
                    },
                ],
            },
            options: {
                responsive: true,
                animation: {
                    duration: 1000,
                    easing: "easeOutBounce",
                },
                plugins: {
                    legend: {
                        position: "top",
                        labels: {
                            color: "black",
                            font: {
                                size: 16,
                                weight: "bold",
                            },
                        },
                    },
                },
                scales: {
                    r: {
                        angleLines: { display: true },
                        grid: { display: false },
                        ticks: { display: false },
                        pointLabels: {
                            color: "black",
                            font: {
                                size: 14,
                                weight: "bold",
                            },
                        },
                        suggestedMin: 0,
                        suggestedMax: 150,
                    },
                },
            },
        });
    } catch (error) {
        console.error("Error fetching Pokémon stats:", error);
    }
});