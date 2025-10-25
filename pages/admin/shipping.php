<?php
requireAdmin();

$page_title = 'Shipping Management - ShopMaster';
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
                        <a href="?page=admin&action=coupons" class="list-group-item list-group-item-action">
                            <i class="fas fa-tags me-2"></i>Coupons
                        </a>
                        <a href="?page=admin&action=shipping" class="list-group-item list-group-item-action active">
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
                    <h1 class="display-5 fw-bold mb-4">Shipping Management</h1>
                </div>
            </div>

            <!-- Shipping Methods Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Shipping Methods</h5>
                    <button class="btn btn-primary" onclick="addShippingMethod()">
                        <i class="fas fa-plus me-2"></i>Add Method
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Cost</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="shipping-table">
                                <!-- Shipping methods will be loaded here -->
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
    loadShippingMethods();
});

async function loadShippingMethods() {
    try {
        // Simulate shipping methods data
        const methods = [
            { id: 1, name: 'Standard Shipping', cost: 5.99, description: '5-7 business days', status: 'active' },
            { id: 2, name: 'Express Shipping', cost: 12.99, description: '2-3 business days', status: 'active' },
            { id: 3, name: 'Overnight Shipping', cost: 24.99, description: 'Next business day', status: 'active' }
        ];
        
        renderShippingMethods(methods);
    } catch (error) {
        console.error('Error loading shipping methods:', error);
    }
}

function renderShippingMethods(methods) {
    const container = document.getElementById('shipping-table');
    
    if (methods.length === 0) {
        container.innerHTML = '<tr><td colspan="6" class="text-center">No shipping methods found</td></tr>';
        return;
    }
    
    container.innerHTML = methods.map(method => `
        <tr>
            <td>${method.id}</td>
            <td>${method.name}</td>
            <td>$${method.cost}</td>
            <td>${method.description}</td>
            <td><span class="badge bg-success">${method.status}</span></td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editShippingMethod(${method.id})">Edit</button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteShippingMethod(${method.id})">Delete</button>
            </td>
        </tr>
    `).join('');
}

function addShippingMethod() {
    // Create modal for adding shipping method
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Shipping Method</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="add-shipping-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="shipping-name" class="form-label">Method Name</label>
                                <input type="text" class="form-control" id="shipping-name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="shipping-cost" class="form-label">Cost</label>
                                <input type="number" class="form-control" id="shipping-cost" step="0.01" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="shipping-description" class="form-label">Description</label>
                            <textarea class="form-control" id="shipping-description" rows="3"></textarea>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveShippingMethod()">Save Method</button>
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

async function saveShippingMethod() {
    const shippingData = {
        name: document.getElementById('shipping-name').value,
        cost: parseFloat(document.getElementById('shipping-cost').value),
        description: document.getElementById('shipping-description').value
    };
    
    try {
        const response = await fetch('/api/shipping', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(shippingData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('Shipping method added successfully!');
            loadShippingMethods(); // Reload shipping methods list
            bootstrap.Modal.getInstance(document.querySelector('.modal')).hide();
        } else {
            alert('Error: ' + (result.error || 'Failed to add shipping method'));
        }
    } catch (error) {
        console.error('Error adding shipping method:', error);
        alert('Failed to add shipping method. Please try again.');
    }
}

function editShippingMethod(id) {
    alert(`Edit Shipping Method ${id} functionality will be implemented`);
}

async function deleteShippingMethod(id) {
    if (confirm(`Are you sure you want to delete shipping method ${id}?`)) {
        try {
            const response = await fetch(`/api/shipping/${id}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('Shipping method deleted successfully!');
                loadShippingMethods(); // Reload shipping methods list
            } else {
                alert('Error: ' + (result.error || 'Failed to delete shipping method'));
            }
        } catch (error) {
            console.error('Error deleting shipping method:', error);
            alert('Failed to delete shipping method. Please try again.');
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
