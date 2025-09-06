document.addEventListener('DOMContentLoaded', function() {
    // Load cart items from localStorage
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const summaryItems = document.getElementById('summaryItems');
    const subtotalElement = document.getElementById('subtotal');
    const taxElement = document.getElementById('tax');
    const totalElement = document.getElementById('total');
    
    // Display cart items in order summary
    function displayCartItems() {
        summaryItems.innerHTML = '';
        
        if (cart.length === 0) {
            summaryItems.innerHTML = '<p>Your cart is empty</p>';
            return;
        }
        
        let subtotal = 0;
        
        cart.forEach(item => {
            const price = parseFloat(item.price.replace(/[^0-9.-]+/g, ""));
            const itemTotal = price * item.quantity;
            subtotal += itemTotal;
            
            const itemElement = document.createElement('div');
            itemElement.className = 'summary-item';
            itemElement.innerHTML = `
                <img src="${item.image}" alt="${item.name}">
                <div class="item-details">
                    <h4>${item.name}</h4>
                    <p>Qty: ${item.quantity}</p>
                </div>
                <div class="item-price">₹${itemTotal.toFixed(2)}</div>
            `;
            
            summaryItems.appendChild(itemElement);
        });
        
        // Calculate totals
        const tax = subtotal * 0.18; // 18% tax
        const total = subtotal + tax;
        
        subtotalElement.textContent = `₹${subtotal.toFixed(2)}`;
        taxElement.textContent = `₹${tax.toFixed(2)}`;
        totalElement.textContent = `₹${total.toFixed(2)}`;
        
        // Update cart badge
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        const badge = document.querySelector('.cart-badge');
        badge.textContent = totalItems;
        badge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
    
    // Handle form submission
    const shippingForm = document.getElementById('shippingForm');
    if (shippingForm) {
        shippingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Here you would typically process the payment
            // For this example, we'll just show an alert
            alert('Order placed successfully!');
            
            // Clear the cart
            localStorage.removeItem('cart');
            
            // Redirect to confirmation page
            window.location.href = 'shop.php';
        });
    }
    
    // Initialize the page
    displayCartItems();
});




