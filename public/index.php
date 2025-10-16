<?php
// public/index.php

// 1. Autoload classes
require_once __DIR__ . '/../vendor/autoload.php';

// 2. Start the session
session_start();

// 3. Load configuration
$config = require_once __DIR__ . '/../config/database.php';

// 4. Establish database connection (using PDO for better security)
try {
    $pdo = new PDO(
        "mysql:host={$config['host']};dbname={$config['db']};charset=utf8mb4",
        $config['user'],
        $config['pass']
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

    // 5. Simple Routing
    $request_uri = rtrim(strtok($_SERVER['REQUEST_URI'], '?'), '/'); // Clean the URI
    $base_path = '/pos_restau';

    $route = str_replace($base_path, '', $request_uri);
    if ($route === '') {
        $route = '/';
    }

    switch ($route) {
        case '/':
            require __DIR__ . '/../src/Views/home.php';
            break;
        case '/login':
            $controller = new App\Controllers\AuthController($pdo);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->handleLogin();
            } else {
                $controller->showLoginForm();
            }
            break;
        case '/logout':
            $controller = new App\Controllers\AuthController($pdo);
            $controller->logout();
            break;
        case '/reports/product-summary':
            $controller = new App\Controllers\ReportController($pdo);
            $controller->productSummary();
            break;
        case '/reports/sales-report':
            $controller = new App\Controllers\ReportController($pdo);
            $controller->salesReport();
            break;
        case '/product/create':
            $controller = new App\Controllers\ProductController($pdo);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->handleCreate();
            } else {
                $controller->showCreateForm();
            }
            break;
        case '/product/list':
            $controller = new App\Controllers\ProductController($pdo);
            $controller->list();
            break;
        case '/product/delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\ProductController($pdo);
                $controller->delete();
            } else {
                header("Location: /pos_restau/product/list"); // Redirect if accessed via GET
            }
            break;
        case '/product/view':
            $controller = new App\Controllers\ProductController($pdo);
            $controller->view();
            break;
        case '/order/create':
            $controller = new App\Controllers\OrderController($pdo);
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller->saveOrder();
            } else {
                $controller->showOrderEntryForm();
            }
            break;
        case '/order/list':
            $controller = new App\Controllers\OrderController($pdo);
            $controller->list();
            break;
        case '/housekeeping/dater':
            $controller = new App\Controllers\HousekeepingController($pdo);
            $_SERVER['REQUEST_METHOD'] === 'POST' ? $controller->handleDateUpdate() : $controller->showDateForm();
            break;
        case '/housekeeping/types':
            $controller = new App\Controllers\HousekeepingController($pdo);
            $controller->showTypes();
            break;
        case '/housekeeping/types/create':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleCreateType();
            }
            break;
        case '/housekeeping/types/update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleUpdateType();
            }
            break;
        case '/housekeeping/types/delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleDeleteType();
            }
            break;
        case '/housekeeping/uom':
            $controller = new App\Controllers\HousekeepingController($pdo);
            $controller->showUoms();
            break;
        case '/housekeeping/uom/create':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleCreateUom();
            }
            break;
        case '/housekeeping/uom/update':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleUpdateUom();
            }
            break;
        case '/housekeeping/uom/delete':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleDeleteUom();
            }
            break;
        case '/housekeeping/user/list':
            $controller = new App\Controllers\HousekeepingController($pdo);
            $controller->listUsers();
            break;
        case '/housekeeping/user/create':
            $controller = new App\Controllers\HousekeepingController($pdo);
            $controller->showUserForm();
            break;
        case '/housekeeping/user/delete':
             if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->handleDeleteUser();
            }
            break;
        default:
            // Handle dynamic routes like /product/edit/{code}
            if (preg_match('#^/product/edit/([^/]+)$#', $route, $matches)) {
                $code = $matches[1];
                $controller = new App\Controllers\ProductController($pdo);
                $_SERVER['REQUEST_METHOD'] === 'POST' ? $controller->handleUpdate($code) : $controller->showEditForm($code);
                break;
            }
            // Handle dynamic routes like /order/view/{id}
            if (preg_match('#^/order/view/(\d+)$#', $route, $matches)) {
                // This route is not fully implemented yet, but we are preparing for it.
                // You would create a view() method in OrderController.
                break;
            }
            if (preg_match('#^/housekeeping/types/edit/([^/]+)$#', $route, $matches)) {
                $code = $matches[1];
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->showTypes($code);
                break;
            }
            if (preg_match('#^/housekeeping/uom/edit/([^/]+)$#', $route, $matches)) {
                $code = $matches[1];
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->showUoms($code);
                break;
            }
            if (preg_match('#^/housekeeping/user/edit/([^/]+)$#', $route, $matches)) {
                $code = $matches[1];
                $controller = new App\Controllers\HousekeepingController($pdo);
                $controller->showUserForm($code);
                break;
            }

            http_response_code(404);
            require __DIR__ . '/../src/Views/404.php';
            break;
    }

?>