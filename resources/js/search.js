// Enhanced search functionality for PokéBay
document.addEventListener("DOMContentLoaded", function () {
    // Cache DOM elements
    const searchInput = document.getElementById("searchInput");
    const searchTags = document.querySelectorAll(".bg-gray-700\\/70");
    const filterForm = document.getElementById("filterForm") || searchInput.closest("form");

    // Type colors mapping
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

    // Apply type colors to all type badges on initial load
    function applyTypeColors() {
        document.querySelectorAll(".pokemon-type").forEach(typeSpan => {
            const typeName = typeSpan.getAttribute("data-type");
            if (typeName && typeColors[typeName]) {
                // Check if the correct color class is already applied
                const hasCorrectClass = typeSpan.classList.contains(typeColors[typeName]);
                if (!hasCorrectClass) {
                    // Remove existing bg- classes
                    typeSpan.className = typeSpan.className
                        .split(' ')
                        .filter(cls => !cls.startsWith('bg-'))
                        .join(' ');
                    // Add the correct color class
                    typeSpan.classList.add(typeColors[typeName]);
                }
            }
        });
    }

    // Debounce function to prevent excessive API calls
    function debounce(func, wait) {
        let timeout;
        return function () {
            const context = this;
            const args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }

    // Function to handle search form submission
    function handleSearchSubmit(e) {
        if (e) e.preventDefault();

        // Get all the current filter parameters
        const searchQuery = searchInput.value.trim();
        const url = new URL(window.location.href);

        // Set the search query parameter
        if (searchQuery) {
            url.searchParams.set("q", searchQuery);
        } else {
            url.searchParams.delete("q");
        }

        // Maintain other filter parameters if they exist
        // This ensures we're preserving all filter parameters that the controller expects
        const filterParams = ["types", "legendary", "mythical", "mega", "gmax"];

        // Get type checkboxes if they exist
        const typeCheckboxes = document.querySelectorAll('input[name="types[]"]:checked');
        if (typeCheckboxes.length > 0) {
            const selectedTypes = Array.from(typeCheckboxes).map(cb => cb.value).join(',');
            url.searchParams.set("types", selectedTypes);
        }

        // Get other filter checkboxes
        filterParams.slice(1).forEach(param => {
            const checkbox = document.querySelector(`input[name="${param}"]`);
            if (checkbox && checkbox.checked) {
                url.searchParams.set(param, "1");
            } else {
                url.searchParams.delete(param);
            }
        });

        // Show loading state
        showLoadingState(true);

        // Navigate to the new URL with all filter parameters
        window.location.href = url.toString();
    }

    // Add event listener for search form submission
    if (filterForm) {
        filterForm.addEventListener("submit", handleSearchSubmit);
    } else {
        // If no form exists, create a virtual form behavior for the search input
        searchInput.addEventListener("keypress", function (e) {
            if (e.key === "Enter") {
                handleSearchSubmit();
            }
        });
    }

    // Handle tag clicks
    searchTags.forEach(tag => {
        tag.addEventListener("click", function () {
            const tagText = this.textContent.trim();
            searchInput.value = tagText;
            handleSearchSubmit();
        });
    });

    // Debounced search for client-side filtering
    const performClientSideFilter = debounce(function () {
        const searchQuery = searchInput.value.trim().toLowerCase();
        const hasResults = clientSideFilter(searchQuery);

        // Show no results message if needed
        showNoResultsMessage(!hasResults);

        // Update URL with search parameter for better sharing/navigation
        updateUrlWithSearchParam(searchQuery);
    }, 300);

    // Client-side filtering for instant feedback
    function clientSideFilter(searchTerm) {
        if (!searchTerm) {
            // If search is empty, show all cards
            document.querySelectorAll(".group").forEach(card => {
                card.style.display = "";
            });
            return true;
        }

        // Split search terms for more precise filtering (matching server-side logic)
        const terms = searchTerm.split(/\s+/).filter(Boolean);

        let visibleCount = 0;
        document.querySelectorAll(".group").forEach(card => {
            // Get searchable content from the card
            const pokemonName = (card.querySelector("h3")?.textContent || "").toLowerCase();
            const pokemonId = card.getAttribute("data-pokemon-id") || "";

            // Get type data - both from data attribute and text content for flexibility
            const pokemonTypes = Array.from(card.querySelectorAll(".pokemon-type")).map(type => {
                const dataType = type.getAttribute("data-type");
                const textType = type.textContent.trim();
                return [(dataType || "").toLowerCase(), (textType || "").toLowerCase()];
            }).flat().filter(Boolean);

            // Get ability data
            const pokemonAbilities = Array.from(card.querySelectorAll(".bg-gray-700\\/60, .pokemon-ability")).map(ability =>
                (ability.textContent || "").toLowerCase().trim());

            // Check if the card matches the full search term
            let isMatch = false;

            // Partial name matching (this is a key fix!)
            isMatch = isMatch || pokemonName.includes(searchTerm);

            // Type matching
            isMatch = isMatch || pokemonTypes.some(type => type.includes(searchTerm));

            // Ability matching
            isMatch = isMatch || pokemonAbilities.some(ability => ability.includes(searchTerm));

            // Handle special keywords (matching server-side logic)
            if (searchTerm === "popular") {
                // Popular Pokémon IDs defined in the controller
                const popularIds = ["1", "4", "7", "25", "133", "150", "151"];
                isMatch = isMatch || popularIds.includes(pokemonId);
            } else if (searchTerm === "starters") {
                // Starter Pokémon IDs defined in the controller
                const starterIds = ["1", "4", "7", "152", "155", "158", "252", "255", "258", "387", "390", "393", "495", "498", "501"];
                isMatch = isMatch || starterIds.includes(pokemonId);
            }

            // Check individual terms if full search didn't match
            if (!isMatch && terms.length > 0) {
                isMatch = terms.some(term => {
                    return pokemonName.includes(term) ||
                        pokemonTypes.some(type => type.includes(term)) ||
                        pokemonAbilities.some(ability => ability.includes(term));
                });
            }

            // Show/hide the card based on the match
            if (isMatch) {
                card.style.display = "";
                visibleCount++;
            } else {
                card.style.display = "none";
            }
        });

        return visibleCount > 0;
    }

    // Show loading state
    function showLoadingState(isLoading) {
        // Create or get loading indicator
        let loadingIndicator = document.getElementById("searchLoadingIndicator");

        if (!loadingIndicator && isLoading) {
            loadingIndicator = document.createElement("div");
            loadingIndicator.id = "searchLoadingIndicator";
            loadingIndicator.className = "absolute right-12 top-1/2 transform -translate-y-1/2";
            loadingIndicator.innerHTML = `
                <div class="animate-spin h-5 w-5 border-2 border-yellow-400 border-t-transparent rounded-full"></div>
            `;

            // Add loading indicator near the search input
            const searchContainer = searchInput.parentElement;
            searchContainer.style.position = "relative";
            searchContainer.appendChild(loadingIndicator);
        } else if (loadingIndicator) {
            loadingIndicator.style.display = isLoading ? "block" : "none";
        }
    }

    // Show no results message
    function showNoResultsMessage(show) {
        // Check if the grid exists
        const grid = document.querySelector(".grid");
        if (!grid) return;

        // Remove existing message if it exists
        const existingMessage = document.getElementById("noResultsMessage");
        if (existingMessage) {
            existingMessage.remove();
        }

        if (show) {
            // Create no results message
            const messageDiv = document.createElement("div");
            messageDiv.id = "noResultsMessage";
            messageDiv.className = "col-span-full py-16 text-center";
            messageDiv.innerHTML = `
                <div class="text-6xl mb-4">😕</div>
                <h3 class="text-2xl font-bold text-yellow-400 mb-2">No Pokémon Found</h3>
                <p class="text-gray-400">Try a different search term or filter</p>
                <button id="clearSearchBtn" class="mt-4 bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition">
                    Clear Search
                </button>
            `;

            // Insert before the grid's first child
            grid.insertBefore(messageDiv, grid.firstChild);

            // Add event listener for the clear search button
            document.getElementById("clearSearchBtn").addEventListener("click", function () {
                searchInput.value = "";

                // Keep all other filter parameters when clearing search
                const url = new URL(window.location.href);
                url.searchParams.delete("q");
                window.location.href = url.toString();
            });
        }
    }

    // Update URL with search parameter without page reload
    function updateUrlWithSearchParam(query) {
        // Only update URL if the browser supports history API
        if (window.history && window.history.replaceState) {
            const url = new URL(window.location.href);
            if (query) {
                url.searchParams.set("q", query);
            } else {
                url.searchParams.delete("q");
            }
            window.history.replaceState({}, "", url);
        }
    }

    // Add an instant client-side filter for better UX while waiting for server response
    searchInput.addEventListener("input", function () {
        // Show loading state
        showLoadingState(true);

        // Perform client-side filtering for instant feedback
        performClientSideFilter();

        // Hide loading state after a short delay
        setTimeout(() => {
            showLoadingState(false);
        }, 500);
    });

    // Initialize: Apply type colors and check for no results
    applyTypeColors();

    // Pre-load the current search query from URL
    function loadSearchParamsFromUrl() {
        const urlParams = new URLSearchParams(window.location.search);
        const searchQuery = urlParams.get('q');

        // Set the search input value if a query exists
        if (searchQuery && searchInput) {
            searchInput.value = searchQuery;
        }
    }

    // Load search parameters on initial page load
    loadSearchParamsFromUrl();

    // Check if there are any visible cards to determine if we need to show the no results message
    const visibleCards = document.querySelectorAll(".group[style*='display: none']").length;
    const totalCards = document.querySelectorAll(".group").length;
    if (totalCards > 0 && visibleCards === totalCards) {
        showNoResultsMessage(true);
    }

    // Add clear button to the search input if it's not empty
    if (searchInput.value.trim()) {
        addClearButton();
    }

    // Function to add a clear button to the search input
    function addClearButton() {
        // Only add if there isn't one already
        if (!document.getElementById("clearSearchInputBtn")) {
            const clearBtn = document.createElement("button");
            clearBtn.id = "clearSearchInputBtn";
            clearBtn.type = "button";
            clearBtn.className = "absolute right-12 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-yellow-400 transition-colors";
            clearBtn.innerHTML = `<i class="fas fa-times-circle"></i>`;
            clearBtn.addEventListener("click", function () {
                searchInput.value = "";

                // Keep all other filter parameters when clearing search
                const url = new URL(window.location.href);
                url.searchParams.delete("q");
                window.location.href = url.toString();
            });

            // Add the button to the search input container
            const searchContainer = searchInput.parentElement;
            searchContainer.style.position = "relative";
            searchContainer.appendChild(clearBtn);
        }
    }

    // Setup AJAX pagination if needed
    setupAjaxPagination();

    function setupAjaxPagination() {
        // Check if we're on a page with pagination
        const paginationLinks = document.querySelectorAll('.pagination a');
        if (paginationLinks.length === 0) return;

        // Add click event listeners to pagination links
        paginationLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const pageUrl = this.getAttribute('href');

                // Show loading state
                showLoadingState(true);

                // Fetch the new page content
                fetch(pageUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        // Update the grid with new content
                        document.querySelector('.grid').innerHTML = data.html;

                        // Update pagination
                        const paginationContainer = document.querySelector('.pagination').parentNode;
                        paginationContainer.innerHTML = data.pagination;

                        // Apply type colors to new content
                        applyTypeColors();

                        // Hide loading state
                        showLoadingState(false);

                        // Set up pagination again for new links
                        setupAjaxPagination();

                        // Update URL without page reload
                        window.history.pushState({}, '', pageUrl);
                    })
                    .catch(error => {
                        console.error('Error fetching page:', error);
                        showLoadingState(false);
                    });
            });
        });
    }
});