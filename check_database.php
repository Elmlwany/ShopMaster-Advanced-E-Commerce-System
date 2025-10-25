<?php
require_once 'config/database.php';

echo "<h2>Database Connection Test</h2>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "<p style='color: green;'>✅ Database connection successful!</p>";
    
    // Check if tables exist
    $tables = ['users', 'products', 'categories', 'orders', 'order_items', 'carts', 'cart_items', 'coupons', 'shipping_methods'];
    
    echo "<h3>Table Check:</h3>";
    foreach ($tables as $table) {
        $stmt = $conn->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if ($stmt->fetch()) {
            echo "<p style='color: green;'>✅ Table '$table' exists</p>";
            
            // Count records
            $count_stmt = $conn->prepare("SELECT COUNT(*) as count FROM $table");
            $count_stmt->execute();
            $count = $count_stmt->fetch()['count'];
            echo "<p style='margin-left: 20px;'>Records: $count</p>";
        } else {
            echo "<p style='color: red;'>❌ Table '$table' does not exist</p>";
        }
    }
    
    // Check products table structure
    echo "<h3>Products Table Structure:</h3>";
    $stmt = $conn->prepare("DESCRIBE products");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test insert
    echo "<h3>Test Insert:</h3>";
    $test_name = 'Test Product ' . time();
    $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, stock, created_at) VALUES (?, ?, ?, ?, NOW())");
    $result = $stmt->execute([$test_name, 99.99, 1, 10]);
    
    if ($result) {
        $product_id = $conn->lastInsertId();
        echo "<p style='color: green;'>✅ Test insert successful! Product ID: $product_id</p>";
        
        // Clean up test record
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        echo "<p style='color: blue;'>🧹 Test record cleaned up</p>";
    } else {
        echo "<p style='color: red;'>❌ Test insert failed</p>";
        echo "<p>Error: " . print_r($stmt->errorInfo(), true) . "</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Database error: " . $e->getMessage() . "</p>";
}
?>
