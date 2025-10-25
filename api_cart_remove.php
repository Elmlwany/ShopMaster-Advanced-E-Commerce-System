<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['product_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Product ID is required']);
    exit;
}

$product_id = (int)$input['product_id'];

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get cart for this session
    $stmt = $conn->prepare("SELECT id FROM carts WHERE session_id = ?");
    $stmt->execute([session_id()]);
    $cart = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cart) {
        echo json_encode(['success' => false, 'error' => 'Cart not found']);
        exit;
    }
    
    // Remove item from cart
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ? AND product_id = ?");
    $result = $stmt->execute([$cart['id'], $product_id]);
    
    if ($result && $stmt->rowCount() > 0) {
        // Get updated cart count
        $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart_items WHERE cart_id = ?");
        $stmt->execute([$cart['id']]);
        $cart_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        echo json_encode([
            'success' => true,
            'message' => 'Product removed from cart',
            'cart_count' => (int)$cart_count
        ]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Product not found in cart']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Failed to remove from cart: ' . $e->getMessage()]);
}
?>
