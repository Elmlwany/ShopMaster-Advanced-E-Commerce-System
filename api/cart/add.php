<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true);

// Debug
error_log("Cart Add - Input: " . print_r($input, true));

if (!isset($input['product_id']) || !isset($input['quantity'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Product ID and quantity are required']);
    exit;
}

$product_id = (int)$input['product_id'];
$quantity = (int)$input['quantity'];

if ($quantity <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Quantity must be greater than 0']);
    exit;
}

if (addToCart($product_id, $quantity)) {
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart',
        'cart_count' => getCartCount()
    ]);
    exit;
} else {
    header('Content-Type: application/json');
    http_response_code(400);
    echo json_encode(['error' => 'Product not found']);
    exit;
}
?>

