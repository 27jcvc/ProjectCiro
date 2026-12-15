<?php
// Punto común para iniciar la sesión de una cuenta. start prepara la identidad que consultarán los controladores en las siguientes peticiones.
namespace App\Services;

/** Crea la misma identidad tras login, registro o recuperación de la cookie. */
final class UserSession
{
    /**
     * Inicializa la sesión con la identidad del usuario.
     *
     * @param array $user Datos de la cuenta autenticada, como id, nom y rol.
     * @return void No devuelve ningún valor.
     */
    public static function start(array $user): void
    {
        session_regenerate_id(true);
        unset($_SESSION['loginTries'], $_SESSION['remember_me']);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_nom'] = $user['nom'] ?? '';
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_rol'] = $user['rol'] ?? 'user';
        $_SESSION['login_time'] = $_SESSION['last_activity'] = time();
    }
}
