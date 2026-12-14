<?php
/**
 * MainController.php - Front Controller (Controlador frontal)
 *
 * Enruta las peticiones a los controladores específicos según la acción.
 *
 * @package ProjectCiro\Controllers
 */

require_once __DIR__ . '/ErrorController.php';

// Cargar modelos base
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../model/UserModel.php';
require_once __DIR__ . '/../../model/ArticleClass.php';

// Obtener acción de la URL
$action = $_GET['action'] ?? 'home';

// Los enlaces antiguos de administración repetían «action». Recuperamos la operación en admin_action para conservar esos enlaces.
$adminSubActions = ['create', 'store', 'edit', 'update', 'delete', 'view'];
if (in_array($action, $adminSubActions, true) && isset($_GET['admin_page'])) {
    $_GET['admin_action'] = $action;
    $action = 'admin';
}

// Acciones reconocidas fuera del panel de administración. Cliente, API y AJAX comprueban los permisos en sus propios controladores.
$publicActions = ['home', 'inicio', 'inici', 'shop', 'register', 'login', 'logout', 'ajax', 'api', 'forgot-password', 'client', 'home_publicacions', 'home_productes', 'tienda_favoritos_login', 'contact', 'contacte', 'contacto'];

if (!in_array($action, $publicActions, true) && $action !== 'admin') {
    renderSiteError(404);
}

// Rutas que requieren rol admin
$adminActions = ['admin'];
if (in_array($action, $adminActions, true)) {
    if (!empty($_SESSION['user_id']) && ($_SESSION['user_rol'] ?? '') !== 'admin') renderSiteError(403);
    if (empty($_SESSION['user_id'])) {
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
        // Las peticiones de la interfaz usan ajax_action y esperan JSON.
        require_once __DIR__ . '/Api/AjaxController.php';
        break;

    case 'api':
        // La API REST determina la operación a partir de la URL y el método HTTP.
        require_once __DIR__ . '/Api/ApiController.php';
        break;

    case 'admin':
        // admin_page selecciona el módulo del panel. Cada módulo decide qué hacer con la petición.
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
                renderSiteError(404);
        }
        break;

    case 'home_productes':
    case 'tienda_favoritos_login':
        require_once __DIR__ . '/Shop/ShopController.php';
        break;

    case 'contact':
    case 'contacte':
    case 'contacto':
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            // No hay servicio de entrega de solicitudes configurado.
            renderSiteError(503);
        }
        require_once __DIR__ . '/../../view/public/contacto.php';
        break;

    // Los enlaces antiguos y los nombres en ambos idiomas llevan a la misma portada.
    case 'inicio':
    case 'inici':
    case 'home_publicacions':
    case 'home':
        require_once __DIR__ . '/../../view/main/index.php';
        break;
}
