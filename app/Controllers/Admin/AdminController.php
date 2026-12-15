<?php
// Todos los módulos administrativos comparten esta comprobación de acceso.
if (empty($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}
if (($_SESSION['user_rol'] ?? '') !== 'admin') renderSiteError(403);

$modules = [
    'dashboard' => DashboardController::class,
    'products' => ProductsController::class,
    'clients' => ClientsController::class,
    'orders' => OrdersController::class,
];
$page = $_GET['admin_page'] ?? 'dashboard';
if (!is_string($page) || !isset($modules[$page])) renderSiteError(404);
$class = $modules[$page];
require_once __DIR__ . '/' . $class . '.php';
(new $class())->index();
