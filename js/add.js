document.addEventListener("DOMContentLoaded", function() {
    const cart = [];
    const cartElement = document.getElementById('cart');
    const checkoutBtn = document.getElementById('checkout-btn');
    const cartInput = document.getElementById('cart-input');
    
    // Add event listener to all 'add-to-cart' buttons
    document.querySelectorAll('.add-to-cart').forEach(button => {
        button.addEventListener('click', function() {
            const bookId = this.getAttribute('data-id');
            const bookName = this.getAttribute('data-name');
            const bookPrice = parseFloat(this.getAttribute('data-price'));
            
            // Add item to the cart
            cart.push({ id: bookId, name: bookName, price: bookPrice });
            updateCart();
        });
    });

    // Update cart display and enable checkout button
    function updateCart() {
        cartElement.innerHTML = '';
        if (cart.length === 0) {
            cartElement.innerHTML = '<p>Your cart is empty.</p>';
            checkoutBtn.disabled = true;
        } else {
            cartElement.innerHTML = '<ul>' + cart.map(item => `<li>${item.name} - $${item.price.toFixed(2)}</li>`).join('') + '</ul>';
            checkoutBtn.disabled = false;
        }

        // Update hidden input field for the checkout form
        cartInput.value = JSON.stringify(cart);
    }
});
