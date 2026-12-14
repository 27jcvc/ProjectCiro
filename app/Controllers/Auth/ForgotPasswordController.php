<?php
/**
 * ForgotPasswordController.php - Controlador de recuperación de contraseña
 * 
 * La ruta forgot-password distingue dos pasos mediante el parámetro step.
 * request muestra el formulario y genera un enlace de prueba. El envío de correo está simulado.
 * reset comprueba el enlace antes de aceptar la nueva contraseña.
 *
 * @package ProjectCiro\Controller
 * @author Ciro Team
 * @version 1.0
 */

// Procesar TODO antes de cualquier output
require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../view/Utils.php';

// ============================================================
// PASO 1: SOLICITAR RECUPERACIÓN (GET/POST)
// ============================================================
$action = $_GET['step'] ?? 'request';
// En la primera visita aún no se ha enviado el correo.
$email = '';
$forgotErrors = [];
$forgotEmail = '';
$forgotSuccess = false;
$devToken = null;
$resetErrors = [];
$resetSuccess = false;
$resetToken = '';
$resetUser = null;

if ($action === 'request') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $forgotErrors[] = 'Email no vàlid.';
        } else {
            $token = createPasswordResetToken($email);
            
            if ($token) {
                // El registro de diagnóstico omite el enlace de recuperación.
                error_log("Password reset requested for $email");
                
                if (ini_get('display_errors')) {
                    $_SESSION['dev_reset_token'] = $token;
                }
            }
            
            $forgotSuccess = true;
        }
    }
    
    // Conservamos el correo para que el usuario pueda corregirlo sin volver a escribirlo.
    $forgotEmail = htmlspecialchars($email ?? '');
    $forgotSuccess = $forgotSuccess ?? false;
    $devToken = $_SESSION['dev_reset_token'] ?? null;
    unset($_SESSION['dev_reset_token']);
    
    require_once __DIR__ . '/../../../view/login/ForgotPasswordView.php';
    exit;
}

// ----------------------------------------
// PASO 2: RESTABLECER CONTRASEÑA (GET/POST)
// ----------------------------------------
if ($action === 'reset') {
    $token = $_GET['token'] ?? ($_POST['token'] ?? '');
    $resetErrors = [];
    $resetSuccess = false;
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $user = verifyPasswordResetToken($token);
        if (!$user) {
            $resetErrors[] = 'Enllaç de restabliment invàlid o expirat.';
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($resetErrors)) {
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        
        if (strlen($password) < 8) {
            $resetErrors[] = 'La contrasenya ha de tenir almenys 8 caràcters.';
        }
        if ($password !== $confirm) {
            $resetErrors[] = 'Les contrasenyes no coincideixen.';
        }
        
        if (empty($resetErrors)) {
            $user = verifyPasswordResetToken($token);
            if ($user) {
                if (resetUserPassword((int)$user['id'], $password)) {
                    \App\Services\RememberMe::clearCookie();
                    session_regenerate_id(true);
                    unset($_SESSION['loginTries']);
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_nom'] = $user['nom'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_rol'] = $user['rol'] ?? 'user';
                    $_SESSION['login_time'] = time();
                    
                    $resetSuccess = true;
                } else {
                    $resetErrors[] = 'Error al actualitzar la contrasenya.';
                }
            } else {
                $resetErrors[] = 'Token invàlid o expirat.';
            }
        }
    }
    
    $resetErrors = $resetErrors ?? [];
    $resetSuccess = $resetSuccess ?? false;
    $resetToken = htmlspecialchars($token);
    $resetUser = $user ?? null;
    
    require_once __DIR__ . '/../../../view/login/ResetPasswordView.php';
    exit;
}

// Redirigir si acción desconocida
header('Location: index.php?action=login');
exit;
