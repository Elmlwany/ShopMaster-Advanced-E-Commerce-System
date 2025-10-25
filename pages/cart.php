<?php
// Handle cart updates
if ($_POST['action'] ?? '' === 'update') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    
    if ($product_id && $quantity > 0) {
        updateCartQuantity($product_id, $quantity);
    } elseif ($product_id && $quantity <= 0) {
        removeFromCart($product_id);
    }
    
    header('Location: ?page=cart');
    exit;
}

$page_title = 'Shopping Cart - ShopMaster';
ob_start();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold mb-4">Shopping Cart</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div id="cart-items">
                        <!-- Cart items will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card cart-summary">
                <div class="card-body">
                    <div id="cart-summary">
                        <!-- Cart summary will be loaded here -->
                    </div>
                </div>
            </div>
            
            <!-- Coupon Section -->
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Apply Coupon</h5>
                    <form id="coupon-form">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" id="coupon-code" placeholder="Enter coupon code">
                            <button class="btn btn-outline-primary" type="submit">Apply</button>
                        </div>
                    </form>
                </div>
            </div>
            
            
            <!-- Checkout Button -->
            <div class="mt-4">
                <a href="?page=checkout" class="btn btn-success btn-lg w-100">
                    <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                </a>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
    
    // Handle coupon form submission
    document.getElementById('coupon-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const couponCode = document.getElementById('coupon-code').value.trim();
        if (!couponCode) {
            alert('Please enter a coupon code');
            return;
        }
        
        try {
            const response = await fetch('/api_coupon_apply.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    code: couponCode
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Coupon applied successfully!');
                loadCart(); // Reload cart to show discount
            } else {
                alert('Error: ' + (result.error || 'Invalid coupon code'));
            }
        } catch (error) {
            console.error('Coupon error:', error);
            alert('Failed to apply coupon. Please try again.');
        }
    });
});

async function loadCart() {
    try {
        const response = await fetch('/api_cart_simple.php');
        const result = await response.json();
        
        if (result.success) {
            renderCartItems(result.items);
            renderCartSummary(result);
        } else {
            console.error('Cart error:', result.error);
            renderCartItems([]);
            renderCartSummary({
                subtotal: 0,
                discount: 0,
                shipping: 0,
                total: 0,
                coupon: null
            });
        }
    } catch (error) {
        console.error('Error loading cart:', error);
        renderCartItems([]);
        renderCartSummary({
            subtotal: 0,
            discount: 0,
            shipping: 0,
            total: 0,
            coupon: null
        });
    }
}


function renderCartItems(items) {
    const container = document.getElementById('cart-items');
    
    if (items.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Your cart is empty</h4>
                <p class="text-muted">Add some products to get started</p>
                <a href="?page=products" class="btn btn-primary">Continue Shopping</a>
            </div>
        `;
        return;
    }

    container.innerHTML = items.map(item => `
        <div class="cart-item">
            <div class="row align-items-center">
                <div class="col-md-2">
                    <img src="assets/images/Big_phone_with_cart.jpg" alt="${item.name}" class="img-fluid rounded">
                </div>
                <div class="col-md-4">
                    <h6 class="mb-1">${item.name}</h6>
                    <small class="text-muted">$${item.price.toFixed(2)} each</small>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                onclick="updateQuantity(${item.id}, ${item.quantity - 1})">-</button>
                        <input type="number" class="form-control text-center cart-quantity" 
                               value="${item.quantity}" min="1" 
                               data-product-id="${item.id}"
                               onchange="updateQuantity(${item.id}, this.value)">
                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                onclick="updateQuantity(${item.id}, ${item.quantity + 1})">+</button>
                    </div>
                </div>
                <div class="col-md-2">
                    <strong>$${(item.price * item.quantity).toFixed(2)}</strong>
                </div>
                <div class="col-md-1">
                    <button class="btn btn-outline-danger btn-sm remove-from-cart" 
                            data-product-id="${item.id}"
                            onclick="removeFromCart(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

function renderCartSummary(cart) {
    const container = document.getElementById('cart-summary');
    
    container.innerHTML = `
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
        ${cart.coupon ? `
            <div class="mt-3">
                <small class="text-success">
                    <i class="fas fa-tag me-1"></i>Coupon applied: ${cart.coupon.code}
                </small>
            </div>
        ` : ''}
    `;
}

async function updateQuantity(productId, quantity) {
    if (quantity < 1) {
        await removeFromCart(productId);
        return;
    }
    
    try {
        const response = await fetch('/api_cart_update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: productId,
                quantity: quantity
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadCart();
        } else {
            alert('Error updating quantity: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Update quantity error:', error);
        alert('Failed to update quantity. Please try again.');
    }
}

async function removeFromCart(productId) {
    try {
        const response = await fetch('/api_cart_remove.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: productId
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            loadCart();
        } else {
            alert('Error removing item: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Remove from cart error:', error);
        alert('Failed to remove item. Please try again.');
    }
}
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>