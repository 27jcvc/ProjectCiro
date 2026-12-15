<?php
/**
 * ApiController.php - Controlador API REST
 *
 * @package ProjectCiro\Controllers\Api
 */

require_once __DIR__ . '/../../../lib/JwtHandler.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function apiSuccess(mixed $data = null, string $message = '', int $code = 200): never {
    http_response_code($code);
    echo json_encode([
        'success' => true,
        'message' => $message,
        'data' => $data,
        'timestamp' => time()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function apiError(string $message, int $code = 400, mixed $errors = null): never {
    http_response_code($code);
    echo json_encode([
        'success' => false,
        'message' => $message,
        'errors' => $errors,
        'timestamp' => time()
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function getJwtPayload(): ?array {
    // Apache puede cambiar el nombre de la cabecera de autorización al reescribir la ruta.
    $authHeader = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if ($authHeader === '' && function_exists('apache_request_headers')) {
        $headers = apache_request_headers() ?: [];
        foreach ($headers as $name => $value) {
            if (strcasecmp((string) $name, 'Authorization') === 0) {
                $authHeader = (string) $value;
                break;
            }
        }
    }

    if (!preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
        return null;
    }
    return JwtHandler::validate($matches[1]);
}

function requireAuth(): array {
    $payload = getJwtPayload();
    if (!$payload || !isset($payload['user_id'])) {
        apiError('No autorizado: token inválido o expirado', 401);
    }
    return $payload;
}

function requireAdmin(): array {
    $payload = requireAuth();
    if (($payload['rol'] ?? '') !== 'admin') {
        apiError('Acceso denegado: se requieren permisos de administrador', 403);
    }
    return $payload;
}

$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Calculamos el prefijo según la carpeta de instalación para que la API también funcione en subdirectorios.
$path = preg_replace('~^.*?/api(?=/|$)~', '', $path) ?? $path;
$path = rtrim($path, '/');

try {
    if ($path === '/articles' || str_starts_with($path, '/articles/')) {
        require __DIR__ . '/RestArticlesController.php';
    } elseif (str_starts_with($path, '/auth/')) {
        require __DIR__ . '/RestAuthController.php';
    } elseif ($path === '/health') {
        apiSuccess([
            'status' => 'ok',
            'version' => '1.0.0',
            'timestamp' => time()
        ]);

    } else {
        apiError('Endpoint no trobat', 404);
    }
} catch (Throwable $e) {
    error_log("API Error: " . $e->getMessage() . " in " . $e->getFile() . ":" . $e->getLine());
    apiError('Error intern del servidor', 500);
}
