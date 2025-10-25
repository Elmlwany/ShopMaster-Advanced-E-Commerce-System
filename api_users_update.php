<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    $input = json_decode(file_get_contents('php://input'), true);
    $user_id = $input['id'] ?? null;
    
    if (!$user_id) {
        echo json_encode([
            'success' => false,
            'error' => 'User ID is required'
        ]);
        exit;
    }
    
    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    if (!$stmt->fetch()) {
        echo json_encode([
            'success' => false,
            'error' => 'User not found'
        ]);
        exit;
    }
    
    // Build update query
    $update_fields = [];
    $params = [];
    
    if (isset($input['name'])) {
        $update_fields[] = "name = ?";
        $params[] = $input['name'];
    }
    if (isset($input['email'])) {
        // Check if email already exists (excluding current user)
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$input['email'], $user_id]);
        if ($stmt->fetch()) {
            echo json_encode([
                'success' => false,
                'error' => 'Email already exists'
            ]);
            exit;
        }
        $update_fields[] = "email = ?";
        $params[] = $input['email'];
    }
    if (isset($input['password']) && !empty($input['password'])) {
        $update_fields[] = "password_hash = ?";
        $params[] = password_hash($input['password'], PASSWORD_DEFAULT);
    }
    if (isset($input['role'])) {
        $update_fields[] = "role = ?";
        $params[] = $input['role'];
    }
    
    if (empty($update_fields)) {
        echo json_encode([
            'success' => false,
            'error' => 'No fields to update'
        ]);
        exit;
    }
    
    $params[] = $user_id;
    $sql = "UPDATE users SET " . implode(', ', $update_fields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $result = $stmt->execute($params);
    
    if ($result) {
        // Get the updated user
        $stmt = $conn->prepare("
            SELECT id, name, email, role, created_at 
            FROM users 
            WHERE id = ?
        ");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $user
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Failed to update user'
        ]);
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to update user: ' . $e->getMessage()
    ]);
}
?>
