<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $product_id = $_GET['id'] ?? null;
    
    // Debug logging
    error_log("API Show Product - ID: " . $product_id);
    
    if (!$product_id) {
        echo json_encode([
            'success' => false,
            'error' => 'Product ID is required'
        ]);
        exit;
    }
    
    // Get product by ID
    $stmt = $conn->prepare("
        SELECT p.*, c.name as category_name 
        FROM products p 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?
    ");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug logging
    error_log("API Show Product - Query result: " . print_r($product, true));
    
    if ($product) {
        echo json_encode([
            'success' => true,
            'data' => $product
        ]);
    } else {
        error_log("API Show Product - Product not found for ID: " . $product_id);
        echo json_encode([
            'success' => false,
            'error' => 'Product not found'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch product: ' . $e->getMessage()
    ]);
}
?>
