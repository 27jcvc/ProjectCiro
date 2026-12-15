<?php

namespace App\Services;

final class RememberMe
{
    private const LIFETIME = 30 * 24 * 60 * 60;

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

    /** El selector localiza el registro. Solo el hash del validador se guarda en la BD. */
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

    public static function forgetDevice(): void
    {
        $value = $_COOKIE['remember_me'] ?? null;
        if (is_string($value) && str_contains($value, ':')) {
            deleteRememberToken(explode(':', $value, 2)[0]);
        }
        self::clearCookie();
    }

    public static function clearCookie(): void
    {
        if (isset($_COOKIE['remember_me'])) {
            self::cookie('', time() - 3600);
        }
        unset($_COOKIE['remember_me'], $_SESSION['remember_me']);
    }
}
