<?php
require_once __DIR__ . '/ArticleModel.php';

// El listado y el recuento comparten filtros. Si cambias qué joyas se muestran, hazlo aquí para que coincidan las páginas y los resultados.
function catalogConditions(string $search, float $priceMin, float $priceMax, string $category): array
{
    $conditions = ['disponible = 1'];
    $params = [];

    if ($search !== '') {
        // Cada aparición del término necesita su propio marcador en las consultas preparadas de MySQL.
        $conditions[] = '(titol LIKE :search_title OR cos LIKE :search_body)';
        $params[':search_title'] = "%$search%";
        $params[':search_body'] = "%$search%";
    }

    // Category filtering based on title/description keywords
    if ($category !== 'all') {
        $categoryKeywords = [
            'anells' => ['anell', 'anillo', 'sortija'],
            'collarets' => ['collaret', 'collar', 'gargantilla', 'colgante', 'penjoll'],
            'pendents' => ['pendent', 'pendiente', 'arracada', 'argolla'],
            'polseres' => ['polsera', 'pulsera', 'bracalet', 'brazalete', 'escrava'],
        ];

        if (isset($categoryKeywords[$category])) {
            $keywords = $categoryKeywords[$category];
            $keywordConditions = [];
            foreach ($keywords as $index => $keyword) {
                // Use unique parameter names for titol and cos to avoid PDO parameter reuse issues
                $paramNameTitol = ":cat_kw_titol_$index";
                $paramNameCos = ":cat_kw_cos_$index";
                $keywordConditions[] = "(titol LIKE $paramNameTitol OR cos LIKE $paramNameCos)";
                $params[$paramNameTitol] = "%$keyword%";
                $params[$paramNameCos] = "%$keyword%";
            }
            $conditions[] = "(categoria = :category OR (categoria = '' AND (" . implode(' OR ', $keywordConditions) . ')))';
            $params[':category'] = $category;
        }
    }

    if ($priceMin > 0) {
        $conditions[] = 'preu >= :price_min';
        $params[':price_min'] = $priceMin;
    }

    if ($priceMax < PHP_FLOAT_MAX) {
        $conditions[] = 'preu <= :price_max';
        $params[':price_max'] = $priceMax;
    }

    $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
    return [$where, $params];
}

// La primera joya visible conserva la foto incluso al cambiar de filtro o página.
function catalogPhotos(array $rows): array
{
    if (!$rows) return [];
    $owners = [];
    $photos = Database::getConnection()->query("SELECT id, imatge FROM articles WHERE disponible = 1 ORDER BY id");
    foreach ($photos as $photo) {
        $key = articlePhotoKey($photo['imatge'] ?? '');
        if ($key !== '') $owners[$key] ??= $photo['id'];
    }
    foreach ($rows as &$row) {
        $key = articlePhotoKey($row['imatge'] ?? '');
        if (($owners[$key] ?? null) != $row['id']) $row['imatge'] = '';
    }
    return $rows;
}

/**
 * El desplazamiento cuenta filas desde cero. El controlador y el servicio trabajan con páginas desde uno.
 */
function getArticlesFiltered(int $limit, int $offset, string $search = '', string $sort = 'id', string $order = 'DESC', float $priceMin = 0, float $priceMax = PHP_FLOAT_MAX, string $category = 'all'): array {
    $db = Database::getConnection();
    if (!$db) return [];

    // El nombre de una columna no se puede enlazar como un valor. Solo admitimos los campos de esta lista.
    $allowedSort = ['id', 'titol', 'preu'];
    $sort = in_array($sort, $allowedSort) ? $sort : 'id';
    $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

    [$where, $params] = catalogConditions($search, $priceMin, $priceMax, $category);
    $sql = "SELECT id, titol, cos, preu, imatge, stock FROM articles $where ORDER BY $sort $order, id ASC LIMIT :limit OFFSET :offset";
    $stmt = $db->prepare($sql);

    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();
    return catalogPhotos($stmt->fetchAll());
}

function getTotalArticlesFiltered(string $search = '', float $priceMin = 0, float $priceMax = PHP_FLOAT_MAX, string $category = 'all'): int {
    $db = Database::getConnection();
    if (!$db) return 0;

    [$where, $params] = catalogConditions($search, $priceMin, $priceMax, $category);
    $sql = "SELECT COUNT(*) FROM articles $where";
    $stmt = $db->prepare($sql);

    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val, is_int($val) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }

    $stmt->execute();
    return (int)$stmt->fetchColumn();
}

/**
 * La tienda, el carrito y la ficha pública solo reciben artículos disponibles.
 */
function getArticleByIdApi(int $id): array|false {
    $db = Database::getConnection();
    if (!$db) return false;

    $stmt = $db->prepare('SELECT id, titol, cos, preu, imatge, stock, categoria, diametres, galeria FROM articles WHERE id = :id AND disponible = 1');
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    $row = $stmt->fetch();
    return $row ? catalogPhotos([$row])[0] : false;
}

function setArticleAvailability(int $articleId, bool $available): bool
{
    $db = Database::getConnection();
    if (!$db) throw new RuntimeException('Error de base de datos');
    $stmt = $db->prepare('UPDATE articles SET disponible = :disponible WHERE id = :id');
    $stmt->bindValue(':id', $articleId, PDO::PARAM_INT);
    $stmt->bindValue(':disponible', $available ? 1 : 0, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->rowCount() > 0;
}
