<?php
/**
 * ClientController.php - Controlador del panel de cliente
 * 
 * @package ProjectCiro\Controllers\Client
 */

require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../model/ArticleClass.php';

// Verificar que el usuario ha iniciado sesión
if (empty($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}

$clientPage = $_GET['client_page'] ?? 'dashboard';

$clientViews = [
    'dashboard' => 'Dashboard.php',
    'cart' => 'Cart.php',
    'orders' => 'Orders.php',
    'order_detail' => 'OrderDetail.php',
    'favorites' => 'Favorites.php',
    'addresses' => 'Addresses.php',
    'payments' => 'Payments.php',
    'settings' => 'Settings.php',
];

$viewFile = $clientViews[$clientPage] ?? 'Dashboard.php';
$viewPath = __DIR__ . '/../../../view/client/' . $viewFile;

if (file_exists($viewPath)) {
    include $viewPath;
} else {
    include __DIR__ . '/../../../view/client/Dashboard.php';
}