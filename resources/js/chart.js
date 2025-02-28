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

        // Calculate total stats
        const totalStats =
            data.hp + data.attack + data.defense + data.special_attack + data.special_defense + data.speed;
        document.getElementById("totalStats").innerText = `Total Stats: ${totalStats}`;

        // Get chart context
        const ctx = document.getElementById("statsChart").getContext("2d");

        // Create a gradient for background color
        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, "rgba(255, 99, 132, 0.4)"); // Red
        gradient.addColorStop(1, "rgba(54, 162, 235, 0.4)"); // Blue

        // Radar chart with improved design
        new Chart(ctx, {
            type: "radar",
            data: {
                labels: [
                    `❤️ HP (${data.hp})`,
                    `🗡️ Attack (${data.attack})`,
                    `🛡️ Defense (${data.defense})`,
                    `🔮 Sp. Atk (${data.special_attack})`,
                    `🛡️ Sp. Def (${data.special_defense})`,
                    `⚡ Speed (${data.speed})`,
                ],
                datasets: [
                    {
                        label: `${window.pokemonName || "Pokémon"} Stats`,
                        data: [
                            data.hp,
                            data.attack,
                            data.defense,
                            data.special_attack,
                            data.special_defense,
                            data.speed,
                        ],
                        backgroundColor: gradient,
                        borderColor: "rgba(255, 205, 86, 1)", // Gold border
                        borderWidth: 3,
                        pointBackgroundColor: "rgba(255, 159, 64, 1)", // Orange
                        pointBorderColor: "#fff",
                        pointRadius: 6,
                        pointHoverRadius: 10,
                        pointHoverBackgroundColor: "rgba(0, 255, 127, 1)", // Neon green
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1500,
                    easing: "easeInOutQuad",
                },
                plugins: {
                    legend: {
                        position: "top",
                        labels: {
                            color: "black",
                            font: {
                                size: 18,
                                weight: "bold",
                                family: "Arial",
                            },
                        },
                    },
                },
                scales: {
                    r: {
                        angleLines: { display: true, color: "rgba(0, 0, 0, 0.2)" },
                        grid: { display: true, color: "rgba(0, 0, 0, 0.1)" },
                        ticks: {
                            display: false, // Hide numbers
                        },
                        pointLabels: {
                            color: "black",
                            font: {
                                size: 16,
                                weight: "bold",
                            },
                        },
                        suggestedMin: 0,
                        suggestedMax: Math.max(
                            100,
                            data.hp,
                            data.attack,
                            data.defense,
                            data.special_attack,
                            data.special_defense,
                            data.speed
                        ) + 20,
                    },
                },
            },
        });
    } catch (error) {
        console.error("Error fetching Pokémon stats:", error);
    }
});
