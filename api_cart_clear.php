<?php
require_once 'config/database.php';

header('Content-Type: application/json');

// Use session ID from cookie if available, otherwise create one
if (isset($_COOKIE['cart_session'])) {
    session_id($_COOKIE['cart_session']);
} else {
    // Create a new session ID and set cookie
    $session_id = 'cart' . substr(md5(uniqid()), 0, 16);
    setcookie('cart_session', $session_id, time() + 3600, '/');
    session_id($session_id);
}
session_start();

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get cart for this session
    $stmt = $conn->prepare("SELECT id FROM carts WHERE session_id = ?");
    $stmt->execute([session_id()]);
    $cart = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cart) {
        echo json_encode(['success' => true, 'message' => 'Cart already empty']);
        exit;
    }
    
    // Clear cart items
    $stmt = $conn->prepare("DELETE FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$cart['id']]);
    
    // Clear cart
    $stmt = $conn->prepare("DELETE FROM carts WHERE id = ?");
    $stmt->execute([$cart['id']]);
    
    // Clear session coupon
    unset($_SESSION['coupon']);
    
    echo json_encode([
        'success' => true,
        'message' => 'Cart cleared successfully'
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to clear cart: ' . $e->getMessage()
    ]);
}
?>
