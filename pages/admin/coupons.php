<?php
requireAdmin();

$page_title = 'Coupons Management - ShopMaster';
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
                        <a href="?page=admin&action=orders" class="list-group-item list-group-item-action">
                            <i class="fas fa-shopping-bag me-2"></i>Orders
                        </a>
                        <a href="?page=admin&action=users" class="list-group-item list-group-item-action">
                            <i class="fas fa-users me-2"></i>Users
                        </a>
                        <a href="?page=admin&action=coupons" class="list-group-item list-group-item-action active">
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
                    <h1 class="display-5 fw-bold mb-4">Coupons Management</h1>
                </div>
            </div>

            <!-- Coupons Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Coupons</h5>
                    <button class="btn btn-primary" onclick="addCoupon()">
                        <i class="fas fa-plus me-2"></i>Add Coupon
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Type</th>
                                    <th>Value</th>
                                    <th>Min Order</th>
                                    <th>Expires</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="coupons-table">
                                <!-- Coupons will be loaded here -->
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
    loadCoupons();
});

async function loadCoupons() {
    try {
        const response = await fetch('api_coupons_get.php');
        const result = await response.json();
        
        if (result.success) {
            const coupons = result.data;
            window.couponsList = coupons; // Store coupons globally
            renderCoupons(coupons);
        } else {
            console.error('Error loading coupons:', result.error);
            const container = document.getElementById('coupons-table');
            container.innerHTML = '<tr><td colspan="7" class="text-center">Error loading coupons</td></tr>';
        }
    } catch (error) {
        console.error('Error loading coupons:', error);
    }
}

function renderCoupons(coupons) {
    const container = document.getElementById('coupons-table');
    
    if (coupons.length === 0) {
        container.innerHTML = '<tr><td colspan="7" class="text-center">No coupons found</td></tr>';
        return;
    }
    
    container.innerHTML = coupons.map(coupon => `
        <tr>
            <td><code>${coupon.code}</code></td>
            <td><span class="badge bg-${coupon.discount_type === 'percent' ? 'info' : 'warning'}">${coupon.discount_type}</span></td>
            <td>${coupon.discount_type === 'percent' ? coupon.discount_value + '%' : '$' + coupon.discount_value}</td>
            <td>$${coupon.min_order_value || 0}</td>
            <td>${coupon.expires_at ? new Date(coupon.expires_at).toLocaleDateString() : 'Never'}</td>
            <td><span class="badge bg-${coupon.is_active ? 'success' : 'secondary'}">${coupon.is_active ? 'Active' : 'Inactive'}</span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editCoupon('${coupon.code}')">Edit</button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteCoupon('${coupon.code}')">Delete</button>
            </td>
        </tr>
    `).join('');
}

function addCoupon() {
    // Create modal for adding coupon
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Coupon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="add-coupon-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="coupon-code" class="form-label">Coupon Code</label>
                                <input type="text" class="form-control" id="coupon-code" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="coupon-type" class="form-label">Discount Type</label>
                                <select class="form-select" id="coupon-type" required>
                                    <option value="">Select Type</option>
                                    <option value="percent">Percentage</option>
                                    <option value="fixed">Fixed Amount</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="coupon-value" class="form-label">Discount Value</label>
                                <input type="number" class="form-control" id="coupon-value" step="0.01" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="coupon-min-order" class="form-label">Minimum Order Amount</label>
                                <input type="number" class="form-control" id="coupon-min-order" step="0.01" value="0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="coupon-expires" class="form-label">Expires At</label>
                                <input type="datetime-local" class="form-control" id="coupon-expires">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="coupon-description" class="form-label">Description</label>
                                <input type="text" class="form-control" id="coupon-description" placeholder="Optional">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveCoupon()">Save Coupon</button>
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

async function saveCoupon() {
    const couponData = {
        code: document.getElementById('coupon-code').value,
        discount_type: document.getElementById('coupon-type').value,
        discount_value: parseFloat(document.getElementById('coupon-value').value),
        min_order_value: parseFloat(document.getElementById('coupon-min-order').value) || 0,
        expires_at: document.getElementById('coupon-expires').value || null,
        is_active: true
    };
    
    try {
        const response = await fetch('api_coupons_create.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(couponData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Coupon added successfully!');
            loadCoupons(); // Reload coupons list
            bootstrap.Modal.getInstance(document.querySelector('.modal')).hide();
        } else {
            alert('Error: ' + (result.error || 'Failed to add coupon'));
        }
    } catch (error) {
        console.error('Error adding coupon:', error);
        alert('Failed to add coupon. Please try again.');
    }
}

function editCoupon(code) {
    alert(`Edit Coupon ${code} functionality will be implemented`);
}

async function deleteCoupon(code) {
    if (confirm(`Are you sure you want to delete coupon ${code}?`)) {
        try {
        const response = await fetch('api_coupons_delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ code: code })
        });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Coupon deleted successfully!');
                loadCoupons(); // Reload coupons list
            } else {
                alert('Error: ' + (result.error || 'Failed to delete coupon'));
            }
        } catch (error) {
            console.error('Error deleting coupon:', error);
            alert('Failed to delete coupon. Please try again.');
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
