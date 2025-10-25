<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    $couponCode = $input['code'] ?? '';
    
    if (empty($couponCode)) {
        echo json_encode(['success' => false, 'error' => 'Coupon code is required']);
        exit;
    }
    
    // Check if coupon exists and is valid
    $stmt = $conn->prepare("
        SELECT * FROM coupons 
        WHERE code = ? AND is_active = 1 
        AND (expires_at IS NULL OR expires_at > NOW())
    ");
    $stmt->execute([$couponCode]);
    $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$coupon) {
        echo json_encode(['success' => false, 'error' => 'Invalid or expired coupon code']);
        exit;
    }
    
    // Store coupon in session
    $_SESSION['coupon'] = [
        'id' => $coupon['id'],
        'code' => $coupon['code'],
        'discount_type' => $coupon['discount_type'],
        'discount_value' => (float)$coupon['discount_value'],
        'min_amount' => (float)($coupon['min_order_value'] ?? 0)
    ];
    
    echo json_encode([
        'success' => true,
        'message' => 'Coupon applied successfully',
        'coupon' => $_SESSION['coupon']
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to apply coupon: ' . $e->getMessage()
    ]);
}
?>
