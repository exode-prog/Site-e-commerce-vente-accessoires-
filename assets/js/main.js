// Main JavaScript File
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    initMobileMenu();
    
    // Cart Functionality
    initCart();
    
    // Product Interactions
    initProductInteractions();
    
    // Search Functionality
    initSearch();
    
    // Animations on Scroll
    initScrollAnimations();
});

// Mobile Menu Functionality
function initMobileMenu() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileNav = document.querySelector('.mobile-nav');
    const closeCart = document.querySelector('.close-cart');
    const cartSidebar = document.querySelector('.cart-sidebar');
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            mobileNav.classList.toggle('active');
            this.classList.toggle('active');
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.mobile-nav') && !event.target.closest('.mobile-menu-toggle')) {
            mobileNav.classList.remove('active');
            mobileToggle.classList.remove('active');
        }
    });
}

// Cart Functionality
function initCart() {
    const cartBtn = document.querySelector('.cart-btn');
    const cartSidebar = document.querySelector('.cart-sidebar');
    const closeCart = document.querySelector('.close-cart');
    
    if (cartBtn && cartSidebar) {
        cartBtn.addEventListener('click', function() {
            cartSidebar.classList.add('active');
            updateCartDisplay();
        });
    }
    
    if (closeCart && cartSidebar) {
        closeCart.addEventListener('click', function() {
            cartSidebar.classList.remove('active');
        });
    }
    
    // Close cart when clicking outside
    document.addEventListener('click', function(event) {
        if (!event.target.closest('.cart-sidebar') && !event.target.closest('.cart-btn')) {
            cartSidebar.classList.remove('active');
        }
    });
}

// Update Cart Display
function updateCartDisplay() {
    const cartItems = document.querySelector('.cart-items');
    const cartCount = document.querySelector('.cart-count');
    const totalPrice = document.querySelector('.total-price');
    
    // Get cart from sessionStorage or initialize empty
    let cart = JSON.parse(sessionStorage.getItem('cart')) || {
        items: [],
        summary: {
            subtotal: 0,
            shipping: 0,
            discount: 0,
            total: 0
        }
    };
    
    // Update cart count
    const itemCount = cart.items.reduce((total, item) => total + item.quantity, 0);
    cartCount.textContent = itemCount;
    
    // Update cart items display
    if (cartItems) {
        if (cart.items.length === 0) {
            cartItems.innerHTML = '<p class="empty-cart">Votre panier est vide</p>';
        } else {
            cartItems.innerHTML = cart.items.map(item => `
                <div class="cart-item">
                    <img src="assets/images/products/${item.image}" alt="${item.name}">
                    <div class="cart-item-info">
                        <h4>${item.name}</h4>
                        <p>Taille: ${item.size} | Couleur: ${item.color}</p>
                        <div class="cart-item-price">
                            <span>${item.price}€ x ${item.quantity}</span>
                            <strong>${(item.price * item.quantity).toFixed(2)}€</strong>
                        </div>
                    </div>
                    <button class="remove-item" data-item-id="${item.id}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `).join('');
            
            // Add event listeners to remove buttons
            document.querySelectorAll('.remove-item').forEach(button => {
                button.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-item-id');
                    removeFromCart(itemId);
                });
            });
        }
    }
    
    // Update total price
    if (totalPrice) {
        totalPrice.textContent = cart.summary.total.toFixed(2) + '€';
    }
}

// Add to Cart Functionality
function initProductInteractions() {
    // Add to cart buttons
    document.querySelectorAll('.add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productCard = this.closest('.product-card');
            const productId = productCard.getAttribute('data-product-id');
            const productName = productCard.querySelector('.product-name').textContent;
            const productPrice = parseFloat(productCard.querySelector('.current-price').textContent);
            const productImage = productCard.querySelector('.product-image img').src.split('/').pop();
            
            addToCart({
                id: productId + '-default',
                productId: productId,
                name: productName,
                price: productPrice,
                image: productImage,
                size: 'M',
                color: 'Default',
                quantity: 1
            });
            
            // Show confirmation
            showNotification('Produit ajouté au panier!', 'success');
        });
    });
    
    // Quick view buttons
    document.querySelectorAll('.quick-view-btn').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-product-id');
            openQuickView(productId);
        });
    });
    
    // Wishlist buttons
    document.querySelectorAll('.wishlist-btn').forEach(button => {
        button.addEventListener('click', function() {
            this.classList.toggle('active');
            this.innerHTML = this.classList.contains('active') ? 
                '<i class="fas fa-heart"></i>' : 
                '<i class="far fa-heart"></i>';
                
            showNotification('Produit ajouté aux favoris!', 'success');
        });
    });
}

