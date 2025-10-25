<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Simple routing
$page = $_GET['page'] ?? 'home';

switch($page) {
    case 'home':
        include 'pages/home.php';
        break;
    case 'products':
        include 'pages/products.php';
        break;
    case 'product':
        include 'pages/product-detail.php';
        break;
    case 'cart':
        include 'pages/cart.php';
        break;
    case 'checkout':
        include 'pages/checkout.php';
        break;
    case 'login':
        include 'pages/login.php';
        break;
    case 'register':
        include 'pages/register.php';
        break;
    case 'profile':
        include 'pages/profile.php';
        break;
    case 'orders':
        include 'pages/orders.php';
        break;
    case 'admin':
        include 'pages/admin/dashboard.php';
        break;
    default:
        include 'pages/404.php';
}
?>

