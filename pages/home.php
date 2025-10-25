<?php
$page_title = 'Home - ShopMaster';
ob_start();
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">Welcome to ShopMaster</h1>
                <p class="lead mb-4">Discover amazing products at unbeatable prices. Shop with confidence and enjoy fast, secure delivery.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="?page=products" class="btn btn-light btn-lg">
                        <i class="fas fa-shopping-bag me-2"></i>Shop Now
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold mb-3">Why Choose ShopMaster?</h2>
                <p class="lead text-muted">We provide the best shopping experience with these amazing features</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-shipping-fast fa-2x"></i>
                    </div>
                    <h4>Fast Delivery</h4>
                    <p class="text-muted">Get your orders delivered quickly with our reliable shipping partners.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                    <h4>Secure Payment</h4>
                    <p class="text-muted">Your payment information is protected with bank-level security.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="text-center p-4">
                    <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="fas fa-headset fa-2x"></i>
                    </div>
                    <h4>24/7 Support</h4>
                    <p class="text-muted">Our customer support team is always here to help you.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="display-5 fw-bold mb-3">Featured Products</h2>
                <p class="lead text-muted">Check out our most popular items</p>
            </div>
        </div>
        <div class="row" id="featured-products">
            <!-- Products will be loaded here via JavaScript -->
        </div>
        <div class="text-center mt-4">
            <a href="?page=products" class="btn btn-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h3 class="fw-bold mb-3">Stay Updated</h3>
                <p class="mb-0">Subscribe to our newsletter and get the latest updates on new products and exclusive offers.</p>
            </div>
            <div class="col-lg-6">
                <form class="d-flex gap-2">
                    <input type="email" class="form-control" placeholder="Enter your email">
                    <button type="submit" class="btn btn-light">Subscribe</button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// Load featured products
document.addEventListener('DOMContentLoaded', function() {
    loadFeaturedProducts();
});

async function loadFeaturedProducts() {
    try {
        const response = await fetch('api/products?limit=6');
        const data = await response.json();
        
        const container = document.getElementById('featured-products');
        container.innerHTML = data.products.map(product => `
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <img src="assets/images/Big_phone_with_cart.jpg" class="card-img-top" alt="${product.name}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${product.name}</h5>
                        <p class="card-text text-muted">${product.description ? product.description.substring(0, 100) + '...' : ''}</p>
                        <div class="mt-auto">
                            <div class="product-price mb-3">$${parseFloat(product.price).toFixed(2)}</div>
                            <div class="d-flex gap-2">
                                <a href="?page=product&id=${product.id}" class="btn btn-outline-primary flex-fill">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading featured products:', error);
    }
}
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

