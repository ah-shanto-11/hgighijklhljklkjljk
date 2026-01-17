<?php
session_start();

// Config & Helpers
include_once __DIR__ . '/../config/database.php';
include_once __DIR__ . '/../src/Controllers/AuthController.php';

// Controllers
$authController = new AuthController();
include_once __DIR__ . '/../src/Controllers/InventoryController.php';
$inventoryController = new InventoryController();
include_once __DIR__ . '/../src/Controllers/SalesController.php';
$salesController = new SalesController();

// Routing Logic
$action = $_GET['action'] ?? null;
$page = $_GET['page'] ?? 'dashboard';

// Handle Auth Actions
if ($action === 'login') {
    $authController->login();
    exit;
} elseif ($action === 'logout') {
    $authController->logout();
    exit;
}

// Handle Inventory Actions
if ($action === 'add_medicine') {
    $inventoryController->add();
    exit;
} elseif ($action === 'edit_medicine') {
    $inventoryController->update();
    exit;
} elseif ($action === 'delete_medicine') {
    $inventoryController->delete($_GET['id']);
    exit;
}

// Handle Sales Actions
if ($action === 'checkout') {
    $salesController->checkout();
    exit;
}

// Authentication Check
if (!isset($_SESSION['user_id'])) {
    // If not logged in, show login page (via AuthController to handle errors if any)
    $authController->login();
    exit;
}

// Protected Routes
include __DIR__ . '/../src/Views/layouts/header.php';

switch ($page) {
    case 'dashboard':
        include __DIR__ . '/../src/Views/dashboard.php';
        break;
    case 'inventory':
        $inventoryController->index();
        break;
    case 'pos':
        $salesController->index();
        break;
    default:
        echo "<h1>404 Not Found</h1>";
        break;
}

include __DIR__ . '/../src/Views/layouts/footer.php';
?>
