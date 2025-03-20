document.addEventListener('DOMContentLoaded', function () {
    // Get all required elements
    const promoPopupTrigger = document.getElementById('promo-code-popup-trigger');
    const promoPopup = document.getElementById('promo-code-popup');
    const closePromoPopup = document.getElementById('close-promo-code-popup');
    const promoInput = document.getElementById('promo');
    const applyPromoForm = document.getElementById('apply-promo-form');
    const appliedPromoSpan = document.getElementById('applied-promo');
    const removePromoBtn = document.getElementById('remove-promo');
    const discountAmount = document.getElementById('discount-amount');
    const totalAmount = document.getElementById('total-amount');

    // Open Popup
    if (promoPopupTrigger) {
        promoPopupTrigger.addEventListener('click', function () {
            promoPopup.classList.remove('hidden');
            promoPopup.classList.add('flex');
        });
    }

    // Close Popup
    if (closePromoPopup) {
        closePromoPopup.addEventListener('click', function () {
            promoPopup.classList.add('hidden');
            promoPopup.classList.remove('flex');
        });
    }

    // Handle promo code selection
    const selectPromoButtons = document.querySelectorAll('.select-promo-code');
    selectPromoButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const promoCode = this.getAttribute('data-promo-code');
            promoInput.value = promoCode;

            // Get the CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Create FormData object
            const formData = new FormData(applyPromoForm);

            // Send AJAX request
            fetch(applyPromoForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (data.success) {
                        // Update UI with success
                        appliedPromoSpan.textContent = promoCode;
                        appliedPromoSpan.classList.remove('hidden');
                        removePromoBtn.classList.remove('hidden');

                        // Update discount and total
                        if (discountAmount) {
                            discountAmount.textContent = `-$${data.discount_amount.toFixed(2)}`;
                            discountAmount.classList.add('text-green-400');
                            setTimeout(() => {
                                discountAmount.classList.remove('text-green-400');
                            }, 1500);
                        }

                        if (totalAmount) {
                            totalAmount.textContent = `$${data.new_total.toFixed(2)}`;
                            totalAmount.classList.add('animate-pulse');
                            setTimeout(() => {
                                totalAmount.classList.remove('animate-pulse');
                            }, 1500);
                        }
                    } else {
                        // Show error message
                        alert(data.message || 'Failed to apply promo code');
                    }
                })
                .catch(function (error) {
                    console.error('Error:', error);
                    alert('An error occurred while applying the promo code');
                });

            // Hide popup
            promoPopup.classList.add('hidden');
            promoPopup.classList.remove('flex');
        });
    });

    // Handle remove promo code
    if (removePromoBtn) {
        removePromoBtn.addEventListener('click', function () {
            // Get the CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            // Create FormData
            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('remove_promo', 'true');

            // Send AJAX request
            fetch(applyPromoForm.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: formData
            })
                .then(function (response) {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(function (data) {
                    if (data.success) {
                        // Update UI
                        appliedPromoSpan.textContent = '';
                        appliedPromoSpan.classList.add('hidden');
                        removePromoBtn.classList.add('hidden');
                        promoInput.value = '';

                        // Reset discount and update total
                        if (discountAmount) {
                            discountAmount.textContent = '-$0.00';
                        }

                        if (totalAmount) {
                            totalAmount.textContent = `$${data.new_total.toFixed(2)}`;
                            totalAmount.classList.add('animate-pulse');
                            setTimeout(() => {
                                totalAmount.classList.remove('animate-pulse');
                            }, 1500);
                        }
                    } else {
                        alert(data.message || 'Failed to remove promo code');
                    }
                })
                .catch(function (error) {
                    console.error('Error:', error);
                    alert('An error occurred while removing the promo code');
                });
        });
    }

    // Close popup when clicking outside
    window.addEventListener('click', function (event) {
        if (event.target === promoPopup) {
            promoPopup.classList.add('hidden');
            promoPopup.classList.remove('flex');
        }
    });
});