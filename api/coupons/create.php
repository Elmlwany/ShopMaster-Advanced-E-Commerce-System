<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // For now, allow access without authentication for testing
    $is_admin = true;
    
    // Start session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required_fields = ['code', 'discount_type', 'discount_value'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            echo json_encode([
                'success' => false,
                'error' => "Field '$field' is required"
            ]);
            exit;
        }
    }
    
    // Check if coupon code already exists
    $stmt = $conn->prepare("SELECT id FROM coupons WHERE code = ?");
    $stmt->execute([$input['code']]);
    if ($stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'Coupon code already exists'
        ]);
        exit;
    }
    
    // Insert new coupon
    $stmt = $conn->prepare("
        INSERT INTO coupons (code, discount_type, discount_value, min_order_value, expires_at, description, is_active, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, 1, NOW())
    ");
    
    $expires_at = !empty($input['expires_at']) ? $input['expires_at'] : null;
    
    $result = $stmt->execute([
        $input['code'],
        $input['discount_type'],
        $input['discount_value'],
        $input['min_order_value'] ?? 0,
        $expires_at,
        $input['description'] ?? null
    ]);
    
    if ($result) {
        $coupon_id = $conn->lastInsertId();
        
        // Get the created coupon
        $stmt = $conn->prepare("SELECT * FROM coupons WHERE id = ?");
        $stmt->execute([$coupon_id]);
        $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'message' => 'Coupon created successfully',
            'data' => $coupon
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create coupon'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create coupon: ' . $e->getMessage()
    ]);
}
?>
