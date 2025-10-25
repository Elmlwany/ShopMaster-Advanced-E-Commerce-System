<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

header('Content-Type: application/json');

// Debug session
error_log("Cart API - Session ID: " . session_id());
error_log("Cart API - Session data: " . print_r($_SESSION, true));

// Force session start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Try to restore session from cookie
if (isset($_COOKIE['cart_session'])) {
    session_id($_COOKIE['cart_session']);
}

$cart_items = $_SESSION['cart'] ?? [];
$subtotal = 0;
$discount = 0;
$shipping = 0;
$total = 0;

// Calculate subtotal
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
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

// Apply shipping if selected
if (isset($_SESSION['shipping'])) {
    $shipping = $_SESSION['shipping']['cost'];
}

$total = $subtotal - $discount + $shipping;

echo json_encode([
    'items' => array_values($cart_items),
    'subtotal' => $subtotal,
    'discount' => $discount,
    'shipping' => $shipping,
    'total' => $total,
    'coupon' => $_SESSION['coupon'] ?? null,
    'shipping_method' => $_SESSION['shipping'] ?? null
]);
?>
