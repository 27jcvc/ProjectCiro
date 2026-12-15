<?php
// Inicia la recuperación de acceso. Es un flujo distinto del cambio de contraseña de un usuario que ya tiene sesión.
// El primer paso pide un correo. El segundo comprueba el enlace antes de mostrar o procesar el formulario.
use App\Services\PasswordRecovery;
use App\Services\RememberMe;

// Carga las consultas para las cuentas, las credenciales y los accesos persistentes. require_once
// evita repetir la carga.
require_once __DIR__ . '/../../../model/UserModel.php';
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');

$step = $_GET['step'] ?? 'request';
$post = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($post && (empty($_SESSION['csrf_token']) || !is_string($_POST['csrf_token'] ?? null)
    || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']))) {
    renderSiteError(403);
}

if ($step === 'request') {
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    $forgotEmail = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $forgotErrors = [];
    $forgotSuccess = false;
    if ($post) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $forgotErrors[] = 'Correu electrònic no vàlid.';
        } elseif (!PasswordRecovery::request($email)) {
            $forgotErrors[] = 'El servei de correu no està disponible. Torna-ho a provar més tard.';
        } else {
            $forgotSuccess = true;
        }
    }
    \App\Helpers\View::render('login/ForgotPasswordView', compact(
        'forgotEmail', 'forgotErrors', 'forgotSuccess'
    ));
    exit;
}

if ($step !== 'reset') renderSiteError(404);
$token = $post ? ($_POST['token'] ?? '') : ($_GET['token'] ?? '');
$resetUser = is_string($token) && preg_match('/^[a-f0-9]{64}$/D', $token)
    ? verifyPasswordResetToken($token) : false;
$resetToken = $resetUser ? $token : '';
$resetErrors = [];
$resetSuccess = false;
if (!$resetUser) {
    $resetErrors[] = 'Aquest enllaç no és vàlid, ha caducat o ja s’ha utilitzat.';
} elseif ($post) {
    $password = $_POST['password'] ?? '';
    if (!is_string($password) || strlen($password) < 8) {
        $resetErrors[] = 'La contrasenya ha de tenir almenys 8 caràcters.';
    } elseif ($password !== ($_POST['confirm_password'] ?? null)) {
        $resetErrors[] = 'Les contrasenyes no coincideixen.';
    } elseif (resetUserPassword((int) $resetUser['id'], $password, $token)) {
        RememberMe::clearCookie();
        session_regenerate_id(true);
        $_SESSION = ['csrf_token' => bin2hex(random_bytes(32))];
        $resetSuccess = true;
    } else {
        $resetUser = false;
        $resetErrors[] = 'L’enllaç ja no és vàlid. Demana’n un de nou.';
    }
}
\App\Helpers\View::render('login/ResetPasswordView', compact(
    'resetToken', 'resetUser', 'resetErrors', 'resetSuccess'
));
exit;
