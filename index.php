<?php
/**
 * index.php - Front Controller principal
 * 
 * Configuración segura de sesión, manejo de errores y enrutamiento MVC
 */

declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);
require_once __DIR__ . '/app/Controllers/ErrorController.php';

// Evitar que una excepción deje media plantilla delante de la página de error.
$initialBufferLevel = ob_get_level();
ob_start();
set_exception_handler(static function (Throwable $e) use ($initialBufferLevel): void {
    error_log((string) $e);
    while (ob_get_level() > $initialBufferLevel && ob_end_clean()) {}
    if (in_array($_GET['action'] ?? '', ['ajax', 'api'], true)) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Error intern del servidor']);
        return;
    }
    renderSiteError(500);
});

// ============================================================
// 1. CONFIGURACIÓN SEGURA DE SESIÓN (ANTES DE CUALQUIER OUTPUT)
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    // Opciones de seguridad para la cookie de sesión
    $sessionOptions = [
        'cookie_lifetime' => 0,           // Sesión expira al cerrar navegador
        // La cookie se marca como segura bajo HTTPS. En el entorno local también se admite HTTP.
        'cookie_secure' => (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),
        'cookie_httponly' => true,        // Inaccesible desde JavaScript (anti-XSS)
        'cookie_samesite' => 'Lax',       // Protección CSRF (Lax permite enlaces externos)
        'use_strict_mode' => true,        // Rechaza IDs de sesión no inicializados por el servidor
        'sid_length' => 48,               // ID de sesión más largo (más entropía)
        'sid_bits_per_character' => 6,    // Más bits por carácter
    ];
    
    session_start($sessionOptions);
}

// Regenerar ID de sesión periódicamente para prevenir fixation
if (!isset($_SESSION['__regenerated'])) {
    session_regenerate_id(true); // true = borra la sesión antigua
    $_SESSION['__regenerated'] = true;
}

// ============================================================
// 2. CARGA AUTOMÁTICA DE CLASES
// ============================================================
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/app/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// Cargar helpers globales
require_once __DIR__ . '/app/Helpers/FunctionsHelper.php';

// ============================================================
// 3. CARGAR CONFIGURACIÓN Y BASE DE DATOS
// ============================================================
require_once __DIR__ . '/config/Database.php';
Database::inicialize();

// ============================================================
// 4. MANEJO DE REMEMBER-ME (COOKIE PERSISTENTE)
// ============================================================
if (empty($_SESSION['user_id']) && isset($_COOKIE['remember_me'])) {
    require_once __DIR__ . '/model/UserModel.php';
    
    $cookieData = $_COOKIE['remember_me'];
    if (strpos($cookieData, ':') !== false) {
        [$selector, $validator] = explode(':', $cookieData, 2);
        
        $token = findRememberToken($selector);
        
        if ($token && hash_equals($token['validator_hash'], hash('sha256', $validator))) {
            $user = getUserById((int)$token['user_id']);
            
            if ($user) {
                session_regenerate_id(true);
                
                unset($_SESSION['loginTries']);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_rol'] = $user['rol'];
                $_SESSION['remember_me'] = true;
            }
        }
    }
}

// CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// ============================================================
// 5. DELEGAR PETICIÓN AL CONTROLADOR FRONTAL
// ============================================================
require_once __DIR__ . '/app/Controllers/MainController.php';