// Cart Management Functions
function addToCart(product) {
    let cart = JSON.parse(sessionStorage.getItem('cart')) || {
        items: [],
        summary: {
            subtotal: 0,
            shipping: 0,
            discount: 0,
            total: 0
        }
    };
    
    // Check if item already exists
    const existingItemIndex = cart.items.findIndex(item => item.id === product.id);
    
    if (existingItemIndex > -1) {
        // Update quantity
        cart.items[existingItemIndex].quantity += product.quantity;
    } else {
        // Add new item
        cart.items.push(product);
    }
    
    // Update cart summary
    updateCartSummary(cart);
    
    // Save to sessionStorage
    sessionStorage.setItem('cart', JSON.stringify(cart));
    
    // Update display
    updateCartDisplay();
}

function removeFromCart(itemId) {
    let cart = JSON.parse(sessionStorage.getItem('cart')) || { items: [] };
    
    // Remove item
    cart.items = cart.items.filter(item => item.id !== itemId);
    
    // Update cart summary
    updateCartSummary(cart);
    
    // Save to sessionStorage
    sessionStorage.setItem('cart', JSON.stringify(cart));
    
    // Update display
    updateCartDisplay();
    
    showNotification('Produit retiré du panier', 'info');
}

function updateCartSummary(cart) {
    const subtotal = cart.items.reduce((total, item) => total + (item.price * item.quantity), 0);
    const shipping = subtotal > 50 ? 0 : 5.90;
    const total = subtotal + shipping;
    
    cart.summary = {
        subtotal: subtotal,
        shipping: shipping,
        discount: 0,
        total: total
    };
}

// Search Functionality
function initSearch() {
    const searchInput = document.querySelector('.search-input');
    const searchResults = document.querySelector('.search-results');
    
    if (searchInput && searchResults) {
        searchInput.addEventListener('input', debounce(function() {
            const searchTerm = this.value.trim();
            
            if (searchTerm.length < 2) {
                searchResults.innerHTML = '';
                searchResults.style.display = 'none';
                return;
            }
            
            // Simulate search results
            const results = [
                { name: 'Nike Air Max 270', category: 'Chaussures', price: 129.99, image: 'nike-air-max-270-noir-1.jpg' },
                { name: 'Adidas Ultraboost', category: 'Chaussures', price: 179.99, image: 'adidas-ultraboost-21-1.jpg' },
                { name: 'T-shirt Basic', category: 'Vêtements', price: 24.99, image: 'tshirt-basic-1.jpg' }
            ].filter(item => 
                item.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                item.category.toLowerCase().includes(searchTerm.toLowerCase())
            );
            
            if (results.length > 0) {
                searchResults.innerHTML = results.map(item => `
                    <div class="search-result-item">
                        <img src="assets/images/products/${item.image}" alt="${item.name}">
                        <div class="search-result-info">
                            <h4>${item.name}</h4>
                            <span class="search-result-category">${item.category}</span>
                            <span class="search-result-price">${item.price}€</span>
                        </div>
                    </div>
                `).join('');
                searchResults.style.display = 'block';
            } else {
                searchResults.innerHTML = '<p class="no-results">Aucun résultat trouvé</p>';
                searchResults.style.display = 'block';
            }
        }, 300));
        
        // Hide results when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.search-input-container')) {
                searchResults.style.display = 'none';
            }
        });
    }
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <span>${message}</span>
        <button class="notification-close">&times;</button>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: ${type === 'success' ? 'var(--success)' : type === 'error' ? 'var(--danger)' : 'var(--primary-blue)'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: var(--shadow-hover);
        z-index: 10000;
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Close button
    notification.querySelector('.notification-close').addEventListener('click', function() {
        notification.remove();
    });
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 3000);
}

// Scroll Animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, observerOptions);
    
    // Observe elements for animation
    document.querySelectorAll('.product-card, .category-card, .section-title').forEach(el => {
        observer.observe(el);
    });
}

// Quick View Modal (simplified)
function openQuickView(productId) {
    // This would typically fetch product details via AJAX
    showNotification('Fonctionnalité "Vue rapide" en développement!', 'info');
}
