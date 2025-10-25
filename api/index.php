<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../config/database.php';
require_once '../config/jwt.php';
require_once '../includes/functions.php';

$request = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($request, PHP_URL_PATH);

// Remove query string and get the path
$path = strtok($path, '?');

// Handle different path formats
if (strpos($path, '/api/') === 0) {
    $path = substr($path, 5); // Remove '/api/'
} elseif (strpos($path, '/api') === 0) {
    $path = substr($path, 4); // Remove '/api'
}

// If path is empty, set to root
if (empty($path)) {
    $path = '/';
}

// Get JWT token from header
$headers = getallheaders();
$token = null;
if (isset($headers['Authorization'])) {
    $token = str_replace('Bearer ', '', $headers['Authorization']);
}

// Debug logging
error_log("API Request - Path: $path, Method: $method");

// Route API requests
if ($path === '/login' && $method === 'POST') {
    include 'auth/login.php';
} elseif ($path === '/register' && $method === 'POST') {
    include 'auth/register.php';
} elseif ($path === '/logout' && $method === 'POST') {
    include 'auth/logout.php';
} elseif ($path === '/products' && $method === 'GET') {
    include 'products/index.php';
} elseif ($path === '/products' && $method === 'POST') {
    error_log("Routing to products/create.php");
    include 'products/create.php';
} elseif ($path === '/products/update.php' && $method === 'POST') {
    include 'products/update.php';
} elseif ($path === '/products/delete.php' && $method === 'POST') {
    include 'products/delete.php';
} elseif (preg_match('/^\/products\/(\d+)$/', $path, $matches)) {
    if ($method === 'GET') {
        include 'products/show.php';
    } elseif ($method === 'PUT') {
        include 'products/update.php';
    } elseif ($method === 'DELETE') {
        include 'products/delete.php';
    }
} elseif ($path === '/cart/add' && $method === 'POST') {
    include 'cart/add.php';
} elseif ($path === '/cart' && $method === 'GET') {
    include 'cart/index.php';
} elseif ($path === '/cart/remove' && $method === 'DELETE') {
    include 'cart/remove.php';
} elseif ($path === '/cart/apply-coupon' && $method === 'POST') {
    include 'cart/apply-coupon.php';
} elseif ($path === '/cart/set-shipping' && $method === 'POST') {
    include 'cart/set-shipping.php';
} elseif ($path === '/orders' && $method === 'GET') {
    include 'orders/index.php';
} elseif ($path === '/orders' && $method === 'POST') {
    include 'orders/create.php';
} elseif ($path === '/users' && $method === 'GET') {
    include 'users/index.php';
} elseif ($path === '/users/delete.php' && $method === 'POST') {
    include 'users/delete.php';
} elseif ($path === '/categories' && $method === 'GET') {
    include 'categories/index.php';
} elseif ($path === '/coupons' && $method === 'GET') {
    include 'coupons/index.php';
} elseif ($path === '/coupons' && $method === 'POST') {
    include 'coupons/create.php';
} elseif ($path === '/coupons/delete.php' && $method === 'POST') {
    include 'coupons/delete.php';
} elseif ($path === '/shipping' && $method === 'GET') {
    include 'shipping/index.php';
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Endpoint not found']);
}
?>

