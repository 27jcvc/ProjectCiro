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

// Rutas públicas (no requieren login)
$publicActions = ['home', 'shop', 'register', 'login', 'logout', 'ajax', 'api', 'forgot-password', 'client'];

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
        require_once __DIR__ . '/../Api/AjaxController.php';
        break;

    case 'api':
        require_once __DIR__ . '/../Api/ApiController.php';
        break;

    case 'admin':
        require_once __DIR__ . '/Admin/DashboardController.php';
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

    case 'home':
    default:
        require_once __DIR__ . '/../../view/main/index.php';
        break;
}