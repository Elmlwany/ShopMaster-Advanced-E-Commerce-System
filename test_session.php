<?php
session_start();
echo "Session ID: " . session_id() . "\n";
echo "Session data: " . print_r($_SESSION, true) . "\n";

// Add product to cart
$_SESSION['cart'][1] = [
    'id' => 1,
    'name' => 'iPhone 15 Pro',
    'price' => 999.99,
    'image' => 'Big_phone_with_cart.jpg',
    'quantity' => 1
];

echo "After adding to cart:\n";
echo "Session data: " . print_r($_SESSION, true) . "\n";
?>
