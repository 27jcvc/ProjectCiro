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
