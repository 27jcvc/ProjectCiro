<?php

function getArticlesApi(int $limit, int $offset, string $search = '', string $sort = 'id', string $order = 'DESC'): array {
    $db = Database::getConnection();
    if (!$db) return [];

    $allowedSort = ['id', 'titol', 'preu'];
    $sort = in_array($sort, $allowedSort) ? $sort : 'id';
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
