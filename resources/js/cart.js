document.addEventListener('DOMContentLoaded', function() {
    // Add hover effect to cart items
    const cartItems = document.querySelectorAll('.cart-item');
    cartItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.classList.add('bg-gray-750');
        });
        item.addEventListener('mouseleave', function() {
            this.classList.remove('bg-gray-750');
        });
    });
    
    // Add smooth removal animation
    const removeForms = document.querySelectorAll('form[action*="cart.remove"]');
    removeForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const item = this.closest('.cart-item');
            item.style.opacity = '0';
            item.style.transform = 'translateX(50px)';
            setTimeout(() => {
                this.submit();
            }, 300);
        });
    });
});