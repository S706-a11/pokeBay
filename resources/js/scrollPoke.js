document.addEventListener('DOMContentLoaded', function () {
    const scrollContainer = document.getElementById('pokemonScroll');
    let offset = 0;
    const limit = 10; // Number of Pokémon to load per request
    let loading = false;
    let lastTime = 0;
    let lastScrollLeft = 0;
    let velocity = 0;
    let rafId = null;
    let cards = [];

    // Function to load Pokémon
    const loadPokemons = async () => {
        if (loading) return;
        loading = true;

        try {
            const response = await fetch(`/load-more-pokemons?offset=${offset}&limit=${limit}`);
            const pokemons = await response.json();

            if (pokemons.length === 0) {
                // Disconnect observer if no more Pokémon are available
                observer.disconnect();
                return;
            }

            // Create a document fragment to batch DOM operations
            const fragment = document.createDocumentFragment();

            // Append new Pokémon cards to the fragment
            pokemons.forEach(pokemon => {
                const card = document.createElement('div');
                card.className = "flex-shrink-0 w-64 bg-gray-800 p-6 rounded-xl shadow-lg transition-all transform pokemon-card snap-start";
                card.innerHTML = `
                    <img src="${pokemon.image}" alt="${pokemon.name}" class="w-full h-48 object-contain mb-4">
                    <h3 class="text-xl font-bold text-white">${pokemon.name.charAt(0).toUpperCase() + pokemon.name.slice(1)}</h3>
                    <p class="text-gray-300">$${parseFloat(pokemon.price).toFixed(2)}</p>
                    <a href="/pokemon/${pokemon.id}" class="mt-4 inline-block bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-500 transition-colors">
                        View Details
                    </a>
                `;
                // Add to fragment instead of directly to DOM
                fragment.appendChild(card);
            });

            // Insert the fragment before the observer element
            scrollContainer.insertBefore(fragment, document.getElementById('scrollEndObserver'));

            // After adding new cards, update the cards array and check center card
            cards = Array.from(document.querySelectorAll('.pokemon-card'));
            updateCenterCard();

            offset += limit; // Increment offset for the next load
        } catch (error) {
            console.error('Error loading Pokémon:', error);
        } finally {
            loading = false;
        }
    };

    // Function to determine which card is in the center and highlight it
    const updateCenterCard = () => {
        if (cards.length === 0) return;

        const containerRect = scrollContainer.getBoundingClientRect();
        const containerCenter = containerRect.left + containerRect.width / 2;

        let closestCard = null;
        let closestDistance = Infinity;

        // Find the card closest to the center
        cards.forEach(card => {
            const cardRect = card.getBoundingClientRect();
            const cardCenter = cardRect.left + cardRect.width / 2;
            const distance = Math.abs(cardCenter - containerCenter);

            if (distance < closestDistance) {
                closestDistance = distance;
                closestCard = card;
            }

            // Remove center-pokemon class from all cards
            card.classList.remove('center-pokemon');
        });

        // Add center-pokemon class to the closest card
        if (closestCard) {
            closestCard.classList.add('center-pokemon');
        }
    };

    // Throttle function to limit how often a function runs
    const throttle = (func, limit) => {
        let inThrottle;
        return function () {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    };

    // Throttled version of updateCenterCard
    const throttledUpdateCenter = throttle(updateCenterCard, 100);

    // Intersection Observer to load more Pokémon when the user scrolls to the end
    const observer = new IntersectionObserver(
        (entries) => {
            if (entries[0].isIntersecting && !loading) {
                loadPokemons();
            }
        },
        {
            root: scrollContainer,
            rootMargin: '100px',
            threshold: 0.5,
        }
    );

    // Observe the scroll end element
    const scrollEndObserver = document.getElementById('scrollEndObserver');
    observer.observe(scrollEndObserver);

    // Initial load of Pokémon
    loadPokemons();

    // Improved Drag-to-Scroll Functionality with Gentler Momentum
    let isDragging = false;
    let startX, scrollLeft;

    // Track scroll position to determine velocity
    const trackScrolling = (timestamp) => {
        if (!lastTime) {
            lastTime = timestamp;
            lastScrollLeft = scrollContainer.scrollLeft;
            rafId = requestAnimationFrame(trackScrolling);
            return;
        }

        const deltaTime = timestamp - lastTime;
        const deltaX = scrollContainer.scrollLeft - lastScrollLeft;

        // Calculate new velocity (pixels per millisecond)
        if (deltaTime > 0) {
            velocity = deltaX / deltaTime;
        }

        lastTime = timestamp;
        lastScrollLeft = scrollContainer.scrollLeft;

        // Update center card during scrolling
        throttledUpdateCenter();

        rafId = requestAnimationFrame(trackScrolling);
    };

    // Start tracking scrolling
    requestAnimationFrame(trackScrolling);

    const applyMomentum = () => {
        // If we're already applying momentum or the velocity is too low, stop
        if (isDragging || Math.abs(velocity) < 0.01) {
            cancelAnimationFrame(rafId);
            rafId = null;
            updateCenterCard(); // Final update when scrolling stops
            return;
        }

        // Apply velocity with stronger decay for slower scrolling
        scrollContainer.scrollLeft += velocity * 10; // Reduced for slower scrolling
        velocity *= 0.92; // Stronger decay for faster stopping

        // Update center card during momentum scrolling
        throttledUpdateCenter();

        rafId = requestAnimationFrame(applyMomentum);
    };

    const startDrag = (e) => {
        isDragging = true;
        scrollContainer.style.cursor = 'grabbing';
        startX = e.type.includes('touch') ? e.touches[0].pageX : e.pageX;
        scrollLeft = scrollContainer.scrollLeft;

        // Cancel any ongoing momentum effect
        if (rafId) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }

        // Prevent default behavior to avoid text selection during drag
        e.preventDefault();
    };

    const dragScroll = (e) => {
        if (!isDragging) return;
        e.preventDefault();

        const x = e.type.includes('touch') ? e.touches[0].pageX : e.pageX;
        // Reduce scroll sensitivity - lower multiplier means slower scrolling
        const walk = (x - startX) * 0.8; // Reduced for slower scrolling
        scrollContainer.scrollLeft = scrollLeft - walk;

        // Update center card during manual scrolling
        throttledUpdateCenter();
    };

    const endDrag = (e) => {
        if (!isDragging) return;
        isDragging = false;
        scrollContainer.style.cursor = 'grab';

        // Limit the maximum velocity to prevent extremely fast scrolling
        if (velocity > 0.5) velocity = 0.5;
        if (velocity < -0.5) velocity = -0.5;

        // Start applying momentum based on the tracked velocity
        requestAnimationFrame(applyMomentum);
    };

    // Add event listener for scroll to update center card
    scrollContainer.addEventListener('scroll', throttledUpdateCenter);

    // Add both mouse and touch event listeners for better mobile experience
    scrollContainer.addEventListener('mousedown', startDrag);
    scrollContainer.addEventListener('touchstart', startDrag, { passive: false });

    scrollContainer.addEventListener('mousemove', dragScroll);
    scrollContainer.addEventListener('touchmove', dragScroll, { passive: false });

    scrollContainer.addEventListener('mouseup', endDrag);
    scrollContainer.addEventListener('touchend', endDrag);
    scrollContainer.addEventListener('mouseleave', endDrag);

    // Handle window resize
    window.addEventListener('resize', throttledUpdateCenter);

    // Prevent default browser drag behavior
    scrollContainer.addEventListener('dragstart', (e) => e.preventDefault());
});