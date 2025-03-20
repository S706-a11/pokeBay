document.addEventListener('DOMContentLoaded', function () {
    const promoPopupTrigger = document.getElementById('promo-code-popup-trigger');
    const promoPopup = document.getElementById('promo-code-popup');
    const closePromoPopup = document.getElementById('close-promo-code-popup');
    const promoCodeInput = document.getElementById('promo_code_input');
    const appliedPromoElement = document.getElementById('applied-promo');
    const removePromoButton = document.getElementById('remove-promo');
    const selectPromoButtons = document.querySelectorAll('.select-promo-code');
    const applyPromoForm = document.getElementById('apply-promo-form');

    // Clear promo code when the user exits the page
    window.addEventListener('beforeunload', function () {
        fetch('{{ route("cart.clear-promo") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ clear_promo: true })
        }).then(response => {
            if (response.ok) {
                console.log('Promo code cleared successfully.');
            }
        }).catch(error => {
            console.error('Error clearing promo code:', error);
        });
    });

    // Open popup
    promoPopupTrigger.addEventListener('click', function () {
        promoPopup.classList.remove('hidden');
        promoPopup.classList.add('flex');
    });

    // Close popup
    closePromoPopup.addEventListener('click', function () {
        promoPopup.classList.add('hidden');
        promoPopup.classList.remove('flex');
    });

    // Select promo code
    selectPromoButtons.forEach(button => {
        button.addEventListener('click', function () {
            const promoCode = this.getAttribute('data-promo-code');
            promoCodeInput.value = promoCode;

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
                        // Update the UI
                        appliedPromoElement.textContent = promoCode;
                        appliedPromoElement.classList.remove('hidden');
                        removePromoButton.classList.remove('hidden');

                        // Update discount and total
                        document.getElementById('discount-amount').textContent = '-$' + data.discount_amount.toFixed(2);
                        document.getElementById('total-amount').textContent = '$' + data.new_total.toFixed(2);

                        // Show success message
                        const successMessage = document.createElement('div');
                        successMessage.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg';
                        successMessage.textContent = data.message;
                        document.body.appendChild(successMessage);

                        setTimeout(() => {
                            successMessage.remove();
                        }, 3000);
                    } else {
                        // Show error message
                        const errorMessage = document.createElement('div');
                        errorMessage.className = 'fixed bottom-4 right-4 bg-red-500 text-white px-4 py-2 rounded shadow-lg';
                        errorMessage.textContent = data.message;
                        document.body.appendChild(errorMessage);

                        setTimeout(() => {
                            errorMessage.remove();
                        }, 3000);
                    }

                    // Close popup
                    promoPopup.classList.add('hidden');
                    promoPopup.classList.remove('flex');
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        });
    });

    // Remove promo code
    removePromoButton.addEventListener('click', function () {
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
                    // Update the UI
                    appliedPromoElement.textContent = '';
                    appliedPromoElement.classList.add('hidden');
                    removePromoButton.classList.add('hidden');

                    // Update discount and total
                    document.getElementById('discount-amount').textContent = '-$0.00';
                    document.getElementById('total-amount').textContent = '$' + data.new_total.toFixed(2);

                    // Show success message
                    const successMessage = document.createElement('div');
                    successMessage.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow-lg';
                    successMessage.textContent = data.message;
                    document.body.appendChild(successMessage);

                    setTimeout(() => {
                        successMessage.remove();
                    }, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    });

    // Close popup when clicking outside
    window.addEventListener('click', function (event) {
        if (event.target === promoPopup) {
            promoPopup.classList.add('hidden');
            promoPopup.classList.remove('flex');
        }
    });
});