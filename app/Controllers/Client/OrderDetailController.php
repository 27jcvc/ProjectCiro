<?php
// Un pedido ajeno y uno inexistente conducen a la misma pantalla de error.

require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
[$order, $items] = clientOrderDetail($userId, $orderId);

if (!$order) renderSiteError(404);

return compact('order', 'items');
