<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // For now, allow access without authentication for testing
    $is_admin = true;
    
    $input = json_decode(file_get_contents('php://input'), true);
    $coupon_code = $input['code'] ?? null;
    
    if (!$coupon_code) {
        echo json_encode([
            'success' => false,
            'error' => 'Coupon code is required'
        ]);
        exit;
    }
    
    // Check if coupon exists
    $stmt = $conn->prepare("SELECT id FROM coupons WHERE code = ?");
    $stmt->execute([$coupon_code]);
    if (!$stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'Coupon not found'
        ]);
        exit;
    }
    
    // Delete coupon
    $stmt = $conn->prepare("DELETE FROM coupons WHERE code = ?");
    $result = $stmt->execute([$coupon_code]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Coupon deleted successfully'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to delete coupon'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to delete coupon: ' . $e->getMessage()
    ]);
}
?>
