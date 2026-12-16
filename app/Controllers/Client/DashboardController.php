<?php
// Punto de partida del panel personal. Reúne la información de la cuenta que muestra la vista de resumen.

// Pedidos y artículos de la cuenta actual.
require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$user = getUserById($userId);
// La desestructuración da nombre a cada total. El orden debe coincidir con el que devuelve el
// modelo.
[$ordersCount, $favoritesCount, $totalSpent] = clientDashboardTotals($userId);
$userName = $user['nom'] ?? 'Usuari';
\App\Helpers\View::render('client/ClientDashboard', compact('userName', 'ordersCount', 'favoritesCount', 'totalSpent'));
