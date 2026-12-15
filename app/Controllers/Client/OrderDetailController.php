<?php
// Prepara un pedido concreto para el cliente. El identificador del pedido selecciona la compra y el de sesión identifica al cliente.
// Un pedido ajeno y uno inexistente conducen a la misma pantalla de error.

// Carga las consultas para el historial y el detalle de las compras del cliente. require_once evita
// repetir la carga.
require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
[$order, $items] = clientOrderDetail($userId, $orderId);

if (!$order) renderSiteError(404);

return compact('order', 'items');
