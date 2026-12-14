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

// Todos los formularios del panel pasan por esta comprobación antes de cargar su controlador.
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && !hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
    renderSiteError(403);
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

// Las rutas resuelven nombres de archivo solo desde este mapa.
$pages = [
    'orders' => 'Orders',
    'order_detail' => 'OrderDetail',
    'cart' => 'Cart',
    'favorites' => 'Favorites',
    'addresses' => 'Addresses',
    'payments' => 'Payments',
    'settings' => 'Settings',
];
$currentPage = $clientPage;
$settingsAction = $_GET['settings_action'] ?? 'profile';
$userName = $_SESSION['user_nom'] ?? 'Usuari';
$userEmail = $_SESSION['user_email'] ?? '';
$csrfToken = $_SESSION['csrf_token'] ?? '';

// Estas dos vistas incluyen su propia plantilla. Las demás comparten ClientLayout.
$standalone = ['cart_sidebar' => 'CartSidebar.php', 'cart_empty' => 'CartEmpty.php'];
if (!is_string($clientPage)) renderSiteError(404);
if (!isset($standalone[$clientPage])) {
    if (!isset($pages[$clientPage])) renderSiteError(404);
    $section = $pages[$clientPage];
    require __DIR__ . '/' . $section . 'Controller.php';
}

// Calculamos los contadores después de procesar la sección para reflejar los cambios del carrito y de favoritos.
$cartCount = 0;
foreach (($_SESSION['cart'] ?? []) as $cartItem) {
    $cartCount += is_array($cartItem) ? (int) ($cartItem['quantity'] ?? 0) : (int) $cartItem;
}
$wishlistCount = count($_SESSION['wishlist'] ?? []);

// El aviso se muestra una sola vez, incluso si se recarga la página.
$clientFlash = $_SESSION['client_flash'] ?? null;
unset($_SESSION['client_flash']);

$viewRoot = __DIR__ . '/../../../view/client/';
if (isset($standalone[$clientPage])) {
    require $viewRoot . $standalone[$clientPage];
    return;
}

// Renderizamos primero la sección para que la plantilla pueda colocarla junto al menú del cliente.
ob_start();
require $viewRoot . 'Client' . $section . '.php';
$clientContent = ob_get_clean();
require $viewRoot . 'ClientLayout.php';
