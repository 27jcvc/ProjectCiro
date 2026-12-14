<?php

namespace App\Services;

final class LoginAttempts
{
    public const LIMIT = 3;

    public static function requiresCaptcha(): bool
    {
        return ($_SESSION['loginTries'] ?? 0) >= self::LIMIT;
    }

    /**
     * Un reto pendiente no es otro fallo de contraseña.
     * Solo se comprueban las credenciales cuando el reto exigido se ha superado.
     */
    public static function authenticate(string $email, string $password, string $token,
        callable $verifyCaptcha, callable $verifyCredentials): array
    {
        if (self::requiresCaptcha()) {
            if ($token === '') return ['captcha' => 'Marca la casella de verificació.'];
            $valid = $verifyCaptcha($token);
            if ($valid !== true) {
                return ['captcha' => $valid === false
                    ? 'La verificació no és vàlida o ha caducat. Torna-ho a provar.'
                    : 'No s’ha pogut contactar amb el servei de verificació. Torna-ho a provar més tard.'];
            }
        }

        $validEmail = filter_var($email, FILTER_VALIDATE_EMAIL);
        $user = $validEmail && $password !== '' ? $verifyCredentials($email, $password) : false;
        if (!$user) {
            $_SESSION['loginTries'] = ($_SESSION['loginTries'] ?? 0) + 1;
            return ['error' => $validEmail ? 'Credencials incorrectes.' : 'Email no vàlid.'];
        }

        unset($_SESSION['loginTries']);
        return ['user' => $user];
    }
}
