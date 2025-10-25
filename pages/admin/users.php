<?php
requireAdmin();

$page_title = 'Users Management - ShopMaster';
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
                        <a href="?page=admin&action=users" class="list-group-item list-group-item-action active">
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
                    <h1 class="display-5 fw-bold mb-4">Users Management</h1>
                </div>
            </div>

            <!-- Users Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">All Users</h5>
                    <button class="btn btn-primary" onclick="addUser()">
                        <i class="fas fa-plus me-2"></i>Add User
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="users-table">
                                <!-- Users will be loaded here -->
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
    loadUsers();
});

async function loadUsers() {
    try {
        const response = await fetch('api_users_get.php');
        const result = await response.json();
        
        if (result.success) {
            const users = result.data;
            window.usersList = users; // Store users globally
            renderUsers(users);
        } else {
            console.error('Error loading users:', result.error);
            const container = document.getElementById('users-table');
            container.innerHTML = '<tr><td colspan="7" class="text-center">Error loading users</td></tr>';
        }
    } catch (error) {
        console.error('Error loading users:', error);
        const container = document.getElementById('users-table');
        container.innerHTML = '<tr><td colspan="7" class="text-center">Error loading users</td></tr>';
    }
}

function renderUsers(users) {
    const container = document.getElementById('users-table');
    
    if (users.length === 0) {
        container.innerHTML = '<tr><td colspan="7" class="text-center">No users found</td></tr>';
        return;
    }
    
    container.innerHTML = users.map(user => `
        <tr>
            <td>${user.id}</td>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td><span class="badge bg-${user.role === 'admin' ? 'danger' : 'primary'}">${user.role}</span></td>
            <td><span class="badge bg-success">active</span></td>
            <td>${new Date(user.created_at || Date.now()).toLocaleDateString()}</td>
            <td>
                <button class="btn btn-sm btn-outline-primary" onclick="editUser(${user.id})">Edit</button>
                <button class="btn btn-sm btn-outline-danger" onclick="deleteUser(${user.id})">Delete</button>
            </td>
        </tr>
    `).join('');
}

function addUser() {
    // Create modal for adding user
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="add-user-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="user-name" class="form-label">Full Name</label>
                                <input type="text" class="form-control" id="user-name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="user-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="user-email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="user-password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="user-password" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="user-role" class="form-label">Role</label>
                                <select class="form-select" id="user-role" required>
                                    <option value="">Select Role</option>
                                    <option value="customer">Customer</option>
                                    <option value="admin">Admin</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="saveUser()">Save User</button>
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

async function saveUser() {
    const userData = {
        name: document.getElementById('user-name').value,
        email: document.getElementById('user-email').value,
        password: document.getElementById('user-password').value,
        role: document.getElementById('user-role').value
    };
    
    try {
        const response = await fetch('api_users_create.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(userData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('User added successfully!');
            loadUsers(); // Reload users list
            bootstrap.Modal.getInstance(document.querySelector('.modal')).hide();
        } else {
            alert('Error: ' + (result.error || 'Failed to add user'));
        }
    } catch (error) {
        console.error('Error adding user:', error);
        alert('Failed to add user. Please try again.');
    }
}

function editUser(id) {
    console.log('Edit user called with ID:', id);
    
    // Try to get user data from the users list first
    const users = window.usersList || [];
    const user = users.find(u => u.id == id);
    
    if (user) {
        console.log('User found in list:', user);
        showEditUserModal(user);
        return;
    }
    
    // If not found in list, try API
    fetch(`api_users_show.php?id=${id}`)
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
                const user = result.data;
                console.log('User data:', user);
                showEditUserModal(user);
            } else {
                console.error('API error:', result.error);
                alert('Error loading user: ' + (result.error || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error loading user:', error);
            alert('Failed to load user. Please try again.');
        });
}

function showEditUserModal(user) {
    // Create modal for editing user
    const modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.innerHTML = `
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="edit-user-form">
                        <input type="hidden" id="edit-user-id" value="${user.id}">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-user-name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="edit-user-name" value="${user.name}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-user-email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit-user-email" value="${user.email}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="edit-user-password" class="form-label">Password (leave blank to keep current)</label>
                                <input type="password" class="form-control" id="edit-user-password" placeholder="Enter new password">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="edit-user-role" class="form-label">Role</label>
                                <select class="form-select" id="edit-user-role" required>
                                    <option value="user" ${user.role === 'user' ? 'selected' : ''}>User</option>
                                    <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="updateUser()">Update User</button>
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

async function updateUser() {
    const userData = {
        id: document.getElementById('edit-user-id').value,
        name: document.getElementById('edit-user-name').value,
        email: document.getElementById('edit-user-email').value,
        role: document.getElementById('edit-user-role').value
    };
    
    // Only include password if provided
    const password = document.getElementById('edit-user-password').value;
    if (password) {
        userData.password = password;
    }
    
    try {
        const response = await fetch('api_users_update.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(userData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('User updated successfully!');
            loadUsers(); // Reload users list
            // Close modal
            const modal = document.querySelector('.modal.show');
            if (modal) {
                const bsModal = bootstrap.Modal.getInstance(modal);
                bsModal.hide();
            }
        } else {
            alert('Error updating user: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error updating user:', error);
        alert('Failed to update user. Please try again.');
    }
}

async function deleteUser(id) {
    if (confirm(`Are you sure you want to delete user ${id}?`)) {
        try {
        const response = await fetch('api_users_delete.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });
            
            const result = await response.json();
            
            if (result.success) {
                alert('User deleted successfully!');
                loadUsers(); // Reload users list
            } else {
                alert('Error: ' + (result.error || 'Failed to delete user'));
            }
        } catch (error) {
            console.error('Error deleting user:', error);
            alert('Failed to delete user. Please try again.');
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
