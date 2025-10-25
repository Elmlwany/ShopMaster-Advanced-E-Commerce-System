<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['code'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Coupon code is required']);
    exit;
}

$code = sanitize($input['code']);

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("SELECT * FROM coupons WHERE code = ? AND is_active = 1 AND (expires_at IS NULL OR expires_at > NOW())");
$stmt->execute([$code]);
$coupon = $stmt->fetch();

if (!$coupon) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or expired coupon code']);
    exit;
}

// Check minimum order value
$subtotal = getCartTotal();
if ($subtotal < $coupon['min_order_value']) {
    http_response_code(400);
    echo json_encode(['error' => 'Minimum order value not met']);
    exit;
}

// Apply coupon
$_SESSION['coupon'] = $coupon;

echo json_encode([
    'success' => true,
    'message' => 'Coupon applied successfully',
    'coupon' => $coupon
]);
?>

