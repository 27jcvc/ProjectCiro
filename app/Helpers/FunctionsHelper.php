<?php
// Utilidades compartidas para escapar texto HTML y redirigir después de procesar formularios.
/**
 * Sanitiza salida HTML para prevenir XSS
 * Uso: echo e($variable);
 *
 * @param mixed $value Valor que se insertará en el HTML.
 * @return string Texto escapado.
 */
function e(mixed $value): string
{
    // Si un título contiene < o comillas, se muestran como texto y no alteran el HTML.
    // ENT_SUBSTITUTE sustituye los caracteres que no se pueden interpretar como UTF-8.
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Redirección segura con PRG (Post-Redirect-Get)
 *
 * @param string $url Destino de la redirección.
 * @param int $statusCode Código HTTP de redirección, por ejemplo 302.
 * @return never Finaliza la petición.
 */
function redirect(string $url, int $statusCode = 302): never
{
    // Location indica el destino al navegador. exit evita que PHP siga ejecutando
    // el controlador actual mientras el navegador prepara la siguiente petición.
    header('Location: ' . $url, true, $statusCode);
    exit;
}
