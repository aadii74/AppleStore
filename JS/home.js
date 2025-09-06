document.addEventListener("DOMContentLoaded", function () {
    const sliders = document.querySelectorAll('.slider-container');

    sliders.forEach((sliderContainer) => {
        const prevBtn = sliderContainer.parentElement.querySelector('.prev-btn');
        const nextBtn = sliderContainer.parentElement.querySelector('.next-btn');
        const sliderContent = sliderContainer.querySelector('.slider-content');
        const sliderItems = sliderContainer.querySelectorAll('.slider-item');

        let currentIndex = 0;
        const totalItems = sliderItems.length;

        if (totalItems === 0) {
            prevBtn.style.display = 'none';
            nextBtn.style.display = 'none';
            return;
        }

        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % totalItems;
            updateSliderPosition();
        });

        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + totalItems) % totalItems;
            updateSliderPosition();
        });

        function updateSliderPosition() {
            const itemWidth = sliderItems[0].clientWidth;
            const gap = 15; // Adjust this if your margin is different
            const offset = -(itemWidth + gap) * currentIndex;
            sliderContent.style.transform = `translateX(${offset}px)`;
            sliderContent.style.transition = "transform 0.4s ease-in-out";
        }
    });
});




/*Add to Cart Function */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize cart from localStorage or create empty array
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    // Update cart badge on page load
    updateCartBadge();
    
    // Add click event to all "Add to Cart" buttons
    const addToCartButtons = document.querySelectorAll('.cart-icon1');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            
            // Get product details from the parent slider-item
            const productItem = this.closest('.slider-item');
            const productName = productItem.querySelector('.sliderp').textContent;
            const productPrice = productItem.querySelector('.priceOfProduct').textContent;
            const productImage = productItem.querySelector('.product-img').src;
            
            // Check if product already exists in cart
            const existingProduct = cart.find(item => item.name === productName);
            
            if (existingProduct) {
                // Increase quantity if product already in cart
                existingProduct.quantity += 1;
            } else {
                // Add new product to cart
                cart.push({
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    quantity: 1
                });
            }
            
            // Save to localStorage and update UI
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartBadge();
            
            // Show feedback to user
            showAddToCartFeedback(productName);
        });
    });
    
    // Cart icon click handler (main cart in header)
    const mainCartIcon = document.querySelector('.fa-cart-shopping');
    if (mainCartIcon) {
        mainCartIcon.addEventListener('click', function() {
            showCartContents();
        });
    }
    
    // Function to show cart contents in a modal
    function showCartContents() {
        // Create modal overlay
        const overlay = document.createElement('div');
        overlay.className = 'cart-overlay';
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.backgroundColor = 'rgba(0,0,0,0.7)';
        overlay.style.zIndex = '1000';
        overlay.style.display = 'flex';
        overlay.style.justifyContent = 'center';
        overlay.style.alignItems = 'center';
        
        // Create modal content
        const modal = document.createElement('div');
        modal.className = 'cart-modal';
        modal.style.backgroundColor = 'white';
        modal.style.padding = '20px';
        modal.style.borderRadius = '10px';
        modal.style.maxWidth = '600px';
        modal.style.width = '90%';
        modal.style.maxHeight = '80vh';
        modal.style.overflowY = 'auto';
        
        // Add close button
        const closeButton = document.createElement('button');
        closeButton.textContent = '×';
        closeButton.style.position = 'absolute';
        closeButton.style.top = '10px';
        closeButton.style.right = '10px';
        closeButton.style.background = 'none';
        closeButton.style.border = 'none';
        closeButton.style.fontSize = '24px';
        closeButton.style.cursor = 'pointer';
        closeButton.addEventListener('click', () => overlay.remove());
        
        // Add title
        const title = document.createElement('h2');
        title.textContent = 'Your Shopping Cart';
        title.style.textAlign = 'center';
        title.style.marginBottom = '20px';
        
        modal.appendChild(closeButton);
        modal.appendChild(title);
        
        // Check if cart is empty
        if (cart.length === 0) {
            const emptyMessage = document.createElement('p');
            emptyMessage.textContent = 'Your cart is empty';
            emptyMessage.style.textAlign = 'center';
            modal.appendChild(emptyMessage);
        } else {
            // Create cart items container
            const itemsContainer = document.createElement('div');
            
            // Add each cart item
            cart.forEach(item => {
                const itemElement = document.createElement('div');
                itemElement.style.display = 'flex';
                itemElement.style.alignItems = 'center';
                itemElement.style.marginBottom = '15px';
                itemElement.style.paddingBottom = '15px';
                itemElement.style.borderBottom = '1px solid #eee';
                
                // Item image
                const img = document.createElement('img');
                img.src = item.image;
                img.style.width = '80px';
                img.style.height = '80px';
                img.style.objectFit = 'contain';
                img.style.marginRight = '15px';
                
                // Item details
                const details = document.createElement('div');
                details.style.flexGrow = '1';
                
                const name = document.createElement('h3');
                name.textContent = item.name;
                name.style.margin = '0 0 5px 0';
                
                const price = document.createElement('p');
                price.textContent = item.price;
                price.style.margin = '0 0 5px 0';
                price.style.fontWeight = 'bold';
                
                const quantity = document.createElement('p');
                quantity.textContent = `Quantity: ${item.quantity}`;
                quantity.style.margin = '0';
                
                // Remove button
                const removeBtn = document.createElement('button');
                removeBtn.textContent = 'Remove';
                removeBtn.style.marginLeft = '10px';
                removeBtn.style.padding = '5px 10px';
                removeBtn.style.backgroundColor = '#ff4444';
                removeBtn.style.color = 'white';
                removeBtn.style.border = 'none';
                removeBtn.style.borderRadius = '4px';
                removeBtn.style.cursor = 'pointer';
                removeBtn.addEventListener('click', () => {
                    removeItemFromCart(item.name);
                    overlay.remove();
                    showCartContents(); // Refresh the cart view
                });
                
                details.appendChild(name);
                details.appendChild(price);
                details.appendChild(quantity);
                
                itemElement.appendChild(img);
                itemElement.appendChild(details);
                itemElement.appendChild(removeBtn);
                
                itemsContainer.appendChild(itemElement);
            });
            
            // Total price
            const total = document.createElement('div');
            total.style.marginTop = '20px';
            total.style.paddingTop = '15px';
            total.style.borderTop = '2px solid #333';
            total.style.textAlign = 'right';
            total.style.fontWeight = 'bold';
            
            const totalPrice = cart.reduce((sum, item) => {
                const price = parseFloat(item.price.replace(/[^0-9.-]+/g,""));
                return sum + (price * item.quantity);
            }, 0);
            
            total.textContent = `Total: ₹${totalPrice.toFixed(2)}`;
            
            // Checkout button
            const checkoutBtn = document.createElement('button');
            checkoutBtn.textContent = 'Proceed to Checkout';
            checkoutBtn.style.display = 'block';
            checkoutBtn.style.width = '100%';
            checkoutBtn.style.padding = '10px';
            checkoutBtn.style.marginTop = '15px';
            checkoutBtn.style.backgroundColor = '#4CAF50';
            checkoutBtn.style.color = 'white';
            checkoutBtn.style.border = 'none';
            checkoutBtn.style.borderRadius = '4px';
            checkoutBtn.style.cursor = 'pointer';
            checkoutBtn.addEventListener('click', () => {
                // alert('Checkout functionality would go here!');
                window.open('checkout.php', '_blank');

            });
            
            modal.appendChild(itemsContainer);
            modal.appendChild(total);
            modal.appendChild(checkoutBtn);
        }
        
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
        
        // Close modal when clicking outside
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                overlay.remove();
            }
        });
    }
    
    // Function to remove item from cart
    function removeItemFromCart(productName) {
        cart = cart.filter(item => item.name !== productName);
        localStorage.setItem('cart', JSON.stringify(cart));
        updateCartBadge();
    }
    
    // Function to update cart badge
    function updateCartBadge() {
        const badge = document.querySelector('.cart-badge');
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        
        if (totalItems > 0) {
            badge.textContent = totalItems;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }
    
    // Function to show feedback when product is added
    function showAddToCartFeedback(productName) {
        // Create feedback element
        const feedback = document.createElement('div');
        feedback.className = 'cart-feedback';
        feedback.innerHTML = `
            <span>${productName} added to cart!</span>
        `;
        
        // Style the feedback
        feedback.style.position = 'fixed';
        feedback.style.bottom = '20px';
        feedback.style.right = '20px';
        feedback.style.backgroundColor = '#4CAF50';
        feedback.style.color = 'white';
        feedback.style.padding = '15px';
        feedback.style.borderRadius = '5px';
        feedback.style.zIndex = '1000';
        feedback.style.boxShadow = '0 4px 8px rgba(0,0,0,0.2)';
        feedback.style.animation = 'slideIn 0.5s, fadeOut 0.5s 2.5s';
        
        // Add to body
        document.body.appendChild(feedback);
        
        // Remove after animation
        setTimeout(() => {
            feedback.remove();
        }, 3000);
    }
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
    `;
    document.head.appendChild(style);
    
    // Slider functionality
    const sliderContainers = document.querySelectorAll('.slider-container');
    sliderContainers.forEach(container => {
        const prevBtn = container.querySelector('.prev-btn');
        const nextBtn = container.querySelector('.next-btn');
        const sliderContent = container.querySelector('.slider-content');
        let scrollAmount = 0;
        const scrollStep = 300;
        
        nextBtn.addEventListener('click', () => {
            scrollAmount += scrollStep;
            if (scrollAmount > sliderContent.scrollWidth - sliderContent.clientWidth) {
                scrollAmount = sliderContent.scrollWidth - sliderContent.clientWidth;
            }
            sliderContent.scrollTo({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
        
        prevBtn.addEventListener('click', () => {
            scrollAmount -= scrollStep;
            if (scrollAmount < 0) scrollAmount = 0;
            sliderContent.scrollTo({
                left: scrollAmount,
                behavior: 'smooth'
            });
        });
    });
});