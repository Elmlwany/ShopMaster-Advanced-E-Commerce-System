<?php
requireAdmin();

$page_title = 'Products Management - ShopMaster';
ob_start();
?>

<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 col-md-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Admin Menu</h6>
                    <div class="list-group list-group-flush">
                        <a href="?page=admin" class="list-group-item list-group-item-action">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="?page=admin&action=products" class="list-group-item list-group-item-action active">
                            <i class="fas fa-box me-2"></i>Products
                        </a>
                        <a href="?page=admin&action=orders" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-bag me-2"></i>Orders
                        </a>
                        <a href="?page=admin&action=users" class="list-group-item list-group-item-action">
                            <i class="fas fa-users me-2"></i>Users
                        </a>
                        <a href="?page=admin&action=coupons" class="list-group-item list-group-item-action">
                            <i class="fas fa-tags me-2"></i>Coupons
                        </a>
                        <a href="?page=admin&action=shipping" class="list-group-item list-group-item-action">
                            <i class="fas fa-truck me-2"></i>Shipping
                        </a>
                        <a href="?page=admin&action=analytics" class="list-group-item list-group-item-action">
                            <i class="fas fa-chart-bar me-2"></i>Analytics
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="logout()">
                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-10 col-md-9">
            <div class="row">
                <div class="col-12">
                    <h1 class="display-5 fw-bold mb-4">Products Management</h1>
                </div>
            </div>

            <!-- Products Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Products</h5>
                    <button class="btn btn-primary" onclick="addProduct()">
                        <i class="fas fa-plus me-2"></i>Add Product
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="products-table">
                                <!-- Products will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadProducts();
});

async function loadProducts() {
    try {
        const response = await fetch('api_products_get.php');
        const result = await response.json();
        
        if (result.success) {
            const products = result.data;
            window.productsList = products; // Store products globally
            const container = document.getElementById('products-table');
            
            if (products.length === 0) {
                container.innerHTML = '<tr><td colspan="7" class="text-center">No products found</td></tr>';
                return;
            }
            
            container.innerHTML = products.map(product => `
                <tr>
                    <td>${product.id}</td>
                    <td>${product.name}</td>
                    <td>$${parseFloat(product.price || 0).toFixed(2)}</td>
                    <td>${product.category_name || 'N/A'}</td>
                    <td>${product.stock || 0}</td>
                    <td><span class="badge bg-success">Active</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-primary" onclick="editProduct(${product.id})">Edit</button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(${product.id})">Delete</button>
                    </td>
                </tr>
            `).join('');
        } else {
            console.error('Error loading products:', result.error);
            const container = document.getElementById('products-table');
            container.innerHTML = '<tr><td colspan="7" class="text-center">Error loading products</td></tr>';
        }
    } catch (error) {
        console.error('Error loading products:', error);
        const container = document.getElementById('products-table');
        container.innerHTML = '<tr><td colspan="7" class="text-center">Error loading products</td></tr>';
    }
}

function addProduct() {
    // Create modal for adding product
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="add-product-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="product-name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="product-name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="product-price" class="form-label">Price</label>
                                <input type="number" class="form-control" id="product-price" step="0.01" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="product-category" class="form-label">Category</label>
                                <select class="form-select" id="product-category" required>
                                    <option value="">Select Category</option>
                                    <option value="1">Electronics</option>
                                    <option value="2">Clothing</option>
                                    <option value="3">Books</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="product-stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="product-stock" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="product-description" class="form-label">Description</label>
                            <textarea class="form-control" id="product-description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="product-image" class="form-label">Image URL</label>
                            <input type="url" class="form-control" id="product-image" placeholder="https://example.com/image.jpg">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveProduct()">Save Product</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Remove modal when hidden
    modal.addEventListener('hidden.bs.modal', function() {
        document.body.removeChild(modal);
    });
}

async function saveProduct() {
    const form = document.getElementById('add-product-form');
    const formData = new FormData(form);
    
    const productData = {
        name: document.getElementById('product-name').value,
        price: parseFloat(document.getElementById('product-price').value),
        category_id: parseInt(document.getElementById('product-category').value),
        stock: parseInt(document.getElementById('product-stock').value),
        description: document.getElementById('product-description').value,
        image: document.getElementById('product-image').value || 'assets/images/Big_phone_with_cart.jpg'
    };
    
    try {
        const response = await fetch('api_products_create.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(productData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Product added successfully!');
            loadProducts(); // Reload products list
            bootstrap.Modal.getInstance(document.querySelector('.modal')).hide();
        } else {
            alert('Error: ' + (result.error || 'Failed to add product'));
        }
    } catch (error) {
        console.error('Error adding product:', error);
        alert('Failed to add product. Please try again.');
    }
}

