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
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php?action=client&client_page=orders';
    header('Location: index.php?action=login');
    exit;
}

// FIX: los formularios del panel (perfil, contraseña, direcciones, pagos) enviaban csrf_token pero ninguna vista lo validaba, dejando el panel expuesto a CSRF. Se valida una sola vez para todos los POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    exit('La sessió ha caducat. Torna-ho a provar.');
}

$clientPage = $_GET['client_page'] ?? 'orders';

// La pàgina d'inici del compte és "Les meves comandes" (disseny de Figma). El dashboard antic es redirigeix.
if ($clientPage === 'dashboard') {
    header('Location: index.php?action=client&client_page=orders');
    exit;
}

// La vista de botiga del client és la botiga real, no una maqueta dins del panell.
if ($clientPage === 'shop') {
    header('Location: index.php?action=shop');
    exit;
}

// FIX: el mapa apuntaba a Dashboard.php, OrderDetail.php y Settings.php (inexistentes), además de OrdersCart*.php que tampoco existen, y el fallback también usaba Dashboard.php. Cualquier página del panel de cliente terminaba en fatal error. Se enlazan los archivos reales.
$clientViews = [
    'cart' => 'ClientCart.php',
    'cart_sidebar' => 'CartSidebar.php',
    'cart_empty' => 'CartEmpty.php',
    'orders' => 'ClientOrders.php',
    'order_detail' => 'ClientOrderDetail.php',
    'favorites' => 'ClientFavorites.php',
    'addresses' => 'ClientAddresses.php',
    'payments' => 'ClientPayments.php',
    'settings' => 'ClientSettings.php',
];

$viewFile = $clientViews[$clientPage] ?? 'ClientOrders.php';
$viewPath = __DIR__ . '/../../../view/client/' . $viewFile;

// FIX: el fallback anterior también apuntaba a Dashboard.php (inexistente). Ahora cae en una vista que sí existe.
if (!file_exists($viewPath)) {
    $viewFile = 'ClientOrders.php';
    $viewPath = __DIR__ . '/../../../view/client/' . $viewFile;
}

// Las vistas Client*.php son fragmentos que esperan el layout; las mayúsculas (Cart.php, Shop.php...) ya incluyen ClientLayout por su cuenta.
// FIX: se pasaba el nombre ya escapado y las vistas volvían a aplicar htmlspecialchars(), mostrando "&amp;" en nombres con "&". Se pasa el valor original.
$userName = $_SESSION['user_nom'] ?? 'Usuari';
$userInitials = strtoupper(substr($_SESSION['user_nom'] ?? 'U', 0, 2));

// FIX: las vistas dinámicas se incluían sin layout y usaban $userName sin definirlo. Se captura su salida y se inyecta en ClientLayout para que la página sea completa.
$partialViews = ['ClientCart.php', 'ClientOrders.php', 'ClientOrderDetail.php', 'ClientFavorites.php', 'ClientAddresses.php', 'ClientPayments.php', 'ClientSettings.php'];
if (in_array($viewFile, $partialViews, true)) {
    ob_start();
    include $viewPath;
    $clientContent = ob_get_clean();
    include __DIR__ . '/../../../view/client/ClientLayout.php';
} else {
    include $viewPath;
}