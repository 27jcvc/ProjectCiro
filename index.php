<?php
/**
 * index.php - Front Controller principal
 * 
 * Configuración segura de sesión, manejo de errores y enrutamiento MVC
 */

declare(strict_types=1);

// ============================================================
// 1. CONFIGURACIÓN SEGURA DE SESIÓN (ANTES DE CUALQUIER OUTPUT)
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    // Opciones de seguridad para la cookie de sesión
    $sessionOptions = [
        'cookie_lifetime' => 0,           // Sesión expira al cerrar navegador
        'cookie_secure' => true,          // Solo HTTPS (cambiar a false en localhost sin SSL)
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
// 2. CONFIGURACIÓN DE ERRORES
// ============================================================
// En desarrollo: mostrar errores
// En producción: ini_set('display_errors', '0'); ini_set('log_errors', '1');
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Configurar handler de excepciones no capturadas
set_exception_handler(function (Throwable $e) {
    error_log("Excepción no capturada: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());
    // En producción mostrar página genérica, no detalles
    if (ini_get('display_errors')) {
        echo "<h1>Error del servidor</h1><p>" . htmlspecialchars($e->getMessage()) . "</p>";
    } else {
        echo "<h1>Error interno del servidor</h1><p>Por favor, inténtelo más tarde.</p>";
    }
});

// ============================================================
// 3. AUTOLOADER PSR-4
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
// 2. CONFIGURACIÓN DE ERRORES
// ============================================================
ini_set('display_errors', '1');
error_reporting(E_ALL);

// Configurar handler de excepciones no capturadas
set_exception_handler(function (Throwable $e) {
    error_log("Excepción no capturada: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());
    if (ini_get('display_errors')) {
        echo "<h1>Error del servidor</h1><p>" . htmlspecialchars($e->getMessage()) . "</p>";
    } else {
        echo "<h1>Error interno del servidor</h1><p>Por favor, inténtelo más tarde.</p>";
    }
});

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