<?php
// Autenticación para consumidores de la API REST. La pantalla de acceso de la tienda sigue otro recorrido por Auth/LoginController.php.
// Respuestas JSON para /auth. La web utiliza los controladores de Auth y sesiones PHP.
// Carga las consultas para las cuentas, las credenciales y los accesos persistentes. require_once
// evita repetir la carga.
require_once __DIR__ . '/../../../model/UserModel.php';

// AUTH
if ($path === '/auth/login') {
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

    if (!\App\Services\PasswordRecovery::request($email)) {
        apiError('Servei de correu no disponible', 503);
    }

    apiSuccess(null, 'Si l\'email existeix, rebran les instruccions');

} elseif ($path === '/auth/reset-password') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') apiError('Mètode no permès', 405);

    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $token = $input['token'] ?? '';
    $password = $input['password'] ?? '';
    $confirm = $input['confirm_password'] ?? '';

    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token) || !is_string($password) || !$password) {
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

    if (resetUserPassword((int)$user['id'], $password, $token)) {
        apiSuccess(null, 'Contrasenya actualitzada correctament');
    }

    apiError('Enllaç invàlid o caducat', 400);
}

apiError('Endpoint no trobat', 404);
