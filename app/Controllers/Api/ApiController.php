<?php
require_once __DIR__ . '/../../../model/ApiArticleModel.php';
require_once __DIR__ . '/../../../model/CatalogModel.php';
/**
 * ApiController.php - Controlador API REST
 *
 * @package ProjectCiro\Controllers\Api
 */

require_once __DIR__ . '/../../../model/ArticleClass.php';
require_once __DIR__ . '/../../../model/UserModel.php';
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
    // ARTICLES
    if (preg_match('~^/articles/?$~', $path)) {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $page = max(1, (int)($_GET['page'] ?? 1));
                $limit = min(50, max(1, (int)($_GET['limit'] ?? 12)));
                $offset = ($page - 1) * $limit;
                $search = $_GET['search'] ?? '';
                $sort = $_GET['sort'] ?? 'id';
                $order = strtoupper($_GET['order'] ?? 'DESC');

                $articles = getArticlesApi($limit, $offset, $search, $sort, $order);
                $total = getTotalArticlesApi($search);

                apiSuccess([
                    'articles' => $articles,
                    'pagination' => [
                        'page' => $page,
                        'limit' => $limit,
                        'total' => $total,
                        'pages' => (int)ceil($total / $limit)
                    ]
                ]);
                break;

            case 'POST':
                requireAdmin();
                $input = json_decode(file_get_contents('php://input'), true) ?? [];
                $data = validateArticleInput($input);
                $id = addArticle($data['titol'], $data['cos'], $data['preu'], $data['imatge']);
                if ($id) {
                    apiSuccess(['id' => $id], 'Article creat', 201);
                }
                apiError('Error creant article', 500);
                break;

            default:
                apiError('Mètode no permès', 405);
        }
    }

    elseif (preg_match('~^/articles/(\d+)/?$~', $path, $matches)) {
        $id = (int)$matches[1];

        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $article = getArticleByIdApi($id);
                if ($article) {
                    apiSuccess($article);
                }
                apiError('Article no trobat', 404);
                break;

            case 'PUT':
                requireAdmin();
                $input = json_decode(file_get_contents('php://input'), true) ?? [];
                $data = validateArticleInput($input);
                $data['id'] = $id;
                if (modifyArticleApi($data)) {
                    apiSuccess(null, 'Article actualitzat');
                }
                apiError('Error actualitzant o article no trobat', 404);
                break;

            case 'DELETE':
                requireAdmin();
                // Si el artículo no existe, la API debe responder con un 404.
                if (!verifyId($id)) {
                    apiError('Article no trobat', 404);
                }
                if (deleteArticleById($id)) {
                    apiSuccess(null, 'Article eliminat');
                }
                apiError('No s\'ha pogut eliminar l\'article', 500);
                break;

            default:
                apiError('Mètode no permès', 405);
        }
    }

    // AUTH
    elseif ($path === '/auth/login') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';
        $remember = (bool)($input['remember_me'] ?? false);

        if (!$email || !$password) {
            apiError('Email i contrasenya requerits', 400);
        }

        $user = verifyUserCredentials($email, $password);
        if (!$user) {
            apiError('Credencials incorrectes', 401);
        }

        $token = JwtHandler::generate([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'rol' => $user['rol'],
            'nom' => $user['nom'] ?? ''
        ], $remember ? (30 * 24 * 60 * 60) : (24 * 60 * 60));

        $response = ['token' => $token, 'user' => $user];
        if ($remember) {
            $selector = bin2hex(random_bytes(16));
            $validator = bin2hex(random_bytes(32));
            $validatorHash = hash('sha256', $validator);
            $expires = time() + (30 * 24 * 60 * 60);
            saveRememberToken($user['id'], $selector, $validatorHash, $expires);
            $response['remember_token'] = $selector . ':' . $validator;
        }

        apiSuccess($response, 'Login exitós');

    } elseif ($path === '/auth/register') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $nom = trim($input['nom'] ?? '');
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';
        $confirm = $input['confirm_password'] ?? '';

        $errors = [];
        if (strlen($nom) < 2) $errors[] = 'El nom ha de tenir almenys 2 caràcters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invàlid.';
        if (strlen($password) < 8) $errors[] = 'La contrasenya ha de tenir almenys 8 caràcters.';
        if ($password !== $confirm) $errors[] = 'Les contrasenyes no coincideixen.';
        if (emailExists($email)) $errors[] = 'Aquest email ja està registrat.';

        if (!empty($errors)) {
            apiError('Errors de validació', 422, $errors);
        }

        $userId = registerUser($nom, $email, $password);
        if (!$userId) {
            apiError('Error en registrar usuari', 500);
        }

        $user = getUserById($userId);
        $token = JwtHandler::generate([
            'user_id' => $user['id'],
            'email' => $user['email'],
            'rol' => $user['rol'],
            'nom' => $user['nom']
        ]);

        apiSuccess(['token' => $token, 'user' => $user], 'Registre exitós', 201);

    } elseif ($path === '/auth/me') {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') apiError('Mètode no permès', 405);

        $payload = requireAuth();
        $user = getUserById((int)$payload['user_id']);
        if (!$user) apiError('Usuari no trobat', 404);

        apiSuccess($user);

    } elseif ($path === '/auth/logout') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

        apiSuccess(null, 'Logout exitós');

    } elseif ($path === '/auth/refresh') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

        $payload = getJwtPayload();
        if (!$payload) apiError('Token invàlid', 401);

        $newToken = JwtHandler::generate([
            'user_id' => $payload['user_id'],
            'email' => $payload['email'],
            'rol' => $payload['rol'],
            'nom' => $payload['nom'] ?? ''
        ]);

        apiSuccess(['token' => $newToken], 'Token renovat');

    } elseif ($path === '/auth/forgot-password') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $email = trim($input['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            apiError('Email invàlid', 400);
        }

        $token = createPasswordResetToken($email);
        if ($token) {
            error_log("Password reset token for $email: $token");
        }

        apiSuccess(null, 'Si l\'email existeix, rebran les instruccions');

    } elseif ($path === '/auth/reset-password') {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        $token = $input['token'] ?? '';
        $password = $input['password'] ?? '';
        $confirm = $input['confirm_password'] ?? '';

        if (!$token || !$password) {
            apiError('Token i nova contrasenya requerits', 400);
        }

        if (strlen($password) < 8) {
            apiError('La contrasenya ha de tenir almenys 8 caràcters', 400);
        }

        if ($password !== $confirm) {
            apiError('Les contrasenyes no coincideixen', 400);
        }

        $user = verifyPasswordResetToken($token);
        if (!$user) {
            apiError('Token invàlid o expirat', 400);
        }

        if (resetUserPassword((int)$user['id'], $password)) {
            apiSuccess(null, 'Contrasenya actualitzada correctament');
        }

        apiError('Error actualitzant contrasenya', 500);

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

function validateArticleInput(array $data): array {
    $titol = trim($data['titol'] ?? '');
    $cos = trim($data['cos'] ?? '');
    $preu = filter_var($data['preu'] ?? 0, FILTER_VALIDATE_FLOAT);
    $imatge = trim($data['imatge'] ?? '');

    if ($titol === '' || $cos === '') {
        throw new Exception('Títol i descripció són obligatoris');
    }

    if ($preu === false || $preu < 0) {
        $preu = 0;
    }

    return [
        'titol' => $titol,
        'cos' => $cos,
        'preu' => $preu,
        'imatge' => $imatge
    ];
}

function modifyArticleApi(array $data): bool {
    return modifyArticle(
        $data['id'],
        $data['titol'],
        $data['cos'],
        $data['preu'],
        $data['imatge']
    );
}
