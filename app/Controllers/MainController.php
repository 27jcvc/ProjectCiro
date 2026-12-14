<?php
/**
 * MainController.php - Front Controller (Controlador frontal)
 * 
 * Enruta las peticiones a los controladores específicos según la acción.
 * 
 * @package ProjectCiro\Controllers
 */

// Cargar modelos base
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../model/UserModel.php';
require_once __DIR__ . '/../../model/ArticleClass.php';
require_once __DIR__ . '/../../view/shop/ArticlesPage.php';

// Obtener acción de la URL
$action = $_GET['action'] ?? 'home';

// FIX: los enlaces de admin usan "?action=admin&admin_page=products&action=create"; al repetirse el parámetro, PHP conserva el último valor y el router recibía "create" (página en blanco/home). Se detecta ese caso y se conserva la sub-acción en 'admin_action' para que el controlador de admin la procese.
$adminSubActions = ['create', 'store', 'edit', 'update', 'delete', 'view'];
if (in_array($action, $adminSubActions, true) && isset($_GET['admin_page'])) {
    $_GET['admin_action'] = $action;
    $action = 'admin';
}

// Rutas públicas (no requieren login)
$publicActions = ['home', 'shop', 'register', 'login', 'logout', 'ajax', 'api', 'forgot-password', 'client', 'home_publicacions', 'home_productes', 'tienda_favoritos_login', 'contacto'];

// Proteger rutas privadas
if (!in_array($action, $publicActions, true)) {
    if (empty($_SESSION['user_id'])) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '/';
        header('Location: index.php?action=login');
        exit;
    }
}

// Rutas que requieren rol admin
$adminActions = ['admin'];
if (in_array($action, $adminActions, true)) {
    if (empty($_SESSION['user_id']) || ($_SESSION['user_rol'] ?? '') !== 'admin') {
        header('Location: index.php?action=login');
        exit;
    }
}

switch ($action) {
    case 'shop':
        require_once __DIR__ . '/Shop/ShopController.php';
        break;

    case 'register':
        require_once __DIR__ . '/Auth/RegisterController.php';
        break;

    case 'login':
        require_once __DIR__ . '/Auth/LoginController.php';
        break;

    case 'logout':
        require_once __DIR__ . '/Auth/LogoutController.php';
        break;

    case 'forgot-password':
        require_once __DIR__ . '/Auth/ForgotPasswordController.php';
        break;

    case 'client':
        require_once __DIR__ . '/Client/ClientController.php';
        break;

    case 'ajax':
        // FIX: la ruta apuntaba a app/Api/AjaxController.php; el archivo real está en app/Controllers/Api/, así que cualquier petición AJAX moría con "Failed opening required".
        require_once __DIR__ . '/Api/AjaxController.php';
        break;

    case 'api':
        // FIX: misma ruta incorrecta que 'ajax' (app/Api en vez de app/Controllers/Api).
        require_once __DIR__ . '/Api/ApiController.php';
        break;

    case 'admin':
        // FIX: solo se cargaba DashboardController; al abrir products/clients/orders PHP lanzaba "Class not found" porque ProductsController, ClientsController y OrdersController nunca se incluían.
        require_once __DIR__ . '/Admin/DashboardController.php';
        require_once __DIR__ . '/Admin/ProductsController.php';
        require_once __DIR__ . '/Admin/ClientsController.php';
        require_once __DIR__ . '/Admin/OrdersController.php';
        $adminPage = $_GET['admin_page'] ?? 'dashboard';
        switch ($adminPage) {
            case 'dashboard':
                $ctrl = new DashboardController();
                $ctrl->index();
                break;
            case 'products':
                $ctrl = new ProductsController();
                $ctrl->index();
                break;
            case 'clients':
                $ctrl = new ClientsController();
                $ctrl->index();
                break;
            case 'orders':
                $ctrl = new OrdersController();
                $ctrl->index();
                break;
            default:
                $ctrl = new DashboardController();
                $ctrl->index();
        }
        break;

    case 'home_publicacions':
        require_once __DIR__ . '/../../view/public/home_publicacions.php';
        break;

    case 'home_productes':
        require_once __DIR__ . '/../../view/public/home_productes.php';
        break;

    case 'tienda_favoritos_login':
        require_once __DIR__ . '/../../view/public/tienda_favoritos_login.php';
        break;

    case 'contacto':
        require_once __DIR__ . '/../../view/public/contacto.php';
        break;

    // Client pages (require login) - handled by ClientController via 'client' action
    // Admin pages (require admin) - handled by Admin controllers via 'admin' action

    case 'home':
    default:
        require_once __DIR__ . '/../../view/main/index.php';
        break;
}