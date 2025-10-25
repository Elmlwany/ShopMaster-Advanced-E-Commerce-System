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

    $page = $_GET['page'] ?? 1;
    $limit = $_GET['limit'] ?? 10;
    $offset = ($page - 1) * $limit;

    if ($is_admin) {
        // Admin can see all orders
        $stmt = $conn->prepare("SELECT o.*, s.name as shipping_method, u.name as customer_name
                               FROM orders o 
                               LEFT JOIN shipping_methods s ON o.shipping_id = s.id 
                               LEFT JOIN users u ON o.user_id = u.id
                               ORDER BY o.created_at DESC 
                               LIMIT ? OFFSET ?");
        $stmt->execute([$limit, $offset]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders");
        $count_stmt->execute();
        $total = $count_stmt->fetch()['total'];
    } else {
        // Regular user sees only their orders
        if (!isset($_SESSION['user_id'])) {
            echo json_encode([
                'success' => false,
                'error' => 'Authentication required'
            ]);
            exit;
        }
        
        $user_id = $_SESSION['user_id'];
        $stmt = $conn->prepare("SELECT o.*, s.name as shipping_method 
                               FROM orders o 
                               LEFT JOIN shipping_methods s ON o.shipping_id = s.id 
                               WHERE o.user_id = ? 
                               ORDER BY o.created_at DESC 
                               LIMIT ? OFFSET ?");
        $stmt->execute([$user_id, $limit, $offset]);
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $count_stmt = $conn->prepare("SELECT COUNT(*) as total FROM orders WHERE user_id = ?");
        $count_stmt->execute([$user_id]);
        $total = $count_stmt->fetch()['total'];
    }

    echo json_encode([
        'success' => true,
        'data' => $orders,
        'pagination' => [
            'current_page' => (int)$page,
            'per_page' => (int)$limit,
            'total' => (int)$total,
            'total_pages' => ceil($total / $limit)
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Failed to load orders: ' . $e->getMessage()
    ]);
}
?>

