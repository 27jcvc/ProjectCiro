<?php
// Puente entre el controlador y la plantilla. Cada clave del contexto pasa a ser una variable de la vista.
// Por ejemplo, al enviar un array con la clave product, la plantilla puede leer $product.
namespace App\Helpers;

/** Aísla las plantillas del ámbito del controlador y de sus datos privados. */
final class View
{
    /**
     * La plantilla y las claves de datos siempre las elige el controlador.
     *
     * @param string $template Ruta de la plantilla que se va a cargar.
     * @param array $data Variables de la vista, por ejemplo ['nom' => 'Ana'].
     * @return void No devuelve ningún valor.
     */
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
        // dirname(__DIR__, 2) sube desde app/Helpers hasta la raíz. La plantilla usa las variables preparadas
        // aquí para generar el HTML.
        require dirname(__DIR__, 2) . '/view/' . $template . '.php';
    }

    /**
     * Devuelve el fragmento HTML que el layout insertará en su contenido.
     *
     * @param string $template Ruta de la plantilla que se va a cargar.
     * @param array $data Variables de la vista, por ejemplo ['nom' => 'Ana'].
     * @return string HTML generado sin imprimirlo directamente.
     */
    public static function capture(string $template, array $data): string
    {
        $level = ob_get_level();
        // A partir de aquí, el HTML generado por render se acumula en un búfer propio de esta vista.
        ob_start();
        try {
            self::render($template, $data);
            // Devuelve el HTML capturado como texto y cierra este búfer sin imprimirlo dos veces.
            return ob_get_clean();
        } finally {
            while (ob_get_level() > $level) ob_end_clean();
        }
    }
}
