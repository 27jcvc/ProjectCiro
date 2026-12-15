<?php

/**
 * @return array{0:array,1:int} Pedidos filtrados y total para el paginador.
 */
function listAdminOrders(int $page, int $perPage, string $search, string $status): array
{
    $where = "WHERE 1=1";
    $params = [];

    if ($status !== '') {
        $where .= " AND estat = :status";
        $params[':status'] = $status;
    }

    if ($search !== '') {
        $where .= " AND (id = :search_id OR usuari_email LIKE :search_email)";
        $params[':search_id'] = is_numeric($search) ? (int)$search : 0;
        $params[':search_email'] = "%{$search}%";
    }

    $pdo = Database::getConnection();
    $total = 0;
    $orders = [];

    if ($pdo) {
        $tableExists = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();

        if ($tableExists) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos {$where}");
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->execute();
            $total = (int)$stmt->fetchColumn();

            $offset = ($page - 1) * $perPage;
            $stmt = $pdo->prepare("SELECT * FROM pedidos {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
            foreach ($params as $k => $v) $stmt->bindValue($k, $v);
            $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $orders = $stmt->fetchAll();
        }
    }
    return [$orders, $total];
}

function updateOrderStatus($id, $status): void
{
    $pdo = Database::getConnection();
    if ($pdo) {
        $stmt = $pdo->prepare("UPDATE pedidos SET estat = :status WHERE id = :id");
        $stmt->bindValue(':status', $status, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    }
}
