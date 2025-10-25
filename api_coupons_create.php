<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Debug: Log the input data
    error_log("Coupon create input: " . print_r($input, true));
    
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
        INSERT INTO coupons (code, discount_type, discount_value, min_order_value, expires_at, is_active, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        $input['code'],
        $input['discount_type'],
        $input['discount_value'],
        $input['min_order_value'] ?? 0,
        $input['expires_at'] ?? null,
        $input['is_active'] ?? true
    ]);
    
    // Debug: Log the result
    error_log("Coupon insert result: " . ($result ? 'true' : 'false'));
    error_log("Coupon insert error: " . print_r($stmt->errorInfo(), true));
    
    if ($result) {
        $coupon_id = $conn->lastInsertId();
        error_log("Coupon created with ID: " . $coupon_id);
        
        // Get the created coupon
        $stmt = $conn->prepare("
            SELECT * FROM coupons WHERE id = ?
        ");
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
            'error' => 'Failed to create coupon: ' . print_r($stmt->errorInfo(), true)
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create coupon: ' . $e->getMessage()
    ]);
}
?>
