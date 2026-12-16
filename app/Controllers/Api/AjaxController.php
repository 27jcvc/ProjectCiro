<?php
// Atiende operaciones de la interfaz sin recargar la página. ajax_action identifica la operación solicitada.
// La respuesta JSON permite al JavaScript distinguir un resultado correcto de un error y actualizar solo la parte afectada.
// Carga las consultas para la relación entre usuarios y joyas favoritas.
require_once __DIR__ . '/../../../model/FavoritesModel.php';
// El catálogo público filtra las joyas por disponibilidad.
require_once __DIR__ . '/../../../model/CatalogModel.php';
/**
 * AjaxController.php - Endpoints AJAX per peticions asíncrones
 *
 * @package ProjectCiro\Controllers\Api
 */

// Operaciones sobre una joya por su ID.
require_once __DIR__ . '/../../../model/ArticleModel.php';
// Consultas de usuarios y sesiones recordadas.
require_once __DIR__ . '/../../../model/UserModel.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

/**
 * Envía datos y un mensaje opcional en el formato que espera la tienda.
 * El tipo never indica que la respuesta termina aquí y no se añade HTML al JSON.
 *
 * @param mixed $data Datos de la respuesta, por ejemplo ['id' => 12].
 * @param string $message Mensaje que se comunica al recibir la respuesta.
 * @return never Finaliza la petición tras emitir JSON.
 */
function ajaxSuccess(mixed $data = null, string $message = ''): never {
    // Codificar la respuesta completa conserva los tipos de los campos y escapa las comillas que
    // puedan contener los mensajes.
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Comunica un error al cliente AJAX.
 *
 * @param string $message Mensaje que se comunica al recibir la respuesta.
 * @param int $code Código HTTP, por ejemplo 400 para una petición incorrecta.
 * @param mixed $errors Detalles del fallo, por ejemplo los campos inválidos.
 * @return never Finaliza la petición tras emitir JSON.
 */
function ajaxError(string $message, int $code = 400, mixed $errors = null): never {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$action = $_GET['ajax_action'] ?? ($_POST['ajax_action'] ?? '');
if (!is_string($action)) ajaxError('Acción AJAX no válida', 400);

try {
    switch ($action) {
        case 'cart_add':
        case 'cart_update':
        case 'cart_remove':
        case 'cart_get':
        case 'cart_clear':
            // Delega las operaciones AJAX de la cesta en el controlador que gestiona las cantidades.
            require __DIR__ . '/CartController.php';
            break;

        case 'wishlist_toggle':
        case 'wishlist_get':
            // Delega las operaciones AJAX de favoritos en el controlador que gestiona las joyas guardadas.
            require __DIR__ . '/WishlistController.php';
            break;

        // ARTICLES (FILTRADO/BÚSQUEDA AJAX)
        // La tienda envía una página numerada desde 1. El modelo recibe el número de filas que debe omitir.
        case 'articles_filter':
            ajaxSuccess(\App\Services\Catalog::page($_GET));

        // USER PROFILE
        case 'user_profile':
            if (empty($_SESSION['user_id'])) {
                ajaxError('No autenticado', 401);
            }

            $user = getUserById((int)$_SESSION['user_id']);
            if (!$user) {
                ajaxError('Usuario no encontrado', 404);
            }

            unset($user['password']);
            ajaxSuccess($user);
            break;

        case 'product_toggle_available':
            if (empty($_SESSION['user_id']) || ($_SESSION['user_rol'] ?? '') !== 'admin') {
                ajaxError('Acceso denegado', 403);
            }
            if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) ($_POST['csrf_token'] ?? ''))) {
                ajaxError('La sessió ha caducat.', 403);
            }
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') ajaxError('Método no permitido', 405);

            $articleId = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
            // Los valores del formulario llegan como texto. Convertimos "1" y "0"
            // en true y false antes de pasar la visibilidad al modelo.
            $available = filter_var($_POST['available'] ?? '', FILTER_VALIDATE_BOOLEAN);

            if (!$articleId) ajaxError('ID de artículo inválido', 400);

            // El interruptor solo cambia la visibilidad pública. Las unidades
            // disponibles se modifican por separado en el formulario de edición.
            if (!setArticleAvailability($articleId, $available)) {
                ajaxError('Artículo no encontrado', 404);
            }

            ajaxSuccess([
                'article_id' => $articleId,
                'disponible' => $available
            ], 'Disponibilidad actualizada');
            break;

        default:
            ajaxError('Acción AJAX no válida: ' . $action, 400);
    }
} catch (Throwable $e) {
    error_log("AJAX Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    ajaxError('Error interno del servidor', 500);
}
