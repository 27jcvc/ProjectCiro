<?php
/**
 * FunctionsHelper.php - Funciones globales de ayuda
 * 
 * @package ProjectCiro\Helpers
 */

// Limpia espacios periféricos y requiere título y contenido para un artículo nuevo.
function validarDatosArticulo(string $titol, string $cos): array
{
    $titol = trim($titol);
    $cos = trim($cos);

    if ($titol === '' || $cos === '') {
        throw new InvalidArgumentException('Has d\'indicar un titol i un cos.');
    }

    if (strlen($titol) > 255) {
        throw new InvalidArgumentException('El títol és massa llarg (màxim 255 caràcters).');
    }

    return ['titol' => $titol, 'cos' => $cos];
}

// Verifica si ya existe un artículo con ese título (usa prepared statements en modelo)
function articleExistent(string $titol): bool
{
    return verifyTitol($titol);
}

// Valida el identificador y los campos editables recibidos para modificar un artículo.
function validarDatosModificacion(array $data): array
{
    $id = filter_var($data['id_modificar'] ?? '', FILTER_VALIDATE_INT);
    $titol = trim($data['titol_modificar'] ?? '');
    $cos = trim($data['cos_modificar'] ?? '');
    $preu = filter_var($data['preu_modificar'] ?? '', FILTER_VALIDATE_FLOAT);
    $imatge = trim($data['imatge_modificar'] ?? '');

    if ($id === false || $id < 1 || $titol === '' || $cos === '') {
        throw new InvalidArgumentException('Indica un ID, un titol i un cos');
    }

    if ($preu === false) {
        $preu = 0.0;
    }

    return [
        'id' => $id,
        'titol' => $titol,
        'cos' => $cos,
        'preu' => $preu,
        'imatge' => $imatge
    ];
}

// Valida el identificador positivo del artículo que se quiere eliminar.
function validarDatosEliminar(array $data): array
{
    $id = filter_var($data['id_esborrar'] ?? '', FILTER_VALIDATE_INT);

    if ($id === false || $id < 1) {
        throw new InvalidArgumentException('Has d\'indicar un ID vàlid.');
    }

    return [
        'id' => $id
    ];
}

/**
 * Sanitiza salida HTML para prevenir XSS
 * Uso: echo e($variable);
 */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Genera URL segura con parámetros
 * 
 * @param array $params Parámetros a añadir/modificar
 * @return string URL con query string
 */
function urlSegura(array $params = []): string
{
    $query = $_GET;
    $query = array_merge($query, $params);
    
    $query = array_filter($query, fn($v) => $v !== '' && $v !== null);
    
    return '?' . http_build_query($query);
}

/**
 * Redirección segura con PRG (Post-Redirect-Get)
 */
function redirect(string $url, int $statusCode = 302): never
{
    header('Location: ' . $url, true, $statusCode);
    exit;
}