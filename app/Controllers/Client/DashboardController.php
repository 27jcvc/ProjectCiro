<?php
// Punto de partida del panel personal. Reúne la información de la cuenta que muestra la vista de resumen.

// Carga las consultas para el historial y el detalle de las compras del cliente. require_once evita
// repetir la carga.
require_once __DIR__ . '/../../../model/ClientOrdersModel.php';
$userId = (int) $_SESSION['user_id'];
$user = getUserById($userId);
[$ordersCount, $favoritesCount, $totalSpent] = clientDashboardTotals($userId);
$userName = $user['nom'] ?? 'Usuari';
\App\Helpers\View::render('client/ClientDashboard', compact('userName', 'ordersCount', 'favoritesCount', 'totalSpent'));
