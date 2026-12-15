<?php
// Consultas relativas a las imágenes de los artículos. La selección de fotos que se conservan al editar se prepara en JewelPhotos.php.
// Carga la clase Database, que proporciona la conexión PDO a los modelos. require_once evita repetir
// la carga.
require_once __DIR__ . '/../config/Database.php';

// Los parámetros de recorte de Unsplash no identifican una foto distinta.
/**
 * Normaliza la referencia de una foto para comparar imágenes.
 *
 * @param string $url Dirección de la imagen.
 * @return string Clave de comparación.
 */
function articlePhotoKey(string $url): string
{
    $url = explode('#', trim($url), 2)[0];
    return strtolower((string) parse_url($url, PHP_URL_HOST)) === 'images.unsplash.com'
        ? (string) parse_url($url, PHP_URL_PATH) : $url;
}

/**
 * Comprueba portadas y fotos secundarias. Al editar permite mantener la foto de la joya actual.
 *
 * @param string $url Dirección de la imagen.
 * @param int $id ID que se excluye al comparar, 0 para comprobar todas las joyas.
 * @return bool true si la foto ya está asignada.
 */
function articlePhotoTaken(string $url, int $id = 0): bool
{
    $key = articlePhotoKey($url);
    if ($key === '') return false;
    $taken = false;
    foreach (Database::getConnection()->query('SELECT id, imatge, galeria FROM articles') as $row) {
        $photos = json_decode($row['galeria'] ?? '[]', true) ?: [];
        $photos[] = $row['imatge'] ?? '';
        if (!in_array($key, array_map('articlePhotoKey', $photos), true)) continue;
        // Permite editar otros campos de una joya con una foto duplicada antigua.
        if ((int) $row['id'] === $id) return false;
        $taken = true;
    }
    return $taken;
}
