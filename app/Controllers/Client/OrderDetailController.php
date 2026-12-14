<?php

require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$orderId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
[$order, $items] = clientOrderDetail($userId, $orderId);

if (!$order) renderSiteError(404);
