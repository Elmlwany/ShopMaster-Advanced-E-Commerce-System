<?php
requireLogin();

$page_title = 'Checkout - ShopMaster';
ob_start();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold mb-4">Checkout</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <form id="checkout-form">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Billing Information</h6>
                                <div class="mb-3">
                                    <label for="billing_name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="billing_name" required>
                                </div>
                                <div class="mb-3">
                                    <label for="billing_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="billing_email" required>
                                </div>
                                <div class="mb-3">
                                    <label for="billing_phone" class="form-label">Phone</label>
                                    <input type="tel" class="form-control" id="billing_phone" required>
                                </div>
                                <div class="mb-3">
                                    <label for="billing_address" class="form-label">Address</label>
                                    <textarea class="form-control" id="billing_address" rows="3" required></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h6 class="fw-bold mb-3">Payment Information</h6>
                                <div class="mb-3">
                                    <label for="card_number" class="form-label">Card Number</label>
                                    <input type="text" class="form-control" id="card_number" placeholder="1234 5678 9012 3456" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="expiry_date" class="form-label">Expiry Date</label>
                                            <input type="text" class="form-control" id="expiry_date" placeholder="MM/YY" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="cvv" class="form-label">CVV</label>
                                            <input type="text" class="form-control" id="cvv" placeholder="123" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="card_name" class="form-label">Name on Card</label>
                                    <input type="text" class="form-control" id="card_name" required>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card cart-summary">
                <div class="card-body">
                    <h5 class="card-title">Order Summary</h5>
                    <div id="checkout-summary">
                        <!-- Order summary will be loaded here -->
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" form="checkout-form" class="btn btn-success btn-lg w-100">
                    <i class="fas fa-credit-card me-2"></i>Complete Order
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCheckoutSummary();
    setupFormValidation();
});

async function loadCheckoutSummary() {
    try {
        const response = await fetch('/api_cart_simple.php');
        const result = await response.json();
        
        if (!result.success) {
            console.error('Cart error:', result.error);
            return;
        }
        
        const cart = result;
        const container = document.getElementById('checkout-summary');
        container.innerHTML = `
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
    } catch (error) {
        console.error('Error loading checkout summary:', error);
    }
}

function setupFormValidation() {
    // Card number formatting
    document.getElementById('card_number').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\s/g, '').replace(/[^0-9]/gi, '');
        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
        e.target.value = formattedValue;
    });
    
    // Expiry date formatting
    document.getElementById('expiry_date').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        e.target.value = value;
    });
    
    // CVV formatting
    document.getElementById('cvv').addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '').substring(0, 3);
    });
}

document.getElementById('checkout-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // Validate form
    if (!validateForm()) {
        return;
    }
    
    // Show loading state
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    submitBtn.disabled = true;
    
    try {
        // Get cart data
        const cartResponse = await fetch('/api_cart_simple.php');
        const cartResult = await cartResponse.json();
        
        if (!cartResult.success || cartResult.items.length === 0) {
            alert('Your cart is empty');
            return;
        }
        
        const cart = cartResult;
        
        // Create order
        const orderData = {
            items: cart.items,
            subtotal: cart.subtotal,
            discount: cart.discount,
            shipping: cart.shipping,
            total: cart.total,
            billing: {
                name: document.getElementById('billing_name').value,
                email: document.getElementById('billing_email').value,
                phone: document.getElementById('billing_phone').value,
                address: document.getElementById('billing_address').value
            },
            payment: {
                card_number: document.getElementById('card_number').value,
                expiry_date: document.getElementById('expiry_date').value,
                cvv: document.getElementById('cvv').value,
                card_name: document.getElementById('card_name').value
            }
        };
        
        // Simulate order processing
        await new Promise(resolve => setTimeout(resolve, 2000));
        
        // Clear cart
        await fetch('/api_cart_clear.php', { method: 'POST' });
        
        // Show success message
        alert('Order placed successfully! You will receive a confirmation email shortly.');
        
        // Redirect to orders page
        setTimeout(() => {
            window.location.href = '?page=orders';
        }, 2000);
        
    } catch (error) {
        console.error('Order processing error:', error);
        alert('Order processing failed. Please try again.');
    } finally {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

function validateForm() {
    const requiredFields = ['billing_name', 'billing_email', 'billing_phone', 'billing_address', 
                           'card_number', 'expiry_date', 'cvv', 'card_name'];
    
    for (let field of requiredFields) {
        const element = document.getElementById(field);
        if (!element.value.trim()) {
            alert(`Please fill in the ${field.replace('_', ' ')} field`);
            element.focus();
            return false;
        }
    }
    
    // Validate email
    const email = document.getElementById('billing_email').value;
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert('Please enter a valid email address');
        return false;
    }
    
    // Validate card number
    const cardNumber = document.getElementById('card_number').value.replace(/\s/g, '');
    if (cardNumber.length < 13 || cardNumber.length > 19) {
        alert('Please enter a valid card number');
        return false;
    }
    
    // Validate expiry date
    const expiryDate = document.getElementById('expiry_date').value;
    if (!/^\d{2}\/\d{2}$/.test(expiryDate)) {
        alert('Please enter a valid expiry date (MM/YY)');
        return false;
    }
    
    // Validate CVV
    const cvv = document.getElementById('cvv').value;
    if (cvv.length < 3) {
        alert('Please enter a valid CVV');
        return false;
    }
    
    return true;
}
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

