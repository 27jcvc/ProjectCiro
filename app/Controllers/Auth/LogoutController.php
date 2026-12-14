<?php
/**
 * LogoutController.php - Cierre de sesión seguro
 * 
 * Implementa:
 * - session_destroy() para borrar datos del servidor
 * - Eliminación de cookie de sesión del cliente
 * - Eliminación de cookie remember-me (si existe)
 * - Limpieza de token remember-me en BD
 */

// FIX: la ruta incluía app/Controllers/model/UserModel.php (inexistente): "require_once" lanzaba un fatal error y el logout nunca funcionaba. La ruta correcta sube tres niveles hasta la raíz.
require_once __DIR__ . '/../../../model/UserModel.php';

// 1. Si hay cookie remember-me, eliminar token de la BD
if (isset($_COOKIE['remember_me'])) {
    $cookieData = $_COOKIE['remember_me'];
    if (strpos($cookieData, ':') !== false) {
        [$selector] = explode(':', $cookieData, 2);
        deleteRememberToken($selector); // Borra de la BD
    }
    
    // 2. Eliminar cookie remember-me del navegador
    // Debe coincidir con los parámetros usados al crearla (path, domain, secure, httponly)
    setcookie('remember_me', '', [
        'expires' => time() - 3600,     // Expirado en el pasado
        'path' => '/',                  // Misma ruta
        'domain' => '',                 // Dominio actual
        // FIX: con secure=true el navegador ignora la cookie en localhost (HTTP) y la cookie remember_me no se borraba; ahora solo se marca Secure si la petición es HTTPS.
        'secure' => (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),
        'httponly' => true,             // Sin acceso JS
        'samesite' => 'Lax',            // CSRF protection
    ]);
}

// 3. Obtener y borrar cookie de sesión actual
$sessionName = session_name(); // Normalmente 'PHPSESSID'
$sessionCookieParams = session_get_cookie_params();

// 4. Destruir datos de sesión en el servidor
// session_unset() limpia $_SESSION, session_destroy() borra el archivo de sesión
$_SESSION = [];           // Limpiar array superglobal
session_unset();          // Liberar variables de sesión
session_destroy();        // Destruir sesión en almacenamiento

// 5. Eliminar cookie de sesión del navegador
setcookie($sessionName, '', [
    'expires' => time() - 3600,
    'path' => $sessionCookieParams['path'] ?? '/',
    'domain' => $sessionCookieParams['domain'] ?? '',
    'secure' => $sessionCookieParams['secure'] ?? true,
    'httponly' => $sessionCookieParams['httponly'] ?? true,
    'samesite' => $sessionCookieParams['samesite'] ?? 'Lax',
]);

// 6. Redirigir a home
header('Location: index.php?action=home');
exit;