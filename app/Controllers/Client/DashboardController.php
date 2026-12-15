<?php

require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$user = getUserById($userId);
[$ordersCount, $favoritesCount, $totalSpent] = clientDashboardTotals($userId);
$userName = $user['nom'] ?? 'Usuari';
\App\Helpers\View::render('client/ClientDashboard', compact('userName', 'ordersCount', 'favoritesCount', 'totalSpent'));
