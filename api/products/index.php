<?php
require_once '../../config/database.php';

header('Content-Type: application/json');

try {
    $db = new Database();
    $conn = $db->getConnection();

    $page = $_GET['page'] ?? 1;
    $limit = $_GET['limit'] ?? 12;
    $search = $_GET['search'] ?? '';
    $category = $_GET['category'] ?? '';
    $sort = $_GET['sort'] ?? 'name';
    $order = $_GET['order'] ?? 'ASC';

    $offset = ($page - 1) * $limit;

    $where_conditions = [];
    $params = [];

    if (!empty($search)) {
        $where_conditions[] = "(p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    if (!empty($category)) {
        $where_conditions[] = "p.category_id = ?";
        $params[] = $category;
    }

    $where_clause = !empty($where_conditions) ? "WHERE " . implode(" AND ", $where_conditions) : "";

    $valid_sorts = ['name', 'price', 'created_at'];
    $sort = in_array($sort, $valid_sorts) ? $sort : 'name';
    $order = strtoupper($order) === 'DESC' ? 'DESC' : 'ASC';

    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            $where_clause 
            ORDER BY p.$sort $order 
            LIMIT $limit OFFSET $offset";

    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total count for pagination
    $count_sql = "SELECT COUNT(*) as total FROM products p $where_clause";
    $count_stmt = $conn->prepare($count_sql);
    $count_stmt->execute($params);
    $total = $count_stmt->fetch()['total'];

    echo json_encode([
        'success' => true,
        'data' => $products,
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
        'error' => 'Failed to load products: ' . $e->getMessage()
    ]);
}
?>

