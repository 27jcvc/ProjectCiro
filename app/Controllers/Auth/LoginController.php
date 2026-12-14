<?php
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

// ============================================================
// FUNCIÓN AUXILIAR: Generar token seguro para remember-me
// ============================================================
function generateSecureToken(int $length = 32): string {
    return bin2hex(random_bytes($length));
}

// ============================================================
// FUNCIÓN AUXILIAR: Crear cookie remember-me
// ============================================================
function setRememberMeCookie(int $userId): void {
    // Generar selector (público) y validator (privado)
    $selector = generateSecureToken(16);   // 16 bytes = 32 chars hex
    $validator = generateSecureToken(32);  // 32 bytes = 64 chars hex
    
    // Hashear validator para almacenar en BD (nunca guardar en texto plano)
    $validatorHash = hash('sha256', $validator);
    
    // Expiración: 30 días
    $expires = time() + (30 * 24 * 60 * 60);
    
    // Guardar en BD
    saveRememberToken($userId, $selector, $validatorHash, $expires);
    
    // Cookie: selector:validator (validator en texto plano solo en cookie del cliente)
    $cookieValue = $selector . ':' . $validator;
    
    // Configurar cookie segura
    setcookie('remember_me', $cookieValue, [
        'expires' => $expires,
        'path' => '/',
        'domain' => '',           // Dominio actual
        // FIX: en localhost (HTTP) una cookie Secure es descartada por el navegador, así que "recordarme" nunca funcionaba. Solo se marca Secure cuando la petición es HTTPS.
        'secure' => (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),
        'httponly' => true,       // Sin acceso JavaScript (anti-XSS)
        'samesite' => 'Lax',      // Protección CSRF
    ]);
}

// ============================================================
// VARIABLES PARA LA VISTA
// ============================================================
$loginErrors = [];
$loginEmail = '';
$showView = true;

// Si s'arriba des del modal de preferits, tornar a la botiga després de l'inici de sessió.
if (empty($_SESSION['user_id']) && ($_GET['redirect'] ?? '') === 'shop') {
    $_SESSION['redirect_after_login'] = 'index.php?action=shop';
}

// ============================================================
// PROCESAR FORMULARIO LOGIN (POST)
// ============================================================
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // FIX: la vista ya enviaba un csrf_token, pero nunca se comprobaba (la "protección CSRF" era decorativa). Sin esta validación se podía forzar un login ajeno (login CSRF).
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
        $loginErrors[] = 'La sessió ha caducat. Torna-ho a provar.';
    } else {
    // Obtener y sanear entrada (trim + validación básica)
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? ''; // NO htmlspecialchars en password - se hashea
    $rememberMe = isset($_POST["remember_me"]); // Checkbox "recordarme"
    
    $errors = [];
    
    // Validaciones básicas
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email no vàlid.";
    }
    
    // if ($password === '' || strlen($password) < 4) {
    //     $errors[] = "Contrasenya incorrecta.";
    // }
    
    // Si hay errores, preparar variables para la vista
    if (!empty($errors)) {
        $loginErrors = $errors;
        $loginEmail = htmlspecialchars($email);
    } else {
        // VERIFICAR CREDENCIALES (usa prepared statements con bindParam)
        $user = verifyUserCredentials($email, $password);
        
        if ($user === false) {
            // Credenciales inválidas - NO revelar si es email o password
            $loginErrors = ["Credencials incorrectes."];
            $loginEmail = htmlspecialchars($email);
        } else {
            // LOGIN EXITOSO
            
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
                setRememberMeCookie($user['id']);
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
}

// Incluir vista AL FINAL (después de todo el procesamiento)
require_once __DIR__ . '/../../../view/login/LoginView.php';