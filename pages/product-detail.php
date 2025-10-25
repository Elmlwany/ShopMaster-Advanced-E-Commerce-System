<?php
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    header('Location: ?page=products');
    exit;
}

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("SELECT p.*, c.name as category_name 
                       FROM products p 
                       LEFT JOIN categories c ON p.category_id = c.id 
                       WHERE p.id = ?");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: ?page=products');
    exit;
}

$page_title = $product['name'] . ' - ShopMaster';
ob_start();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="?page=home">Home</a></li>
                    <li class="breadcrumb-item"><a href="?page=products">Products</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="product-image-container">
                <img src="assets/images/Big_phone_with_cart.jpg" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                     class="img-fluid rounded shadow">
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="product-details">
                <h1 class="display-5 fw-bold mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <div class="mb-3">
                    <span class="badge bg-primary"><?php echo htmlspecialchars($product['category_name']); ?></span>
                </div>
                
                <div class="product-price mb-4">
                    <span class="h2 text-success fw-bold">$<?php echo number_format($product['price'], 2); ?></span>
                </div>
                
                <div class="mb-4">
                    <h5>Description</h5>
                    <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'] ?: 'No description available.')); ?></p>
                </div>
                
                <div class="mb-4">
                    <h5>Stock Status</h5>
                    <?php if ($product['stock'] > 0): ?>
                        <span class="badge bg-success">
                            <i class="fas fa-check me-1"></i>In Stock (<?php echo $product['stock']; ?> available)
                        </span>
                    <?php else: ?>
                        <span class="badge bg-danger">
                            <i class="fas fa-times me-1"></i>Out of Stock
                        </span>
                    <?php endif; ?>
                </div>
                
                <div class="product-actions">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="input-group">
                                <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()">-</button>
                                <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="<?php echo $product['stock']; ?>">
                                <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()">+</button>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <?php if ($product['stock'] > 0): ?>
                                <button class="btn btn-primary btn-lg w-100 add-to-cart" 
                                        data-product-id="<?php echo $product['id']; ?>"
                                        onclick="addToCartWithQuantity()">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-lg w-100" disabled>
                                    <i class="fas fa-times me-2"></i>Out of Stock
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <i class="fas fa-shipping-fast text-primary fa-2x mb-2"></i>
                                <h6>Fast Delivery</h6>
                                <small class="text-muted">2-5 business days</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <i class="fas fa-undo text-success fa-2x mb-2"></i>
                                <h6>Easy Returns</h6>
                                <small class="text-muted">30-day return policy</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-3">
                                <i class="fas fa-shield-alt text-warning fa-2x mb-2"></i>
                                <h6>Secure Payment</h6>
                                <small class="text-muted">100% secure checkout</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3 class="fw-bold mb-4">Related Products</h3>
                <div class="row" id="related-products">
                    <!-- Related products will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const max = parseInt(quantityInput.getAttribute('max'));
    const current = parseInt(quantityInput.value);
    if (current < max) {
        quantityInput.value = current + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const current = parseInt(quantityInput.value);
    if (current > 1) {
        quantityInput.value = current - 1;
    }
}

function addToCartWithQuantity() {
    const productId = <?php echo $product['id']; ?>;
    const quantity = parseInt(document.getElementById('quantity').value);
    
    // Check if app is available
    if (typeof app !== 'undefined') {
        app.addToCart(productId, quantity);
    } else {
        // Fallback: direct API call
        fetch('/api_cart_add.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                product_id: parseInt(productId),
                quantity: parseInt(quantity)
            })
        })
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                alert('Product added to cart!');
                // Update cart count
                const cartCount = document.getElementById('cart-count');
                if (cartCount) {
                    cartCount.textContent = result.cart_count;
                }
            } else {
                alert('Error: ' + result.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to add product to cart');
        });
    }
}

// Load related products
document.addEventListener('DOMContentLoaded', function() {
    loadRelatedProducts();
});

async function loadRelatedProducts() {
    try {
        const categoryId = <?php echo $product['category_id'] ?: 'null'; ?>;
        const currentProductId = <?php echo $product['id']; ?>;
        
        let url = 'api/products?limit=4';
        if (categoryId) {
            url += `&category=${categoryId}`;
        }
        
        const response = await fetch(url);
        const data = await response.json();
        
        // Filter out current product
        const relatedProducts = data.products.filter(p => p.id != currentProductId).slice(0, 3);
        
        const container = document.getElementById('related-products');
        container.innerHTML = relatedProducts.map(product => `
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <img src="assets/images/Big_phone_with_cart.jpg" class="card-img-top" alt="${product.name}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">${product.name}</h5>
                        <p class="card-text text-muted">${product.description ? product.description.substring(0, 80) + '...' : ''}</p>
                        <div class="mt-auto">
                            <div class="product-price mb-3">$${parseFloat(product.price).toFixed(2)}</div>
                            <div class="d-flex gap-2">
                                <a href="?page=product&id=${product.id}" class="btn btn-outline-primary flex-fill">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                                <button class="btn btn-primary add-to-cart" data-product-id="${product.id}">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `).join('');
    } catch (error) {
        console.error('Error loading related products:', error);
    }
}
</script>

<style>
.product-image-container img {
    width: 100%;
    height: 500px;
    object-fit: cover;
}

.product-details {
    padding-left: 2rem;
}

@media (max-width: 768px) {
    .product-details {
        padding-left: 0;
        margin-top: 2rem;
    }
}
</style>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

