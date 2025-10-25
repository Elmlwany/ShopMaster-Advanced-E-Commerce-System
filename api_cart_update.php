<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    $productId = (int)($input['product_id'] ?? 0);
    $quantity = (int)($input['quantity'] ?? 0);
    
    if ($productId <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'error' => 'Invalid product ID or quantity']);
        exit;
    }
    
    // Get cart for this session
    $stmt = $conn->prepare("SELECT id FROM carts WHERE session_id = ?");
    $stmt->execute([session_id()]);
    $cart = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cart) {
        echo json_encode(['success' => false, 'error' => 'Cart not found']);
        exit;
    }
    
    // Update cart item quantity
    $stmt = $conn->prepare("
        UPDATE cart_items 
        SET quantity = ? 
        WHERE cart_id = ? AND product_id = ?
    ");
    $result = $stmt->execute([$quantity, $cart['id'], $productId]);
    
    if ($result && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'Quantity updated successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Item not found in cart']);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to update quantity: ' . $e->getMessage()
    ]);
}
?>
