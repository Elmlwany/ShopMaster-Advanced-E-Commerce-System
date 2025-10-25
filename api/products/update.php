<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // For now, allow access without authentication for testing
    $is_admin = true;
    
    // Start session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $product_id = $input['id'] ?? null;
    
    if (!$product_id) {
        echo json_encode([
            'success' => false,
            'error' => 'Product ID is required'
        ]);
        exit;
    }
    
    // Check if product exists
    $stmt = $conn->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    if (!$stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'Product not found'
        ]);
        exit;
    }
    
    // Update product
    $update_fields = [];
    $params = [];
    
    if (isset($input['name'])) {
        $update_fields[] = "name = ?";
        $params[] = $input['name'];
        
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
        
        $update_fields[] = "slug = ?";
        $params[] = $slug;
    }
    if (isset($input['description'])) {
        $update_fields[] = "description = ?";
        $params[] = $input['description'];
    }
    if (isset($input['price'])) {
        $update_fields[] = "price = ?";
        $params[] = $input['price'];
    }
    if (isset($input['category_id'])) {
        $update_fields[] = "category_id = ?";
        $params[] = $input['category_id'];
    }
    if (isset($input['stock'])) {
        $update_fields[] = "stock = ?";
        $params[] = $input['stock'];
    }
    if (isset($input['image'])) {
        $update_fields[] = "image = ?";
        $params[] = $input['image'];
    }
    
    if (empty($update_fields)) {
        echo json_encode([
            'success' => false,
            'error' => 'No fields to update'
        ]);
        exit;
    }
    
    $params[] = $product_id;
    $sql = "UPDATE products SET " . implode(', ', $update_fields) . " WHERE id = ?";
    
    $stmt = $conn->prepare($sql);
    $result = $stmt->execute($params);
    
    if ($result) {
        // Get updated product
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
