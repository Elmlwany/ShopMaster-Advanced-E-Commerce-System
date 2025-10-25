<?php
require_once '../../config/database.php';
require_once '../../includes/functions.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // For now, allow access without authentication for testing
    // In production, you should check admin authentication
    $is_admin = true;
    
    // Start session if not already started
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Debug: Log the input data
    error_log("Product create input: " . print_r($input, true));
    
    // Validate required fields
    $required_fields = ['name', 'price', 'category_id', 'stock'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            echo json_encode([
                'success' => false,
                'error' => "Field '$field' is required"
            ]);
            exit;
        }
    }
    
    // Generate slug from name
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $input['name'])));
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Ensure slug is unique
    $original_slug = $slug;
    $counter = 1;
    while (true) {
        $stmt_check = $conn->prepare("SELECT id FROM products WHERE slug = ?");
        $stmt_check->execute([$slug]);
        if (!$stmt_check->fetch()) {
            break;
        }
        $slug = $original_slug . '-' . $counter;
        $counter++;
    }
    
    // Insert new product
    $stmt = $conn->prepare("
        INSERT INTO products (name, slug, description, price, category_id, stock, image, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        $input['name'],
        $slug,
        $input['description'] ?? '',
        $input['price'],
        $input['category_id'],
        $input['stock'],
        $input['image'] ?? 'assets/images/Big_phone_with_cart.jpg'
    ]);
    
    // Debug: Log the result
    error_log("Product insert result: " . ($result ? 'true' : 'false'));
    error_log("Product insert error: " . print_r($stmt->errorInfo(), true));
    
    if ($result) {
        $product_id = $conn->lastInsertId();
        error_log("Product created with ID: " . $product_id);
        
        // Get the created product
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
            'message' => 'Product created successfully',
            'data' => $product
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create product: ' . print_r($stmt->errorInfo(), true)
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create product: ' . $e->getMessage()
    ]);
}
?>
