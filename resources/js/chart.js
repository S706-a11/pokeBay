document.addEventListener("DOMContentLoaded", async function () {
    console.log("Pokemon ID:", window.pokemonId);

    const pokemonId = window.pokemonId || null;

    if (!pokemonId) {
        console.error("Pokemon ID not found!");
        return;
    }

    // Add a loading animation while fetching data
    const chartContainer = document.getElementById("statsChartContainer");
    if (chartContainer) {
        chartContainer.innerHTML = `
            <div class="flex items-center justify-center h-64">
                <div class="relative">
                    <div class="w-16 h-16 border-4 border-yellow-400 border-t-transparent rounded-full animate-spin"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <img src="/images/pokeball.png" alt="Loading" class="w-8 h-8 animate-pulse" onerror="this.src='https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/items/poke-ball.png'; this.onerror=null;">
                    </div>
                </div>
            </div>
        `;
    }

    try {
        // Add a small delay for the loading animation to be visible
        await new Promise(resolve => setTimeout(resolve, 600));

        const response = await fetch(`/pokemons/stats-pokemons/${pokemonId}`);

        const data = await response.json();

        // Calculate total stats
        const totalStats =
            data.hp + data.attack + data.defense + data.special_attack + data.special_defense + data.speed;

        // Create the chart container with a fade-in animation
        if (chartContainer) {
            chartContainer.innerHTML = `
                <div class="opacity-0 transform translate-y-4 transition-all duration-1000 ease-out" id="statsContent">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-xl font-bold text-yellow-400">
                            <i class="fas fa-chart-radar mr-2"></i> Battle Stats
                        </h3>
                        <div id="totalStats" class="text-lg bg-gray-900/60 text-yellow-400 px-3 py-1 rounded-lg">
                            Total: <span class="font-bold count-up" data-target="${totalStats}">0</span>
                        </div>
                    </div>
                    <div class="relative h-80 transform transition-all duration-500 hover:scale-[1.02]">
                        <canvas id="statsChart"></canvas>
                    </div>
                    <div class="grid grid-cols-3 gap-2 mt-6 stat-bars">
                        <div class="stat-item" data-stat="hp" data-value="${data.hp}">
                            <div class="text-sm font-medium flex justify-between">
                                <span>❤️ HP</span>
                                <span class="text-yellow-400 count-up" data-target="${data.hp}">0</span>
                            </div>
                            <div class="h-2 bg-gray-700 rounded-full mt-1 overflow-hidden">
                                <div class="stat-fill bg-gradient-to-r from-green-500 to-green-300 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="stat-item" data-stat="attack" data-value="${data.attack}">
                            <div class="text-sm font-medium flex justify-between">
                                <span>🗡️ Attack</span>
                                <span class="text-yellow-400 count-up" data-target="${data.attack}">0</span>
                            </div>
                            <div class="h-2 bg-gray-700 rounded-full mt-1 overflow-hidden">
                                <div class="stat-fill bg-gradient-to-r from-red-600 to-red-400 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="stat-item" data-stat="defense" data-value="${data.defense}">
                            <div class="text-sm font-medium flex justify-between">
                                <span>🛡️ Defense</span>
                                <span class="text-yellow-400 count-up" data-target="${data.defense}">0</span>
                            </div>
                            <div class="h-2 bg-gray-700 rounded-full mt-1 overflow-hidden">
                                <div class="stat-fill bg-gradient-to-r from-blue-600 to-blue-400 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="stat-item" data-stat="special_attack" data-value="${data.special_attack}">
                            <div class="text-sm font-medium flex justify-between">
                                <span>🔮 Sp. Atk</span>
                                <span class="text-yellow-400 count-up" data-target="${data.special_attack}">0</span>
                            </div>
                            <div class="h-2 bg-gray-700 rounded-full mt-1 overflow-hidden">
                                <div class="stat-fill bg-gradient-to-r from-purple-600 to-purple-400 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="stat-item" data-stat="special_defense" data-value="${data.special_defense}">
                            <div class="text-sm font-medium flex justify-between">
                                <span>🛡️ Sp. Def</span>
                                <span class="text-yellow-400 count-up" data-target="${data.special_defense}">0</span>
                            </div>
                            <div class="h-2 bg-gray-700 rounded-full mt-1 overflow-hidden">
                                <div class="stat-fill bg-gradient-to-r from-teal-600 to-teal-400 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                        <div class="stat-item" data-stat="speed" data-value="${data.speed}">
                            <div class="text-sm font-medium flex justify-between">
                                <span>⚡ Speed</span>
                                <span class="text-yellow-400 count-up" data-target="${data.speed}">0</span>
                            </div>
                            <div class="h-2 bg-gray-700 rounded-full mt-1 overflow-hidden">
                                <div class="stat-fill bg-gradient-to-r from-yellow-500 to-yellow-300 h-full rounded-full" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Reveal the content with a nice animation after a small delay
            setTimeout(() => {
                const statsContent = document.getElementById("statsContent");
                if (statsContent) {
                    statsContent.classList.remove("opacity-0", "translate-y-4");
                }

                // Animate the stat bars
                animateStatBars();

                // Animate the count-up numbers
                animateCountUp();
            }, 100);
        }

        const ctx = document.getElementById("statsChart").getContext("2d");

        // Create a more interesting gradient for the radar chart
        let gradient = ctx.createRadialGradient(150, 150, 20, 150, 150, 300);
        gradient.addColorStop(0, "rgba(255, 215, 0, 0.9)"); // Bright gold center
        gradient.addColorStop(0.3, "rgba(255, 215, 0, 0.7)");
        gradient.addColorStop(0.6, "rgba(54, 162, 235, 0.5)");
        gradient.addColorStop(1, "rgba(54, 162, 235, 0.2)"); // Fade to blue at the edges

        // Maximum stat value for scaling (the highest possible Pokémon stat value is around 255)
        const maxStat = Math.max(
            255,
            data.hp,
            data.attack,
            data.defense,
            data.special_attack,
            data.special_defense,
            data.speed
        );

        // Chart creation with enhanced visuals
        new Chart(ctx, {
            type: "radar",
            data: {
                labels: [
                    "HP",
                    "Attack",
                    "Defense",
                    "Sp. Atk",
                    "Sp. Def",
                    "Speed",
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
                        pointHoverBorderColor: "#fff",
                        pointHoverBorderWidth: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 2000,
                    easing: "easeOutElastic",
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
                            boxWidth: 15,
                            usePointStyle: true,
                            pointStyle: "rectRounded",
                        },
                    },
                    tooltip: {
                        backgroundColor: "rgba(20, 20, 30, 0.9)",
                        titleFont: {
                            size: 14,
                            weight: "bold",
                        },
                        bodyFont: {
                            size: 13,
                        },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function (context) {
                                const statName = context.label;
                                const value = context.raw;
                                const percentage = ((value / maxStat) * 100).toFixed(1);
                                return `${statName}: ${value} (${percentage}% of max)`;
                            }
                        }
                    }
                },
                scales: {
                    r: {
                        min: 0,
                        max: maxStat,
                        angleLines: {
                            color: "rgba(255, 255, 255, 0.2)",
                            lineWidth: 1.5
                        },
                        grid: {
                            color: "rgba(255, 255, 255, 0.1)",
                            circular: true
                        },
                        ticks: {
                            backdropColor: "transparent",
                            display: false, // Hide axis numbers
                            stepSize: 50
                        },
                        pointLabels: {
                            color: "white",
                            font: {
                                size: 14,
                                weight: "bold",
                                family: "Arial"
                            },
                            padding: 10
                        },
                    },
                },
                elements: {
                    line: {
                        tension: 0.2, // Add a slight curve to lines
                    }
                },
            },
        });
    } catch (error) {
        console.error("Error fetching Pokémon stats:", error);
        if (chartContainer) {
            chartContainer.innerHTML = `
                <div class="text-center p-8">
                    <div class="text-red-500 text-5xl mb-4"><i class="fas fa-exclamation-triangle"></i></div>
                    <h3 class="text-xl font-bold text-red-400 mb-2">Failed to load stats</h3>
                    <p class="text-gray-400">Could not retrieve Pokémon data.</p>
                    <button class="mt-4 bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition" onclick="location.reload()">
                        Try Again
                    </button>
                </div>
            `;
        }
    }

    // Function to animate the stat bars
    function animateStatBars() {
        const statItems = document.querySelectorAll('.stat-item');
        const maxStatValue = 255; // Maximum possible stat value

        statItems.forEach((item, index) => {
            setTimeout(() => {
                const value = parseInt(item.getAttribute('data-value'));
                const percentage = (value / maxStatValue) * 100;
                const fill = item.querySelector('.stat-fill');

                // Animate width from 0 to percentage
                if (fill) {
                    fill.style.transition = 'width 1.5s cubic-bezier(0.12, 0.89, 0.32, 1.28)';
                    fill.style.width = `${percentage}%`;
                }
            }, index * 150); // Staggered animation
        });
    }

    // Function to animate count-up numbers
    function animateCountUp() {
        const counters = document.querySelectorAll('.count-up');
        const speed = 2000; // Animation duration in milliseconds

        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const increment = target / (speed / 16); // Update roughly every 16ms (60fps)

            let current = 0;
            const updateCount = () => {
                current += increment;

                if (current < target) {
                    counter.innerText = Math.round(current);
                    requestAnimationFrame(updateCount);
                } else {
                    counter.innerText = target;
                }
            };

            updateCount();
        });
    }
});