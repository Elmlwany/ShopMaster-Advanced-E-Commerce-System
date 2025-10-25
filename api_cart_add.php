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

// Debug session
error_log("Session ID: " . session_id());
error_log("Session data: " . print_r($_SESSION, true));

// Force session start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$input = json_decode(file_get_contents('php://input'), true);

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

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get or create cart for this session
    $stmt = $conn->prepare("SELECT id FROM carts WHERE session_id = ?");
    $stmt->execute([session_id()]);
    $cart = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$cart) {
        // Create new cart
        $stmt = $conn->prepare("INSERT INTO carts (session_id) VALUES (?)");
        $stmt->execute([session_id()]);
        $cart_id = $conn->lastInsertId();
    } else {
        $cart_id = $cart['id'];
    }
    
    // Get product details
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$product) {
        echo json_encode(['success' => false, 'error' => 'Product not found']);
        exit;
    }
    
    // Check if item already exists in cart
    $stmt = $conn->prepare("SELECT * FROM cart_items WHERE cart_id = ? AND product_id = ?");
    $stmt->execute([$cart_id, $product_id]);
    $existing_item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($existing_item) {
        // Update quantity
        $new_quantity = $existing_item['quantity'] + $quantity;
        $stmt = $conn->prepare("UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND product_id = ?");
        $stmt->execute([$new_quantity, $cart_id, $product_id]);
    } else {
        // Add new item
        $stmt = $conn->prepare("INSERT INTO cart_items (cart_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$cart_id, $product_id, $quantity, $product['price']]);
    }
    
    // Set cookie to maintain session across requests
    setcookie('cart_session', session_id(), time() + 3600, '/');
    
    // Get updated cart count
    $stmt = $conn->prepare("SELECT SUM(quantity) as total FROM cart_items WHERE cart_id = ?");
    $stmt->execute([$cart_id]);
    $cart_count = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart',
        'cart_count' => (int)$cart_count
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Failed to add to cart: ' . $e->getMessage()]);
}
?>
