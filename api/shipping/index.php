<?php
require_once '../../config/database.php';

$db = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare("SELECT * FROM shipping_methods WHERE is_active = 1 ORDER BY cost");
$stmt->execute();
$shipping_methods = $stmt->fetchAll();

echo json_encode($shipping_methods);
?>

