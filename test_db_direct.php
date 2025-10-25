<?php
require_once 'config/database.php';

echo "<h2>Direct Database Test</h2>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Test insert
    $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, stock, created_at) VALUES (?, ?, ?, ?, NOW())");
    $result = $stmt->execute(['Test Product Direct', 99.99, 1, 10]);
    
    if ($result) {
        $product_id = $conn->lastInsertId();
        echo "<p style='color: green;'>✅ Product inserted successfully! ID: $product_id</p>";
        
        // Verify the product exists
        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            echo "<p style='color: green;'>✅ Product verified in database:</p>";
            echo "<pre>" . print_r($product, true) . "</pre>";
        } else {
            echo "<p style='color: red;'>❌ Product not found after insert!</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Insert failed</p>";
        echo "<p>Error: " . print_r($stmt->errorInfo(), true) . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error: " . $e->getMessage() . "</p>";
}
?>
