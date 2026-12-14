<?php

require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$user = getUserById($userId);
[$ordersCount, $favoritesCount, $totalSpent] = clientDashboardTotals($userId);
require __DIR__ . "/../../../view/client/ClientDashboard.php";
