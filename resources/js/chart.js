document.addEventListener("DOMContentLoaded", async function () {
    console.log("Pokemon ID:", window.pokemonId);

    const pokemonId = window.pokemonId || null;

    if (!pokemonId) {
        console.error("Pokemon ID not found!");
        return;
    }

    try {
        const response = await fetch(`/stats-pokemons/${pokemonId}`);
        const data = await response.json();

        const totalStats =
            data.hp + data.attack + data.defense + data.special_attack + data.special_defense + data.speed;
        document.getElementById("totalStats").innerText = `Total Stats: ${totalStats}`;

        const ctx = document.getElementById("statsChart").getContext("2d");

        // Define gradient background
        let gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, "rgba(255, 215, 0, 0.6)"); // Gold
        gradient.addColorStop(1, "rgba(54, 162, 235, 0.5)"); // Blue

        // Chart creation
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
                        borderColor: "rgba(255, 215, 0, 0.9)", // Gold border
                        borderWidth: 3,
                        pointBackgroundColor: "#ffcc00", // Bright yellow
                        pointBorderColor: "#fff",
                        pointRadius: 7,
                        pointHoverRadius: 12,
                        pointHoverBackgroundColor: "#ff5733", // Fiery orange
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1800,
                    easing: "easeOutExpo",
                },
                plugins: {
                    legend: {
                        position: "top",
                        labels: {
                            color: "#f8fafc", // White text
                            font: {
                                size: 16,
                                weight: "bold",
                                family: "Arial",
                            },
                        },
                    },
                },
                scales: {
                    r: {
                        angleLines: { display: true, color: "rgba(255, 255, 255, 0.2)" },
                        grid: { display: true, color: "rgba(255, 255, 255, 0.1)" },
                        ticks: {
                            display: false, // Hide axis numbers
                        },
                        pointLabels: {
                            color: "white",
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
