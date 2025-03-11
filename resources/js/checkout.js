document.addEventListener('DOMContentLoaded', function() {
    // Add hover effect for order items
    const orderItems = document.querySelectorAll('.order-item');
    
    // Stagger animation on page load
    orderItems.forEach((item, index) => {
        setTimeout(() => {
            item.style.opacity = 1;
            item.style.transform = 'translateY(0)';
        }, 100 * index);
    });
    
    // Add subtle highlight effect when button is hovered
    const purchaseButton = document.querySelector('form button');
    if (purchaseButton) {
        purchaseButton.addEventListener('mouseenter', function() {
            orderItems.forEach(item => {
                item.classList.add('border-yellow-500');
                setTimeout(() => {
                    item.classList.remove('border-yellow-500');
                }, 300);
            });
        });
    }
});