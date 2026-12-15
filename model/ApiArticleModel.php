<?php
// Acceso a artículos para la API. El total permite calcular la paginación sin tener que descargar todas las filas en cada solicitud.
// Carga las consultas para la lectura y escritura de artículos por ID. require_once evita repetir la
// carga.
require_once __DIR__ . '/ArticleModel.php';

/**
 * Aplica búsqueda, orden y límites a la consulta de la API.
 *
 * @param int $limit Máximo de registros, por ejemplo 6.
 * @param int $offset Filas que se omiten, por ejemplo 6 para la segunda página de seis.
 * @param string $search Texto de búsqueda, vacío para omitir el filtro.
 * @param string $sort Campo de ordenación, por ejemplo id.
 * @param string $order Sentido del orden, por ejemplo DESC.
 * @return array Filas de la página solicitada.
 */
function getArticlesApi(int $limit, int $offset, string $search = '', string $sort = 'id', string $order = 'DESC'): array {
    $db = Database::getConnection();
    if (!$db) return [];

    $allowedSort = ['id', 'titol', 'preu'];
    $sort = in_array($sort, $allowedSort) ? $sort : 'id';
    // Normalizamos el orden a mayúsculas para comparar asc y ASC del mismo modo.
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

    $where = '';
    $params = [];

    if ($search !== '') {
        // Cada aparición del término necesita su propio marcador en las consultas preparadas de MySQL.
        $where = 'WHERE titol LIKE :search_title OR cos LIKE :search_body';
        $params[':search_title'] = "%$search%";
        $params[':search_body'] = "%$search%";
    }

    $sql = "SELECT id, titol, cos, preu, imatge FROM articles $where ORDER BY $sort $order LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($sql);

    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Cuenta los resultados antes de paginarlos.
 *
 * @param string $search Texto de búsqueda, vacío para omitir el filtro.
 * @return int Total de artículos coincidentes.
 */
function getTotalArticlesApi(string $search = ''): int {
    $db = Database::getConnection();
    if (!$db) return 0;

    $params = [];
    $where = '';

    if ($search !== '') {
        $where = 'WHERE titol LIKE :search_title OR cos LIKE :search_body';
        $params[':search_title'] = "%$search%";
        $params[':search_body'] = "%$search%";
    }

    $sql = "SELECT COUNT(*) FROM articles $where";
    $stmt = $db->prepare($sql);

    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, PDO::PARAM_STR);
    }

    $stmt->execute();
    return (int)$stmt->fetchColumn();
}

/**
 * PUT admite los cuatro campos públicos. El stock y la visibilidad se gestionan desde administración.
 *
 * @param array $data Ficha con id, titol, cos, preu e imatge.
 * @return bool true si se ejecutó la actualización.
 */
function modifyArticleApi(array $data): bool
{
    if (!verifyId((int) $data['id'])) return false;
    if (articlePhotoTaken($data['imatge'], (int) $data['id'])) return false;

    $stmt = Database::getConnection()->prepare('UPDATE articles SET titol=?, cos=?, preu=?, imatge=? WHERE id=?');
    return $stmt->execute([$data['titol'], $data['cos'], $data['preu'], $data['imatge'], $data['id']]);
}
