/**
 * Promotion code handling for the cart page
 */
document.addEventListener('DOMContentLoaded', function () {
    // DOM Elements
    const popupTrigger = document.getElementById('promo-code-popup-trigger');
    const popup = document.getElementById('promo-code-popup');
    const closePopup = document.getElementById('close-promo-code-popup');
    const promoForm = document.getElementById('apply-promo-form');
    const promoInput = document.getElementById('promo');
    const appliedPromoDisplay = document.getElementById('applied-promo');
    const discountAmountElement = document.getElementById('discount-amount');
    const totalAmountElement = document.getElementById('total-amount');
    const appliedPromoElement = document.getElementById('applied-promo');
    if (appliedPromoElement && appliedPromoElement.textContent.trim() !== '') {
        // Show the applied promo indicator
        appliedPromoElement.classList.remove('hidden');
    }

    // Event: Show popup
    popupTrigger?.addEventListener('click', function () {
        popup.classList.remove('hidden');
        popup.classList.add('flex');
    });

    // Event: Close popup
    closePopup?.addEventListener('click', function () {
        popup.classList.add('hidden');
        popup.classList.remove('flex');
    });

    // Event: Close popup when clicking outside
    popup?.addEventListener('click', function (e) {
        if (e.target === popup) {
            popup.classList.add('hidden');
            popup.classList.remove('flex');
        }
    });

    // Event: Handle promo code selection
    document.querySelectorAll('.select-promo-code').forEach(button => {
        button.addEventListener('click', function () {
            const promoCode = this.getAttribute('data-promo-code');

            if (!promoCode) {
                showMessage("Error: Promo code is empty.", 'error');
                return;
            }

            // Update UI
            promoInput.value = promoCode;
            if (appliedPromoDisplay) {
                appliedPromoDisplay.textContent = promoCode;
                appliedPromoDisplay.classList.remove('hidden');
            }

            // Close popup
            popup.classList.add('hidden');
            popup.classList.remove('flex');

            // CSRF Fix: Use the form's native submit instead of fetch
            // This ensures the CSRF token is included properly
            applyPromoCode(promoCode);
        });
    });

    /**
     * Apply a promo code using FormData and XML HTTP Request
     */
    function applyPromoCode(promoCode) {
        // Show loading message
        showMessage("Applying promo code...", 'info');

        // Get the CSRF token from the meta tag
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Create form data object
        const formData = new FormData();
        formData.append('promo_code', promoCode);
        formData.append('_token', token);

        // Create and configure XHR request
        const xhr = new XMLHttpRequest();
        xhr.open('POST', promoForm.action, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'application/json');

        // Handle response
        xhr.onload = function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        // Update UI with discount information
                        discountAmountElement.textContent = `-$${parseFloat(data.discount_amount).toFixed(2)}`;
                        totalAmountElement.textContent = `$${parseFloat(data.new_total).toFixed(2)}`;

                        // Add pulse animation to highlight changes
                        discountAmountElement.classList.add('animate-pulse');
                        totalAmountElement.classList.add('animate-pulse');
                        setTimeout(() => {
                            discountAmountElement.classList.remove('animate-pulse');
                            totalAmountElement.classList.remove('animate-pulse');
                        }, 2000);

                        showMessage(data.message, 'success');
                    } else {
                        showMessage(data.message || 'Error applying promotion code', 'error');
                        appliedPromoDisplay.classList.add('hidden');
                    }
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                    showMessage('An error occurred while applying the promo code.', 'error');
                }
            } else {
                let errorMsg = 'An error occurred while applying the promo code.';
                try {
                    const errorData = JSON.parse(xhr.responseText);
                    errorMsg = errorData.message || errorMsg;
                } catch (e) { }

                showMessage(errorMsg, 'error');
                appliedPromoDisplay.classList.add('hidden');
            }
        };

        // Handle network errors
        xhr.onerror = function () {
            showMessage('Network error. Please try again later.', 'error');
            appliedPromoDisplay.classList.add('hidden');
        };

        // Send the request
        xhr.send(formData);
    }

    /**
     * Show a message to the user
     */
    function showMessage(message, type) {
        // Remove any existing messages
        const existingMessages = document.querySelectorAll('.promo-message');
        existingMessages.forEach(msg => msg.remove());

        // Create message element
        const messageDiv = document.createElement('div');
        messageDiv.className = `promo-message fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 ${type === 'success' ? 'bg-green-500' :
            type === 'error' ? 'bg-red-500' :
                'bg-blue-500'
            } text-white`;

        messageDiv.textContent = message;
        document.body.appendChild(messageDiv);

        // Remove after delay
        setTimeout(() => {
            messageDiv.style.opacity = '0';
            messageDiv.style.transition = 'opacity 0.5s ease';

            setTimeout(() => {
                messageDiv.remove();
            }, 500);
        }, 3000);
    }
});