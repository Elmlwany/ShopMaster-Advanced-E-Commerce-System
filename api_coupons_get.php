<?php
require_once 'config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Get all coupons
    $stmt = $conn->prepare("
        SELECT * FROM coupons 
        ORDER BY created_at DESC
    ");
    $stmt->execute();
    $coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'data' => $coupons
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to fetch coupons: ' . $e->getMessage()
    ]);
}
?>
