<?php
require_once __DIR__ . '/ArticleModel.php';

/**
 * @return array{0:array,1:int} Filas de esta página y total de joyas que cumplen la búsqueda.
 */
function listAdminProducts(int $page, int $perPage, string $search): array
{
    $where = '';
    $params = [];
    if ($search !== '') {
        // Cada aparición del término necesita su propio marcador en las consultas preparadas de MySQL.
        $where = "WHERE titol LIKE :search_title OR cos LIKE :search_body";
        $params[':search_title'] = "%{$search}%";
        $params[':search_body'] = "%{$search}%";
    }

    $pdo = Database::getConnection();
    $total = 0;
    $products = [];

    if ($pdo) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles {$where}");
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        $total = (int)$stmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $pdo->prepare("SELECT * FROM articles {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $products = $stmt->fetchAll();
    }
    return [$products, $total];
}

function adminProductById(int $id): array|false
{
    $pdo = Database::getConnection();
    if (!$pdo) return false;
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch();
    return $product;
}

// La portada sigue en imatge para que carrito, pedidos y catálogo compartan la misma foto.
/**
 * El ID cero indica alta. Las fotos llegan en el orden elegido en el formulario y la primera actúa como portada.
 */
function saveAdminJewel(int $id, array $product, array $photos): void
{
    $fields = 'titol=?, cos=?, preu=?, stock=?, categoria=?, diametres=?, material=?, pedra=?, imatge=?, galeria=?';
    $values = [$product['titol'], $product['cos'], $product['preu'], $product['stock'],
        $product['categoria'], $product['diametres'], $product['material'], $product['pedra'], $photos[0] ?? '',
        json_encode(array_slice($photos, 1), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES)];
    $sql = $id ? "UPDATE articles SET $fields WHERE id=?" : "INSERT INTO articles SET creada_el=NOW(), $fields";
    if ($id) $values[] = $id;
    Database::getConnection()->prepare($sql)->execute($values);
}
