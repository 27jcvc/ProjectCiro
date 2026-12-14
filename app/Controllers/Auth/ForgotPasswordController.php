<?php
/**
 * ForgotPasswordController.php - Controlador de recuperación de contraseña
 * 
 * Flujo:
 * 1. GET /forgot-password -> Muestra formulario para solicitar reset
 * 2. POST /forgot-password -> Genera token, (envía email), muestra confirmación
 * 3. GET /reset-password?token=xxx -> Muestra formulario nueva contraseña
 * 4. POST /reset-password -> Valida token, actualiza contraseña, login automático
 * 
 * @package ProjectCiro\Controller
 * @author Ciro Team
 * @version 1.0
 */

// Procesar TODO antes de cualquier output
// FIX: las rutas resolvían a app/Controllers/model/UserModel.php y app/Controllers/view/Utils.php (inexistentes), así que la recuperación de contraseña moría con un fatal error. Ahora suben tres niveles hasta la raíz del proyecto.
require_once __DIR__ . '/../../../model/UserModel.php';
require_once __DIR__ . '/../../../view/Utils.php';

// ============================================================
// PASO 1: SOLICITAR RECUPERACIÓN (GET/POST)
// ============================================================
$action = $_GET['step'] ?? 'request';
// FIX: $email solo se definía dentro del POST; al abrir el formulario por GET se accedía a una variable inexistente (warning "Undefined variable $email").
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
                // FIX: el token de restablecimiento se escribía en el log; cualquiera con acceso a los logs podía usarlo para tomar la cuenta. Se registra solo el email.
                error_log("Password reset requested for $email");
                
                if (ini_get('display_errors')) {
                    $_SESSION['dev_reset_token'] = $token;
                }
            }
            
            $forgotSuccess = true;
        }
    }
    
    // FIX: $forgotEmail nunca recibía el email enviado (siempre quedaba vacío y el formulario se reseteaba). Se conserva el valor del POST para repoblarlo.
    $forgotEmail = htmlspecialchars($email ?? '');
    $forgotSuccess = $forgotSuccess ?? false;
    $devToken = $_SESSION['dev_reset_token'] ?? null;
    unset($_SESSION['dev_reset_token']);
    
    // FIX: misma ruta incorrecta que los require anteriores (app/Controllers/view en vez de view/).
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
                    session_regenerate_id(true);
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
    
    // FIX: misma ruta incorrecta (app/Controllers/view en vez de view/).
    require_once __DIR__ . '/../../../view/login/ResetPasswordView.php';
    exit;
}

// Redirigir si acción desconocida
header('Location: index.php?action=login');
exit;