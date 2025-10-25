<?php
session_start();
require_once '../../config/database.php';
require_once '../../includes/functions.php';

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['product_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Product ID is required']);
    exit;
}

$product_id = (int)$input['product_id'];

if (removeFromCart($product_id)) {
    echo json_encode([
        'success' => true,
        'message' => 'Product removed from cart',
        'cart_count' => getCartCount()
    ]);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Product not found in cart']);
}
?>

