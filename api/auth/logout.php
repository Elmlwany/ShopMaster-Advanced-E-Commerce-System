<?php
session_start();
require_once '../../config/database.php';
require_once '../../config/jwt.php';
require_once '../../includes/functions.php';

// Clear session
session_destroy();

// Clear JWT token (client-side responsibility)
echo json_encode([
    'success' => true,
    'message' => 'Logged out successfully'
]);
?>

