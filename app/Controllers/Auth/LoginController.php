<?php
use App\Services\LoginAttempts;
use App\Services\Recaptcha;
use App\Services\RememberMe;
/**
 * LoginController.php - Controlador de inicio de sesión
 * 
 * Implementa:
 * - Validación de credenciales con prepared statements (bindParam/bindValue)
 * - session_regenerate_id() para prevenir session fixation
 * - Remember-me (cookie persistente segura con selector:validator)
 * - Protección CSRF básica
 * - Redirección post-login (PRG pattern)
 */

// Procesar TODO antes de cualquier output
require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../view/Utils.php';

$rememberMe = true;
$loginErrors = [];
$loginEmail = '';
$captchaError = '';
$captcha = Recaptcha::configured();

if (empty($_SESSION['user_id']) && ($_GET['redirect'] ?? '') === 'shop') {
    $_SESSION['redirect_after_login'] = 'index.php?action=shop';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $field = static fn(string $name): string => is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
    $loginEmail = trim($field('email'));
    $rememberMe = isset($_POST['remember_me']);

    // Un formulario caducado no cuenta como un intento de acceso.
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $field('csrf_token'))) {
        $loginErrors[] = 'La sessió ha caducat. Torna-ho a provar.';
    } else {
        $result = LoginAttempts::authenticate(
            $loginEmail,
            $field('password'),
            trim($field('g-recaptcha-response')),
            [$captcha, 'verify'],
            'verifyUserCredentials'
        );
        if (isset($result['captcha'])) {
            $captchaError = $result['captcha'];
        } elseif (isset($result['error'])) {
            $loginErrors[] = $result['error'];
        } else {
            $user = $result['user'];
            // 1. Regenerar ID de sesión (PREVENCIÓN DE SESSION FIXATION)
            session_regenerate_id(true);

            // 2. Establecer datos de sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'] ?? '';
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_rol'] = $user['rol'] ?? 'user';
            $_SESSION['login_time'] = time();
            $_SESSION['last_activity'] = time();

            // 3. Si marcó "recordarme", crear cookie persistente
            if ($rememberMe) {
                RememberMe::issue((int) $user['id']);
            } else {
                RememberMe::forgetDevice();
            }

            // 4. Redirección post-login (PRG pattern)
            $defaultRedirect = (($user['rol'] ?? '') === 'admin')
                ? 'index.php?action=admin'
                : 'index.php?action=shop';
            $redirectUrl = $_SESSION['redirect_after_login'] ?? $defaultRedirect;
            unset($_SESSION['redirect_after_login']);

            if (($user['rol'] ?? '') === 'admin') {
                $redirectUrl = 'index.php?action=admin';
            }

            header('Location: ' . $redirectUrl);
            exit;
        }
    }
}

// Se recalcula tras procesar el POST para mostrar el reto al tercer fallo.
$loginTries = (int) ($_SESSION['loginTries'] ?? 0);
$requiresCaptcha = LoginAttempts::requiresCaptcha();
$captchaSiteKey = $requiresCaptcha ? $captcha->publicKey() : '';
$captchaTest = $captcha->isTest();
unset($captcha, $result);
require __DIR__ . '/../../../view/login/LoginView.php';
