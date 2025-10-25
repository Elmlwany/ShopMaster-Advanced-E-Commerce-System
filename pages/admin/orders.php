<?php
requireAdmin();

$page_title = 'Orders Management - ShopMaster';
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
                        <a href="?page=admin&action=products" class="list-group-item list-group-item-action">
                            <i class="fas fa-box me-2"></i>Products
                        </a>
                        <a href="?page=admin&action=orders" class="list-group-item list-group-item-action active">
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
                    <h1 class="display-5 fw-bold mb-4">Orders Management</h1>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Orders</h5>
                    <div class="btn-group">
                        <button class="btn btn-outline-primary btn-sm" onclick="filterOrders('all')">All</button>
                        <button class="btn btn-outline-warning btn-sm" onclick="filterOrders('pending')">Pending</button>
                        <button class="btn btn-outline-info btn-sm" onclick="filterOrders('processing')">Processing</button>
                        <button class="btn btn-outline-success btn-sm" onclick="filterOrders('delivered')">Delivered</button>
                    </div>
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
                            <tbody id="orders-table">
                                <!-- Orders will be loaded here -->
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
    loadOrders();
});

async function loadOrders() {
    try {
        const response = await fetch('api_orders_get.php');
        const result = await response.json();
        
        if (result.success) {
            renderOrders(result.data);
        } else {
            console.error('Error loading orders:', result.error);
            const container = document.getElementById('orders-table');
            container.innerHTML = '<tr><td colspan="6" class="text-center">Error loading orders</td></tr>';
        }
    } catch (error) {
        console.error('Error loading orders:', error);
        const container = document.getElementById('orders-table');
        container.innerHTML = '<tr><td colspan="6" class="text-center">Error loading orders</td></tr>';
    }
}

function renderOrders(orders) {
    const container = document.getElementById('orders-table');
    
    if (orders.length === 0) {
        container.innerHTML = '<tr><td colspan="6" class="text-center">No orders found</td></tr>';
        return;
    }
    
    container.innerHTML = orders.map(order => `
        <tr>
            <td>#${order.id}</td>
            <td>${order.customer_name || 'N/A'}</td>
            <td>$${parseFloat(order.total_price || 0).toFixed(2)}</td>
            <td><span class="badge bg-${getStatusColor(order.status)}">${order.status || 'pending'}</span></td>
            <td>${new Date(order.created_at || Date.now()).toLocaleDateString()}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="viewOrder(${order.id})">View</button>
                <button class="btn btn-sm btn-outline-success" onclick="updateStatus(${order.id})">Update</button>
            </td>
        </tr>
    `).join('');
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

function filterOrders(status) {
    // This would filter orders by status
    alert(`Filter by ${status} functionality will be implemented`);
}

function viewOrder(id) {
    alert(`View Order ${id} functionality will be implemented`);
}

async function updateStatus(id) {
    const newStatus = prompt('Enter new status (pending, processing, shipped, delivered, cancelled):');
    if (newStatus && ['pending', 'processing', 'shipped', 'delivered', 'cancelled'].includes(newStatus)) {
        try {
            const response = await fetch(`/api/orders/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ status: newStatus })
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Order status updated successfully!');
                loadOrders(); // Reload orders list
            } else {
                alert('Error: ' + (result.error || 'Failed to update order status'));
            }
        } catch (error) {
            console.error('Error updating order status:', error);
            alert('Failed to update order status. Please try again.');
        }
    } else if (newStatus) {
        alert('Invalid status. Please enter: pending, processing, shipped, delivered, or cancelled');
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
