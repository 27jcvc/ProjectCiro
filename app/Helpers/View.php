<?php
namespace App\Helpers;

/** Aísla las plantillas del ámbito del controlador y de sus datos privados. */
final class View
{
    /** La plantilla y las claves de datos siempre las elige el controlador. */
    public static function render(string $template, array $data = []): void
    {
        if (!preg_match('~^[a-zA-Z0-9_]+/[a-zA-Z0-9_]+$~D', $template)) {
            throw new \InvalidArgumentException('Plantilla no válida');
        }
        $viewer = [
            'id' => $_SESSION['user_id'] ?? null,
            'name' => $_SESSION['user_nom'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_rol'] ?? '',
        ];
        $csrfToken = $_SESSION['csrf_token'] ?? '';
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/\\') . '/';
        extract($data, EXTR_SKIP);
        require dirname(__DIR__, 2) . '/view/' . $template . '.php';
    }

    /** Devuelve el fragmento HTML que el layout insertará en su contenido. */
    public static function capture(string $template, array $data): string
    {
        $level = ob_get_level();
        ob_start();
        try {
            self::render($template, $data);
            return ob_get_clean();
        } finally {
            while (ob_get_level() > $level) ob_end_clean();
        }
    }
}
