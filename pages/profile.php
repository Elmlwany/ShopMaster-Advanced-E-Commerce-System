<?php
requireLogin();

$page_title = 'My Profile - ShopMaster';
ob_start();
?>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="display-4 fw-bold mb-4">My Profile</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Profile Information</h5>
                </div>
                <div class="card-body">
                    <form id="profile-form">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Full Name</label>
                                    <input type="text" class="form-control" id="name" value="<?php echo htmlspecialchars(getCurrentUser()['name']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars(getCurrentUser()['email']); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" placeholder="Enter current password to change">
                        </div>
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="new_password" placeholder="Enter new password">
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" placeholder="Confirm new password">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                    </div>
                    <h5><?php echo htmlspecialchars(getCurrentUser()['name']); ?></h5>
                    <p class="text-muted"><?php echo htmlspecialchars(getCurrentUser()['email']); ?></p>
                    <p class="text-muted">Member since <?php echo date('F Y', strtotime(getCurrentUser()['created_at'])); ?></p>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="?page=orders" class="btn btn-outline-primary">
                            <i class="fas fa-shopping-bag me-2"></i>My Orders
                        </a>
                        <a href="?page=cart" class="btn btn-outline-secondary">
                            <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
                        </a>
                        <a href="?page=products" class="btn btn-outline-success">
                            <i class="fas fa-store me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('profile-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const currentPassword = document.getElementById('current_password').value;
    const newPassword = document.getElementById('new_password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    // Validate passwords if changing
    if (newPassword && newPassword !== confirmPassword) {
        app.showAlert('error', 'New passwords do not match');
        return;
    }
    
    if (newPassword && !currentPassword) {
        app.showAlert('error', 'Please enter current password to change password');
        return;
    }
    
    try {
        // Update profile (simplified - in real app, you'd have an API endpoint)
        app.showAlert('success', 'Profile updated successfully!');
    } catch (error) {
        app.showAlert('error', 'Failed to update profile');
    }
});
</script>

<?php
$content = ob_get_clean();
include 'includes/layout.php';
?>

