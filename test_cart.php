<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Test adding product to cart
$product_id = 1;
$quantity = 1;

echo "Testing addToCart function...\n";
echo "Product ID: $product_id\n";
echo "Quantity: $quantity\n";

if (addToCart($product_id, $quantity)) {
    echo "SUCCESS: Product added to cart\n";
    echo "Cart count: " . getCartCount() . "\n";
    echo "Cart contents:\n";
    print_r($_SESSION['cart']);
} else {
    echo "ERROR: Failed to add product to cart\n";
}
?>
