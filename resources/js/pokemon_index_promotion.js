document.addEventListener('DOMContentLoaded', function () {
    // Elements
    const promotionsGridView = document.getElementById('promotions-grid-view');
    const promotionsCompactView = document.getElementById('promotions-compact-view');
    const showMoreButton = document.getElementById('show-more-promotions');
    const showMoreContainer = document.getElementById('show-more-container');
    const searchInput = document.getElementById('promotionSearchInput');
    const categoryButtons = document.querySelectorAll('.promotion-category-btn');
    const viewButtons = document.querySelectorAll('.promotion-view-btn');

    // Get all promotion cards (for both views)
    const regularCards = document.querySelectorAll('.promotion-card');
    const compactCards = document.querySelectorAll('.promotion-compact-card');
    const hiddenCards = document.querySelectorAll('.initial-hidden');

    // Set up show more functionality
    let isExpanded = false;

    // Hide the show more button if there aren't enough promotions
    if (hiddenCards.length === 0) {
        showMoreContainer.classList.add('hidden');
    }

    // Show more button event listener
    if (showMoreButton) {
        showMoreButton.addEventListener('click', function () {
            isExpanded = !isExpanded;

            hiddenCards.forEach(card => {
                card.classList.toggle('hidden');
            });

            // Toggle button text and icons
            document.querySelector('.show-text').classList.toggle('hidden');
            document.querySelector('.hide-text').classList.toggle('hidden');
            document.querySelector('.show-icon').classList.toggle('hidden');
            document.querySelector('.hide-icon').classList.toggle('hidden');
        });
    }

    // Search functionality
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase().trim();
            filterPromotions(searchTerm);
        });
    }

    // Category filter functionality
    categoryButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Visual indicator of selected button
            categoryButtons.forEach(btn => {
                btn.classList.remove('bg-yellow-400', 'text-gray-900');
                btn.classList.add('bg-gray-700', 'text-gray-300');
            });
            this.classList.remove('bg-gray-700', 'text-gray-300');
            this.classList.add('bg-yellow-400', 'text-gray-900');

            // Filter by category
            const category = this.getAttribute('data-category');
            filterPromotionsByCategory(category);
        });
    });

    // View toggle functionality
    viewButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Visual indicator of selected view
            viewButtons.forEach(btn => {
                btn.classList.remove('bg-yellow-400', 'text-gray-900');
                btn.classList.add('bg-gray-700', 'text-gray-400');
            });
            this.classList.remove('bg-gray-700', 'text-gray-400');
            this.classList.add('bg-yellow-400', 'text-gray-900');

            // Toggle views
            const viewType = this.getAttribute('data-view');
            if (viewType === 'grid') {
                promotionsGridView.classList.remove('hidden');
                promotionsCompactView.classList.add('hidden');
            } else {
                promotionsGridView.classList.add('hidden');
                promotionsCompactView.classList.remove('hidden');
            }
        });
    });

    // Filter promotions based on search term
    function filterPromotions(searchTerm) {
        const allPromotionElements = [...regularCards, ...compactCards];

        allPromotionElements.forEach(card => {
            const code = card.getAttribute('data-code').toLowerCase();
            const description = card.getAttribute('data-description').toLowerCase();

            if (code.includes(searchTerm) || description.includes(searchTerm)) {
                card.classList.remove('hidden');
            } else {
                card.classList.add('hidden');
            }
        });

        // Check if we need to show the "no results" message
        checkEmptyResults();
    }

    // Filter promotions based on category
    function filterPromotionsByCategory(category) {
        const allPromotionElements = [...regularCards, ...compactCards];

        if (category === 'all') {
            allPromotionElements.forEach(card => {
                card.classList.remove('hidden');

                // Re-apply the initial hidden state for non-expanded view
                if (!isExpanded && card.classList.contains('initial-hidden')) {
                    card.classList.add('hidden');
                }
            });
        } else {
            allPromotionElements.forEach(card => {
                const cardCategories = card.getAttribute('data-category');

                if (cardCategories.includes(category)) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        }

        // Check if we need to show the "no results" message
        checkEmptyResults();
    }

    // Check if there are any visible results
    function checkEmptyResults() {
        const gridHasVisibleCards = Array.from(regularCards).some(card => !card.classList.contains('hidden'));
        const compactHasVisibleCards = Array.from(compactCards).some(card => !card.classList.contains('hidden'));

        // Add or remove "no results" message as needed
        let gridNoResults = promotionsGridView.querySelector('.no-results-message');
        let compactNoResults = promotionsCompactView.querySelector('.no-results-message');

        if (!gridHasVisibleCards) {
            if (!gridNoResults) {
                gridNoResults = document.createElement('div');
                gridNoResults.className = 'col-span-full text-center text-gray-400 py-12 no-results-message';
                gridNoResults.textContent = 'No matching promotion codes found.';
                promotionsGridView.appendChild(gridNoResults);
            }
        } else if (gridNoResults) {
            gridNoResults.remove();
        }

        if (!compactHasVisibleCards) {
            if (!compactNoResults) {
                compactNoResults = document.createElement('div');
                compactNoResults.className = 'col-span-full text-center text-gray-400 py-12 no-results-message';
                compactNoResults.textContent = 'No matching promotion codes found.';
                promotionsCompactView.appendChild(compactNoResults);
            }
        } else if (compactNoResults) {
            compactNoResults.remove();
        }

        // Hide show more button when filtering
        if (searchInput.value.trim() !== '' || document.querySelector('.promotion-category-btn.bg-yellow-400').getAttribute('data-category') !== 'all') {
            showMoreContainer.classList.add('hidden');
        } else {
            showMoreContainer.classList.remove('hidden');
            // But still hide it if there aren't enough cards
            if (hiddenCards.length === 0) {
                showMoreContainer.classList.add('hidden');
            }
        }
    }

    // Collect button functionality (this extends your existing code)
    document.querySelectorAll('.collect-promotion-button').forEach(button => {
        button.addEventListener('click', async function (event) {
            event.preventDefault(); // Prevent the default form submission

            const promotionCode = this.dataset.promotionCode;
            const form = document.getElementById(`collect-promotion-form-${promotionCode}`) ||
                document.getElementById(`collect-promotion-compact-form-${promotionCode}`);
            const url = form.action;
            const formData = new FormData(form);

            try {
                // Send the AJAX request
                const response = await fetch(url, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}', // Include CSRF token
                        'Accept': 'application/json', // Expect JSON response
                    },
                });

                // Parse the JSON response
                const data = await response.json();

                if (data.success) {
                    // Update all buttons with the same promotion code
                    document.querySelectorAll(`[data-promotion-code="${promotionCode}"]`).forEach(btn => {
                        btn.disabled = true;
                        // For regular buttons
                        if (btn.parentElement.id.includes('collect-promotion-form')) {
                            btn.textContent = 'Collected';
                            btn.classList.remove('bg-yellow-400', 'hover:bg-yellow-500');
                            btn.classList.add('bg-gray-700', 'text-gray-400', 'cursor-not-allowed');
                        }
                        // For compact buttons
                        else {
                            btn.textContent = 'Collected';
                            btn.classList.remove('bg-yellow-400', 'hover:bg-yellow-500');
                            btn.classList.add('bg-gray-700', 'text-gray-400', 'cursor-not-allowed');
                        }
                    });

                    // Show a success message using SweetAlert2
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: data.message || 'Promotion code collected successfully!',
                        timer: 3000, // Auto-close after 3 seconds
                        showConfirmButton: false,
                    });
                } else {
                    // Show an error message using SweetAlert2
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message || 'Failed to collect promotion code.',
                        timer: 3000, // Auto-close after 3 seconds
                        showConfirmButton: false,
                    });
                }
            } catch (error) {
                console.error('Error:', error);

                // Show a generic error message using SweetAlert2
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again.',
                    timer: 3000, // Auto-close after 3 seconds
                    showConfirmButton: false,
                });
            }
        });
    });
});