function editProduct(id) {
    console.log('Edit product called with ID:', id);
    
    // Try to get product data from the products list first
    const products = window.productsList || [];
    const product = products.find(p => p.id == id);
    
    if (product) {
        console.log('Product found in list:', product);
        showEditProductModal(product);
        return;
    }
    
    // If not found in list, try API
    fetch(`api_products_show.php?id=${id}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(result => {
            console.log('API result:', result);
            if (result.success) {
                const product = result.data;
                console.log('Product data:', product);
                showEditProductModal(product);
            } else {
                console.error('API error:', result.error);
                alert('Error loading product: ' + (result.error || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error loading product:', error);
            // Fallback: create a basic product object
            const fallbackProduct = {
                id: id,
                name: 'Product ' + id,
                price: 0,
                category_id: 1,
                stock: 0,
                description: '',
                image: ''
            };
            console.log('Using fallback product:', fallbackProduct);
            showEditProductModal(fallbackProduct);
        });
}

function showEditProductModal(product) {
    // Create modal for editing product
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-product-form">
                        <input type="hidden" id="edit-product-id" value="${product.id}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-product-name" class="form-label">Product Name</label>
                                <input type="text" class="form-control" id="edit-product-name" value="${product.name}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-product-price" class="form-label">Price</label>
                                <input type="number" class="form-control" id="edit-product-price" value="${product.price}" step="0.01" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-product-category" class="form-label">Category</label>
                                <select class="form-select" id="edit-product-category" required>
                                    <option value="">Select Category</option>
                                    <option value="1" ${product.category_id == 1 ? 'selected' : ''}>Electronics</option>
                                    <option value="2" ${product.category_id == 2 ? 'selected' : ''}>Clothing</option>
                                    <option value="3" ${product.category_id == 3 ? 'selected' : ''}>Books</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-product-stock" class="form-label">Stock</label>
                                <input type="number" class="form-control" id="edit-product-stock" value="${product.stock}" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="edit-product-description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit-product-description" rows="3">${product.description || ''}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit-product-image" class="form-label">Image URL</label>
                            <input type="url" class="form-control" id="edit-product-image" value="${product.image || ''}" placeholder="https://example.com/image.jpg">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="updateProduct()">Update Product</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    const bsModal = new bootstrap.Modal(modal);
    bsModal.show();
    
    // Remove modal when hidden
    modal.addEventListener('hidden.bs.modal', function() {
        document.body.removeChild(modal);
    });
}

async function updateProduct() {
    const productData = {
        id: document.getElementById('edit-product-id').value,
        name: document.getElementById('edit-product-name').value,
        price: parseFloat(document.getElementById('edit-product-price').value),
        category_id: parseInt(document.getElementById('edit-product-category').value),
        stock: parseInt(document.getElementById('edit-product-stock').value),
        description: document.getElementById('edit-product-description').value,
        image: document.getElementById('edit-product-image').value || 'assets/images/Big_phone_with_cart.jpg'
    };
    
    try {
        const response = await fetch('api_products_update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(productData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Product updated successfully!');
            loadProducts(); // Reload products list
            bootstrap.Modal.getInstance(document.querySelector('.modal')).hide();
        } else {
            alert('Error: ' + (result.error || 'Failed to update product'));
        }
    } catch (error) {
        console.error('Error updating product:', error);
        alert('Failed to update product. Please try again.');
    }
}

async function deleteProduct(id) {
    if (confirm(`Are you sure you want to delete product ${id}?`)) {
        try {
        const response = await fetch('api_products_delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Product deleted successfully!');
                loadProducts(); // Reload products list
            } else {
                alert('Error: ' + (result.error || 'Failed to delete product'));
            }
        } catch (error) {
            console.error('Error deleting product:', error);
            alert('Failed to delete product. Please try again.');
        }
    }
}

async function logout() {
    try {
        const response = await fetch('/api_logout.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            }
        });
        
        const result = await response.json();
        
        if (result.success) {
            localStorage.removeItem('jwt_token');
            alert('Logged out successfully!');
            window.location.href = '?page=home';
        } else {
            alert('Logout failed: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Logout error:', error);
        alert('Logout failed. Please try again.');
    }
}
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>
