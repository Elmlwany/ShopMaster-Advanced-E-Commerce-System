// ShopMaster JavaScript Application

class ShopMaster {
    constructor() {
        this.apiBase = 'api';
        this.token = localStorage.getItem('jwt_token');
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.updateCartCount();
    }

    setupEventListeners() {
        // Add to cart buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('add-to-cart')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                const quantity = parseInt(e.target.dataset.quantity) || 1;
                this.addToCart(productId, quantity);
            }
        });

        // Remove from cart buttons
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('remove-from-cart')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                this.removeFromCart(productId);
            }
        });

        // Update cart quantity
        document.addEventListener('change', (e) => {
            if (e.target.classList.contains('cart-quantity')) {
                const productId = e.target.dataset.productId;
                const quantity = parseInt(e.target.value);
                this.updateCartQuantity(productId, quantity);
            }
        });

        // Apply coupon
        const couponForm = document.getElementById('coupon-form');
        if (couponForm) {
            couponForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const code = document.getElementById('coupon-code').value;
                this.applyCoupon(code);
            });
        }

        // Set shipping method
        const shippingForm = document.getElementById('shipping-form');
        if (shippingForm) {
            shippingForm.addEventListener('change', (e) => {
                if (e.target.name === 'shipping_method') {
                    this.setShippingMethod(e.target.value);
                }
            });
        }
    }

    async apiCall(endpoint, method = 'GET', data = null) {
        const options = {
            method,
            headers: {
                'Content-Type': 'application/json',
            }
        };

        if (this.token) {
            options.headers['Authorization'] = `Bearer ${this.token}`;
        }

        if (data) {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(`/${this.apiBase}${endpoint}`, options);
            
            if (!response.ok) {
                const errorText = await response.text();
                console.error('API Error Response:', errorText);
                throw new Error(`HTTP ${response.status}: ${errorText}`);
            }

            const result = await response.json();
            return result;
        } catch (error) {
            console.error('API Error:', error);
            this.showAlert('error', error.message);
            throw error;
        }
    }

    async addToCart(productId, quantity = 1) {
        try {
            const response = await fetch('/api_cart_add.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: parseInt(productId),
                    quantity: parseInt(quantity)
                })
            });

            const result = await response.json();

            if (result.success) {
                this.showAlert('success', result.message);
                // Update cart count directly from response
                const cartCount = document.getElementById('cart-count');
                if (cartCount) {
                    cartCount.textContent = result.cart_count;
                }
                // Update cart display with returned data
                this.updateCartDisplayFromData(result.cart_data);
            } else {
                this.showAlert('error', result.error || 'Failed to add product to cart');
            }
        } catch (error) {
            console.error('Add to cart error:', error);
            this.showAlert('error', 'Failed to add product to cart');
        }
    }

    async removeFromCart(productId) {
        try {
            const response = await fetch('/api_cart_remove.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    product_id: parseInt(productId)
                })
            });

            const result = await response.json();

            if (result.success) {
                this.showAlert('success', result.message);
                this.updateCartCount();
                this.updateCartDisplay();
            } else {
                this.showAlert('error', result.error || 'Failed to remove product from cart');
            }
        } catch (error) {
            console.error('Remove from cart error:', error);
            this.showAlert('error', 'Failed to remove product from cart');
        }
    }

    async updateCartQuantity(productId, quantity) {
        try {
            // Update session cart directly
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantity);

            const response = await fetch('?page=cart&action=update', {
                method: 'POST',
                body: formData
            });

            if (response.ok) {
                this.updateCartDisplay();
            }
        } catch (error) {
            console.error('Update cart error:', error);
        }
    }

    async applyCoupon(code) {
        try {
            const result = await this.apiCall('/cart/apply-coupon', 'POST', {
                code: code
            });

            this.showAlert('success', result.message);
            this.updateCartDisplay();
        } catch (error) {
            // Error already handled in apiCall
        }
    }

    async setShippingMethod(shippingId) {
        try {
            const result = await this.apiCall('/cart/set-shipping', 'POST', {
                shipping_id: shippingId
            });

            this.showAlert('success', result.message);
            this.updateCartDisplay();
        } catch (error) {
            // Error already handled in apiCall
        }
    }

    async updateCartCount() {
        try {
            const response = await fetch('/api_cart.php');
            const result = await response.json();
            const cartCount = document.getElementById('cart-count');
            if (cartCount) {
                cartCount.textContent = result.items.length;
            }
        } catch (error) {
            // Silently fail for cart count
        }
    }

    async updateCartDisplay() {
        try {
            const response = await fetch('/api_cart.php');
            const result = await response.json();
            
            // Update cart items display
            const cartItems = document.getElementById('cart-items');
            if (cartItems) {
                cartItems.innerHTML = this.renderCartItems(result.items);
            }

            // Update cart summary
            const cartSummary = document.getElementById('cart-summary');
            if (cartSummary) {
                cartSummary.innerHTML = this.renderCartSummary(result);
            }
        } catch (error) {
            console.error('Update cart display error:', error);
        }
    }

    updateCartDisplayFromData(cartData) {
        // Convert cart data to items array
        const items = Object.values(cartData || {});
        
        // Calculate totals
        let subtotal = 0;
        items.forEach(item => {
            subtotal += item.price * item.quantity;
        });
        
        const cartData = {
            items: items,
            subtotal: subtotal,
            discount: 0,
            shipping: 0,
            total: subtotal
        };
        
        // Update cart items display
        const cartItems = document.getElementById('cart-items');
        if (cartItems) {
            cartItems.innerHTML = this.renderCartItems(cartData.items);
        }

        // Update cart summary
        const cartSummary = document.getElementById('cart-summary');
        if (cartSummary) {
            cartSummary.innerHTML = this.renderCartSummary(cartData);
        }
    }

    renderCartItems(items) {
        if (items.length === 0) {
            return '<div class="text-center text-muted py-4">Your cart is empty</div>';
        }

        return items.map(item => `
            <div class="cart-item">
                <div class="row align-items-center">
                    <div class="col-md-2">
                        <img src="assets/images/${item.image}" alt="${item.name}" class="img-fluid">
                    </div>
                    <div class="col-md-4">
                        <h6 class="mb-1">${item.name}</h6>
                        <small class="text-muted">$${item.price.toFixed(2)} each</small>
                    </div>
                    <div class="col-md-3">
                        <div class="input-group">
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                            <input type="number" class="form-control text-center cart-quantity" 
                                   value="${item.quantity}" min="1" 
                                   data-product-id="${item.id}">
                            <button class="btn btn-outline-secondary btn-sm" type="button" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <strong>$${(item.price * item.quantity).toFixed(2)}</strong>
                    </div>
                    <div class="col-md-1">
                        <button class="btn btn-outline-danger btn-sm remove-from-cart" 
                                data-product-id="${item.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `).join('');
    }

    renderCartSummary(cart) {
        return `
            <h5>Order Summary</h5>
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>$${cart.subtotal.toFixed(2)}</span>
            </div>
            ${cart.discount > 0 ? `
                <div class="summary-row text-success">
                    <span>Discount:</span>
                    <span>-$${cart.discount.toFixed(2)}</span>
                </div>
            ` : ''}
            ${cart.shipping > 0 ? `
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>$${cart.shipping.toFixed(2)}</span>
                </div>
            ` : ''}
            <div class="summary-row total">
                <span>Total:</span>
                <span>$${cart.total.toFixed(2)}</span>
            </div>
        `;
    }

    showAlert(type, message) {
        const alertContainer = document.getElementById('alert-container') || this.createAlertContainer();
        
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'info': 'alert-info',
            'warning': 'alert-warning'
        }[type] || 'alert-info';

        const alert = document.createElement('div');
        alert.className = `alert ${alertClass} alert-dismissible fade show`;
        alert.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        alertContainer.appendChild(alert);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }

    createAlertContainer() {
        const container = document.createElement('div');
        container.id = 'alert-container';
        container.style.position = 'fixed';
        container.style.top = '20px';
        container.style.right = '20px';
        container.style.zIndex = '9999';
        container.style.width = '300px';
        document.body.appendChild(container);
        return container;
    }

    async login(email, password) {
        try {
            const response = await fetch('/api_login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });

            const result = await response.json();

            if (result.success) {
                this.token = result.token;
                localStorage.setItem('jwt_token', this.token);
                
                this.showAlert('success', 'Login successful!');
                
                // Redirect to home page
                setTimeout(() => {
                    window.location.href = '?page=home';
                }, 1000);

                return result;
            } else {
                this.showAlert('error', result.error || 'Login failed');
                throw new Error(result.error);
            }
        } catch (error) {
            console.error('Login error:', error);
            this.showAlert('error', 'Login failed');
            throw error;
        }
    }

    async register(name, email, password) {
        try {
            const response = await fetch('/api_register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    name: name,
                    email: email,
                    password: password
                })
            });

            const result = await response.json();

            if (result.success) {
                this.token = result.token;
                localStorage.setItem('jwt_token', this.token);
                
                this.showAlert('success', 'Registration successful!');
                
                // Redirect to home page
                setTimeout(() => {
                    window.location.href = '?page=home';
                }, 1000);

                return result;
            } else {
                this.showAlert('error', result.error || 'Registration failed');
                throw new Error(result.error);
            }
        } catch (error) {
            console.error('Registration error:', error);
            this.showAlert('error', 'Registration failed');
            throw error;
        }
    }

    logout() {
        this.token = null;
        localStorage.removeItem('jwt_token');
        
        // Call logout API
        fetch('/api_logout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        }).then(() => {
            window.location.href = '?page=home';
        }).catch(() => {
            window.location.href = '?page=home';
        });
    }
}

// Initialize the application
const app = new ShopMaster();

// Global functions for HTML onclick events
function logout() {
    app.logout();
}

function addToCart(productId, quantity = 1) {
    app.addToCart(productId, quantity);
}

function removeFromCart(productId) {
    app.removeFromCart(productId);
}

function applyCoupon() {
    const code = document.getElementById('coupon-code').value;
    app.applyCoupon(code);
}

function setShippingMethod(shippingId) {
    app.setShippingMethod(shippingId);
}

