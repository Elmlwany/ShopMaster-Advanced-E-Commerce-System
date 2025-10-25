<?php
requireLogin();

$page_title = 'My Orders - ShopMaster';
ob_start();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold mb-4">My Orders</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div id="orders-container">
                        <!-- Orders will be loaded here -->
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
        const response = await fetch('api/orders');
        const data = await response.json();
        
        renderOrders(data.orders);
    } catch (error) {
        console.error('Error loading orders:', error);
        document.getElementById('orders-container').innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">Error loading orders</h4>
                <p class="text-muted">Please try again later</p>
            </div>
        `;
    }
}

function renderOrders(orders) {
    const container = document.getElementById('orders-container');
    
    if (orders.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No orders found</h4>
                <p class="text-muted">You haven't placed any orders yet</p>
                <a href="?page=products" class="btn btn-primary">Start Shopping</a>
            </div>
        `;
        return;
    }

    container.innerHTML = orders.map(order => `
        <div class="card mb-3">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <h6 class="mb-1">Order #${order.id}</h6>
                        <small class="text-muted">${new Date(order.created_at).toLocaleDateString()}</small>
                    </div>
                    <div class="col-md-2">
                        <span class="badge bg-${getStatusColor(order.status)}">${order.status}</span>
                    </div>
                    <div class="col-md-2">
                        <strong>$${parseFloat(order.total_price).toFixed(2)}</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">${order.shipping_method || 'Standard Shipping'}</small>
                    </div>
                    <div class="col-md-2 text-end">
                        <a href="?page=order&id=${order.id}" class="btn btn-outline-primary btn-sm">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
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
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

