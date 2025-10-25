<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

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
    
    // Get cart data from database using session
    $cart_items = [];
    $subtotal = 0;
    $discount = 0;
    $shipping = 0;
    $total = 0;
    
    // Get cart items from database
    $stmt = $conn->prepare("
        SELECT ci.*, p.name, p.price, p.image 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        JOIN carts c ON ci.cart_id = c.id
        WHERE c.session_id = ?
    ");
    $stmt->execute([session_id()]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format cart items
    foreach ($items as $item) {
        $cart_items[] = [
            'id' => $item['product_id'],
            'name' => $item['name'],
            'price' => (float)$item['price'],
            'quantity' => (int)$item['quantity'],
            'image' => $item['image'] ?: 'assets/images/Big_phone_with_cart.jpg'
        ];
        $subtotal += (float)$item['price'] * (int)$item['quantity'];
    }
    
    // Apply coupon if exists
    if (isset($_SESSION['coupon'])) {
        $coupon = $_SESSION['coupon'];
        if ($coupon['discount_type'] === 'percent') {
            $discount = $subtotal * ($coupon['discount_value'] / 100);
        } else {
            $discount = $coupon['discount_value'];
        }
    }
    
    $total = $subtotal - $discount;
    
    echo json_encode([
        'success' => true,
        'items' => $cart_items,
        'subtotal' => $subtotal,
        'discount' => $discount,
        'shipping' => $shipping,
        'total' => $total,
        'coupon' => $_SESSION['coupon'] ?? null
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to load cart: ' . $e->getMessage(),
        'items' => [],
        'subtotal' => 0,
        'discount' => 0,
        'shipping' => 0,
        'total' => 0,
        'coupon' => null
    ]);
}
?>
