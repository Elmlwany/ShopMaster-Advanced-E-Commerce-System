<?php
requireAdmin();

// Handle admin actions
$action = $_GET['action'] ?? 'dashboard';

switch($action) {
    case 'products':
        include 'pages/admin/products.php';
        return;
    case 'orders':
        include 'pages/admin/orders.php';
        return;
    case 'users':
        include 'pages/admin/users.php';
        return;
    case 'coupons':
        include 'pages/admin/coupons.php';
        return;
    case 'shipping':
        include 'pages/admin/shipping.php';
        return;
    case 'analytics':
        include 'pages/admin/analytics.php';
        return;
    default:
        // Show dashboard
        break;
}

$page_title = 'Admin Dashboard - ShopMaster';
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
                        <a href="?page=admin" class="list-group-item list-group-item-action active">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a href="?page=admin&action=products" class="list-group-item list-group-item-action">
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
                    <h1 class="display-5 fw-bold mb-4">Admin Dashboard</h1>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title" id="total-products">-</h4>
                            <p class="card-text">Total Products</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-box fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title" id="total-orders">-</h4>
                            <p class="card-text">Total Orders</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-shopping-bag fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title" id="total-users">-</h4>
                            <p class="card-text">Total Users</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="card-title" id="total-revenue">-</h4>
                            <p class="card-text">Total Revenue</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

            <!-- Recent Orders -->
            <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Orders</h5>
                    <a href="?page=admin&action=orders" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="recent-orders">
                                <!-- Recent orders will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="?page=admin&action=products&sub=add" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Product
                        </a>
                        <a href="?page=admin&action=coupons" class="btn btn-outline-primary">
                            <i class="fas fa-tags me-2"></i>Manage Coupons
                        </a>
                        <a href="?page=admin&action=shipping" class="btn btn-outline-primary">
                            <i class="fas fa-truck me-2"></i>Shipping Methods
                        </a>
                        <a href="?page=admin&action=analytics" class="btn btn-outline-primary">
                            <i class="fas fa-chart-bar me-2"></i>View Analytics
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">Low Stock Alert</h5>
                </div>
                <div class="card-body">
                    <div id="low-stock-products">
                        <!-- Low stock products will be loaded here -->
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardStats();
    loadRecentOrders();
    loadLowStockProducts();
});

async function loadDashboardStats() {
    try {
        // Load real data from database
        const [productsRes, ordersRes, usersRes] = await Promise.all([
            fetch('/api/products'),
            fetch('/api/orders'),
            fetch('/api/users')
        ]);
        
        const products = await productsRes.json();
        const orders = await ordersRes.json();
        const users = await usersRes.json();
        
        // Update stats
        document.getElementById('total-products').textContent = products.success ? products.data.length : '0';
        document.getElementById('total-orders').textContent = orders.success ? orders.data.length : '0';
        document.getElementById('total-users').textContent = users.success ? users.data.length : '0';
        
        // Calculate total revenue
        let totalRevenue = 0;
        if (orders.success) {
            totalRevenue = orders.data.reduce((sum, order) => sum + parseFloat(order.total_price || 0), 0);
        }
        document.getElementById('total-revenue').textContent = '$' + totalRevenue.toFixed(2);
        
    } catch (error) {
        console.error('Error loading dashboard stats:', error);
        // Fallback to default values
        document.getElementById('total-products').textContent = '0';
        document.getElementById('total-orders').textContent = '0';
        document.getElementById('total-users').textContent = '0';
        document.getElementById('total-revenue').textContent = '$0.00';
    }
}

async function loadRecentOrders() {
    try {
        const response = await fetch('/api/orders');
        const result = await response.json();
        
        if (!result.success) {
            console.error('Error loading orders:', result.error);
            return;
        }
        
        const orders = result.data || [];
        const recentOrders = orders.slice(0, 5); // Show only 5 recent orders
        
        const container = document.getElementById('recent-orders');
        
        if (recentOrders.length === 0) {
            container.innerHTML = '<tr><td colspan="6" class="text-center">No orders found</td></tr>';
            return;
        }
        
        container.innerHTML = recentOrders.map(order => `
            <tr>
                <td>#${order.id}</td>
                <td>${order.customer_name || 'N/A'}</td>
                <td>$${parseFloat(order.total_price || 0).toFixed(2)}</td>
                <td><span class="badge bg-${getStatusColor(order.status)}">${order.status || 'pending'}</span></td>
                <td>${new Date(order.created_at || Date.now()).toLocaleDateString()}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="viewOrder(${order.id})">View</button>
                </td>
            </tr>
        `).join('');
    } catch (error) {
        console.error('Error loading recent orders:', error);
        const container = document.getElementById('recent-orders');
        container.innerHTML = '<tr><td colspan="6" class="text-center">Error loading orders</td></tr>';
    }
}

async function loadLowStockProducts() {
    try {
        const response = await fetch('/api/products');
        const result = await response.json();
        
        if (!result.success) {
            console.error('Error loading products:', result.error);
            return;
        }
        
        const products = result.data || [];
        const lowStockProducts = products.filter(product => {
            const stock = parseInt(product.stock || 0);
            return stock > 0 && stock <= 5; // Low stock if 5 or less
        });
        
        const container = document.getElementById('low-stock-products');
        
        if (lowStockProducts.length === 0) {
            container.innerHTML = '<p class="text-muted">No low stock products</p>';
        } else {
            container.innerHTML = lowStockProducts.map(product => `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>${product.name}</span>
                    <span class="badge bg-warning">${product.stock || 0} left</span>
                </div>
            `).join('');
        }
    } catch (error) {
        console.error('Error loading low stock products:', error);
        const container = document.getElementById('low-stock-products');
        container.innerHTML = '<p class="text-muted">Error loading products</p>';
    }
}

function getStatusColor(status) {
    const colors = {
        'pending': 'warning',
        'processing': 'info',
        'shipped': 'primary',
        'delivered': 'success',
        'cancelled': 'danger'
    };
    return colors[status] || 'secondary';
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
            // Clear JWT token
            localStorage.removeItem('jwt_token');
            
            // Show success message
            alert('Logged out successfully!');
            
            // Redirect to home page
            window.location.href = '?page=home';
        } else {
            alert('Logout failed: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Logout error:', error);
        alert('Logout failed. Please try again.');
    }
}

function viewOrder(orderId) {
    // Redirect to order details page
    window.location.href = `?page=admin&action=orders&id=${orderId}`;
}
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

