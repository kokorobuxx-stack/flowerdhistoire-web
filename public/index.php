<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/helpers.php';
require_once __DIR__ . '/../app/Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../app/Controllers/AuthController.php';
require_once __DIR__ . '/../app/Controllers/ProductController.php';
require_once __DIR__ . '/../app/Controllers/OrderController.php';
require_once __DIR__ . '/../app/Controllers/ChatController.php';

$route = $_GET['route'] ?? 'dashboard';
$authController    = new AuthController();
$productController = new ProductController();
$orderController   = new OrderController();
$chatController    = new ChatController();

switch ($route) {
    case 'login':
        $authController->showLogin();
        break;

    case 'login-process':
        $authController->login();
        break;

    case 'logout':
        $authController->logout();
        break;

    case 'products':
        $productController->index();
        break;

    case 'product-create':
        $productController->create();
        break;

    case 'product-store':
        $productController->store();
        break;

    case 'product-edit':
        $productController->edit();
        break;

    case 'product-update':
        $productController->update();
        break;

    case 'product-delete':
        $productController->delete();
        break;

    case 'orders':
        $orderController->index();
        break;

    case 'order-create':
        $orderController->create();
        break;

    case 'order-store':
        $orderController->store();
        break;

    case 'order-status':
        $orderController->updateStatus();
        break;

    case 'order-delete':
        $orderController->delete();
        break;

    case 'order-export':
        $orderController->exportCsv();
        break;

    case 'chat-send':
        $chatController->send();
        break;

    case 'chat-history':
        $chatController->history();
        break;

    case 'dashboard':
    default:
        $user = AuthMiddleware::check();
        $pdo = Database::getConnection();

        $stats = [
            'total_products' => $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
            'total_orders'   => $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'pending_orders' => $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('Menunggu','Diproses')")->fetchColumn(),
            'revenue'        => $pdo->query("SELECT COALESCE(SUM(total_price), 0) FROM orders WHERE status != 'Dibatalkan'")->fetchColumn(),
        ];

        $recentOrders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 5')->fetchAll();
        require __DIR__ . '/../views/dashboard.php';
        break;
}