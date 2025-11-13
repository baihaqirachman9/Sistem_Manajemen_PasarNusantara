<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/models/Product.php';
require_once __DIR__ . '/controllers/ProductController.php';

$controller = new ProductController($pdo);
$route = $_GET['route'] ?? 'products';

switch ($route) {
    case 'products':
        $controller = new ProductController($pdo);
        $controller->index();
        break;
    case 'products/create':
        $controller = new ProductController($pdo);
        $controller->create();
        break;
    case 'products/edit':
        $controller = new ProductController($pdo);
        $controller->edit();
        break;
    case 'products/delete':
        $controller = new ProductController($pdo);
        $controller->delete();
        break;
}

