<?php
// Acceso persistente entre visitas. issue emite el identificador que permite recordar el dispositivo y restore intenta recuperar el acceso.
// forgetDevice gestiona el olvido del dispositivo y clearCookie retira la cookie del navegador.

namespace App\Services;

final class RememberMe
{
    private const LIFETIME = 30 * 24 * 60 * 60;

    /**
     * Envía la cookie para recordar la sesión.
     *
     * @param string $value Contenido de la cookie.
     * @param int $expires Fecha de caducidad en segundos Unix.
     * @return bool true si PHP pudo enviar la cookie.
     */
    private static function cookie(string $value, int $expires): bool
    {
        return setcookie('remember_me', $value, [
            'expires' => $expires,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * El selector localiza el registro. Solo el hash del validador se guarda en la BD.
     *
     * @param mixed $cookie Contenido de la cookie de sesión persistente.
     * @return void No devuelve ningún valor.
     */
    public static function restore(mixed $cookie): void
    {
        if (!is_string($cookie) || !str_contains($cookie, ':')) return;
        [$selector, $validator] = explode(':', $cookie, 2);
        $token = findRememberToken($selector);
        if (!$token || !hash_equals($token['validator_hash'], hash('sha256', $validator))) return;
        $user = getUserById((int) $token['user_id']);
        if (!$user) return;
        UserSession::start($user);
        $_SESSION['remember_me'] = true;
    }

    /**
     * Genera una credencial persistente para el dispositivo.
     *
     * @param int $userId ID de la cuenta, por ejemplo 7.
     * @return void No devuelve ningún valor.
     */
    public static function issue(int $userId): void
    {
        // Al cambiar de cuenta, solo se sustituye el recordatorio de este navegador.
        self::forgetDevice();
        $selector = bin2hex(random_bytes(16));
        $validator = bin2hex(random_bytes(32));
        $expires = time() + self::LIFETIME;
        if (!saveRememberToken($userId, $selector, hash('sha256', $validator), $expires)) {
            return;
        }
        if (!self::cookie($selector . ':' . $validator, $expires)) {
            deleteRememberToken($selector);
        }
    }

    /**
     * Revoca el acceso recordado en este dispositivo.
     *
     * @return void No devuelve ningún valor.
     */
    public static function forgetDevice(): void
    {
        $value = $_COOKIE['remember_me'] ?? null;
        if (is_string($value) && str_contains($value, ':')) {
            deleteRememberToken(explode(':', $value, 2)[0]);
        }
        self::clearCookie();
    }

    /**
     * Indica al navegador que elimine la cookie.
     *
     * @return void No devuelve ningún valor.
     */
    public static function clearCookie(): void
    {
        if (isset($_COOKIE['remember_me'])) {
            self::cookie('', time() - 3600);
        }
        unset($_COOKIE['remember_me'], $_SESSION['remember_me']);
    }
}
