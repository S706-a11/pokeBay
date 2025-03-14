document.addEventListener('DOMContentLoaded', function () {
    const popupTrigger = document.getElementById('promo-code-popup-trigger');
    const popup = document.getElementById('promo-code-popup');
    const closePopup = document.getElementById('close-promo-code-popup');
    const promoForm = document.getElementById('apply-promo-form');
    const promoInput = document.getElementById('promo');

    // Show popup when the trigger button is clicked
    popupTrigger.addEventListener('click', function () {
        popup.classList.remove('hidden');
    });

    // Hide popup when the close button is clicked
    closePopup.addEventListener('click', function () {
        popup.classList.add('hidden');
    });

    // Handle promo code selection
    document.querySelectorAll('.select-promo-code').forEach(button => {
        button.addEventListener('click', function () {
            const promoCode = this.dataset.promoCode;

            // Set the selected promo code in the hidden input field
            promoInput.value = promoCode;

            // Submit the form
            promoForm.submit();
        });
    });
});
