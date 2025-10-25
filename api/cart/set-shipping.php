<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['shipping_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Shipping ID is required']);
    exit;
}

$shipping_id = (int)$input['shipping_id'];

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("SELECT * FROM shipping_methods WHERE id = ? AND is_active = 1");
$stmt->execute([$shipping_id]);
$shipping = $stmt->fetch();

if (!$shipping) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid shipping method']);
    exit;
}

// Set shipping method
$_SESSION['shipping'] = $shipping;

echo json_encode([
    'success' => true,
    'message' => 'Shipping method updated',
    'shipping' => $shipping
]);
?>

