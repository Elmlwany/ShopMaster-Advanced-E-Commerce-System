<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $input = json_decode(file_get_contents('php://input'), true);
    $product_id = $input['id'] ?? null;
    
    if (!$product_id) {
        echo json_encode([
            'success' => false,
            'error' => 'Product ID is required'
        ]);
        exit;
    }
    
    // Generate slug from name
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $input['name'])));
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Ensure slug is unique (excluding current product)
    $original_slug = $slug;
    $counter = 1;
    while (true) {
        $stmt_check = $conn->prepare("SELECT id FROM products WHERE slug = ? AND id != ?");
        $stmt_check->execute([$slug, $product_id]);
        if (!$stmt_check->fetch()) {
            break;
        }
        $slug = $original_slug . '-' . $counter;
        $counter++;
    }
    
    // Update product
    $stmt = $conn->prepare("
        UPDATE products 
        SET name = ?, slug = ?, description = ?, price = ?, category_id = ?, stock = ?, image = ?
        WHERE id = ?
    ");
    
    $result = $stmt->execute([
        $input['name'],
        $slug,
        $input['description'] ?? '',
        $input['price'],
        $input['category_id'],
        $input['stock'],
        $input['image'] ?? 'assets/images/Big_phone_with_cart.jpg',
        $product_id
    ]);
    
    if ($result) {
        // Get the updated product
        $stmt = $conn->prepare("
            SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?
        ");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to update product'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to update product: ' . $e->getMessage()
    ]);
}
?>
