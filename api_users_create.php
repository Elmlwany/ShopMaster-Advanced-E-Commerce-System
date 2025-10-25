<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Debug: Log the input data
    error_log("User create input: " . print_r($input, true));
    
    // Validate required fields
    $required_fields = ['name', 'email', 'password'];
    foreach ($required_fields as $field) {
        if (!isset($input[$field]) || empty($input[$field])) {
            echo json_encode([
                'success' => false,
                'error' => "Field '$field' is required"
            ]);
            exit;
        }
    }
    
    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$input['email']]);
    if ($stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'Email already exists'
        ]);
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($input['password'], PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $conn->prepare("
        INSERT INTO users (name, email, password_hash, role, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    
    $result = $stmt->execute([
        $input['name'],
        $input['email'],
        $hashed_password,
        $input['role'] ?? 'user'
    ]);
    
    // Debug: Log the result
    error_log("User insert result: " . ($result ? 'true' : 'false'));
    error_log("User insert error: " . print_r($stmt->errorInfo(), true));
    
    if ($result) {
        $user_id = $conn->lastInsertId();
        error_log("User created with ID: " . $user_id);
        
        // Get the created user (without password)
        $stmt = $conn->prepare("
            SELECT id, name, email, role, created_at 
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to create user: ' . print_r($stmt->errorInfo(), true)
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to create user: ' . $e->getMessage()
    ]);
}
?>
