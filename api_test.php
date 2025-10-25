<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Test insert
    $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, stock, created_at) VALUES (?, ?, ?, ?, NOW())");
    $result = $stmt->execute(['Test Product', 99.99, 1, 10]);
    
    if ($result) {
        $product_id = $conn->lastInsertId();
        echo json_encode([
            'success' => true,
            'message' => 'Product created successfully',
            'product_id' => $product_id
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create product',
            'error_info' => $stmt->errorInfo()
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
