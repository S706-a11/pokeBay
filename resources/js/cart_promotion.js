document.addEventListener('DOMContentLoaded', function () {
    const promoPopupTrigger = document.getElementById('promo-code-popup-trigger');
    const promoPopup = document.getElementById('promo-code-popup');
    const closePromoPopup = document.getElementById('close-promo-code-popup');
    const promoCodeInput = document.getElementById('promo_code_input');
    const appliedPromoElement = document.getElementById('applied-promo');
    const removePromoButton = document.getElementById('remove-promo');
    const selectPromoButtons = document.querySelectorAll('.select-promo-code');
    const applyPromoForm = document.getElementById('apply-promo-form');

    // Fix popup positioning - ensure it's centered
    function fixPopupPosition() {
        // Make sure popup has the correct positioning classes
        promoPopup.classList.add('fixed', 'inset-0', 'flex', 'items-center', 'justify-center');

        // Check if popup content is properly positioned
        const popupContent = promoPopup.querySelector('div');
        if (popupContent) {
            // Center the popup content
            popupContent.classList.add('mx-auto');

            // Make sure it has appropriate max-width and height
            popupContent.classList.add('max-w-md', 'w-full');
        }
    }

    // Run once to ensure correct initial setup
    fixPopupPosition();

    // Animation functions
    function showPopup() {
        promoPopup.classList.remove('hidden');
        promoPopup.classList.add('flex', 'items-center', 'justify-center');
        // Add animation effect
        setTimeout(() => {
            promoPopup.classList.remove('opacity-0', 'scale-95');
            promoPopup.classList.add('opacity-100', 'scale-100');
        }, 10);
    }

    function hidePopup() {
        // Add animation effect
        promoPopup.classList.remove('opacity-100', 'scale-100');
        promoPopup.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            promoPopup.classList.add('hidden');
            promoPopup.classList.remove('flex');
        }, 300);
    }

    // Clear promo code when the user exits the page
    window.addEventListener('beforeunload', function () {
        fetch('/cart/clear-promo', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ clear_promo: true })
        }).catch(error => {
            console.error('Error clearing promo code:', error);
        });
    });

    // Open popup with animation
    promoPopupTrigger.addEventListener('click', function () {
        showPopup();
        // Double-check positioning when showing
        fixPopupPosition();
    });

    // Close popup with animation
    closePromoPopup.addEventListener('click', hidePopup);

    // Add hover effects to promo code items
    const promoItems = document.querySelectorAll('#promo-code-popup li');
    promoItems.forEach(item => {
        item.addEventListener('mouseenter', function () {
            this.classList.add('transform', 'scale-105', 'shadow-lg');
        });
        item.addEventListener('mouseleave', function () {
            this.classList.remove('transform', 'scale-105', 'shadow-lg');
        });
    });

    // Select promo code with visual feedback
    selectPromoButtons.forEach(button => {
        button.addEventListener('click', function () {
            // Add loading state
            this.innerHTML = '<svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
            this.disabled = true;

            const promoCode = this.getAttribute('data-promo-code');
            promoCodeInput.value = promoCode;

            // Apply highlight to selected code
            promoItems.forEach(item => {
                item.classList.remove('border-green-500', 'bg-gray-700');
            });
            this.closest('li').classList.add('border-green-500', 'bg-gray-700');

            // Submit form via AJAX
            const formData = new FormData();
            formData.append('promo_code', promoCode);
            formData.append('_token', document.querySelector('input[name="_token"]').value);

            fetch(applyPromoForm.action, {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update the UI with animation
                        appliedPromoElement.textContent = promoCode;
                        appliedPromoElement.classList.remove('hidden');
                        appliedPromoElement.classList.add('animate-pulse');
                        setTimeout(() => {
                            appliedPromoElement.classList.remove('animate-pulse');
                        }, 1500);

                        removePromoButton.classList.remove('hidden');

                        const discount = parseFloat(data.discount_amount) || 0;
                        const total = parseFloat(data.new_total) || 0;

                        // Animate discount change
                        const discountElement = document.getElementById('discount-amount');
                        discountElement.classList.add('animate-pulse', 'text-green-400');
                        discountElement.textContent = '-$' + discount.toFixed(2);

                        // Animate total change
                        const totalElement = document.getElementById('total-amount');
                        totalElement.classList.add('animate-pulse');
                        totalElement.textContent = '$' + total.toFixed(2);

                        setTimeout(() => {
                            discountElement.classList.remove('animate-pulse', 'text-green-400');
                            totalElement.classList.remove('animate-pulse');
                        }, 1500);

                        // Show success toast notification
                        showToast(data.message, 'success');
                    } else {
                        // Show error toast notification
                        showToast(data.message, 'error');
                    }

                    // Close popup with animation
                    hidePopup();
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('An error occurred. Please try again.', 'error');
                })
                .finally(() => {
                    // Reset button
                    this.innerHTML = 'Use';
                    this.disabled = false;
                });
        });
    });

    // Remove promo code with animation
    removePromoButton.addEventListener('click', function () {
        // Add loading effect
        this.innerHTML = '<svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
        this.disabled = true;

        const formData = new FormData();
        formData.append('remove_promo', true);
        formData.append('_token', document.querySelector('input[name="_token"]').value);

        fetch(applyPromoForm.action, {
            method: 'POST',
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Animate removal
                    appliedPromoElement.classList.add('animate-pulse');

                    setTimeout(() => {
                        // Update the UI
                        appliedPromoElement.textContent = '';
                        appliedPromoElement.classList.add('hidden');
                        appliedPromoElement.classList.remove('animate-pulse');
                        removePromoButton.classList.add('hidden');
                    }, 300);

                    // Update discount and total with animation
                    const discountElement = document.getElementById('discount-amount');
                    const totalElement = document.getElementById('total-amount');

                    discountElement.classList.add('animate-pulse');
                    totalElement.classList.add('animate-pulse');

                    discountElement.textContent = '-$0.00';
                    totalElement.textContent = '$' + data.new_total.toFixed(2);

                    setTimeout(() => {
                        discountElement.classList.remove('animate-pulse');
                        totalElement.classList.remove('animate-pulse');
                    }, 1500);

                    // Show success notification
                    showToast(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button
                this.innerHTML = 'Remove';
                this.disabled = false;
            });
    });

    // Close popup when clicking outside
    window.addEventListener('click', function (event) {
        if (event.target === promoPopup) {
            hidePopup();
        }
    });

    // Handle window resize to ensure popup stays centered
    window.addEventListener('resize', fixPopupPosition);

    // Toast notification function
    function showToast(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `fixed bottom-4 right-4 px-4 py-3 rounded-lg shadow-lg flex items-center z-50 transform transition-transform duration-300 translate-y-20 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } text-white`;

        const icon = type === 'success'
            ? '<svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>'
            : '<svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';

        toast.innerHTML = icon + message;
        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-y-20');
        }, 10);

        // Animate out and remove
        setTimeout(() => {
            toast.classList.add('translate-y-20');
            setTimeout(() => {
                toast.remove();
            }, 300);
        }, 3000);
    }
});