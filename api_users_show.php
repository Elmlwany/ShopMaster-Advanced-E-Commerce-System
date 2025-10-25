<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $user_id = $_GET['id'] ?? null;
    
    // Debug logging
    error_log("API Show User - ID: " . $user_id);
    
    if (!$user_id) {
        echo json_encode([
            'success' => false,
            'error' => 'User ID is required'
        ]);
        exit;
    }
    
    // Get user by ID (without password)
    $stmt = $conn->prepare("
        SELECT id, name, email, role, created_at 
        FROM users 
        WHERE id = ?
    ");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug logging
    error_log("API Show User - Query result: " . print_r($user, true));
    
    if ($user) {
        echo json_encode([
            'success' => true,
            'data' => $user
        ]);
    } else {
        error_log("API Show User - User not found for ID: " . $user_id);
        echo json_encode([
            'success' => false,
            'error' => 'User not found'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch user: ' . $e->getMessage()
    ]);
}
?>
