<?php
// Las opciones permitidas se comparten con el catálogo y el editor de joyas.
require_once __DIR__ . '/../../../model/AccountModel.php';
require_once __DIR__ . '/../../../config/shop_orders.php';
$sizes = require __DIR__ . '/../../../config/ring_sizes.php';
$userId = (int) $_SESSION['user_id'];
$user = clientProfile($userId);
if (!$user) renderSiteError(403);
if (!$user['joies_pagina']) {
    $user['joies_pagina'] = in_array($_COOKIE['paginacio'] ?? '', ['6','12','24'], true) ? (int) $_COOKIE['paginacio'] : 6;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order = $_POST['ordre'] ?? '';
    $quantity = $_POST['quantitat'] ?? '';
    $diameter = $_POST['diametre_anell'] ?? '';
    if (!is_string($order) || !isset(SHOP_ORDERS[$order])
        || !in_array($quantity, ['6','12','24'], true)
        || ($diameter !== '' && !in_array($diameter, $sizes, true))) {
        $error = 'Selecciona una de les opcions disponibles a cada camp.';
    } else {
        saveShoppingPreferences($userId, $order, (int) $quantity, $diameter);
        $_SESSION['client_flash'] = ['type'=>'success', 'message'=>'Preferències desades. Les veuràs quan obris la botiga.'];
        header('Location: index.php?action=client&client_page=preferences', true, 303);
        exit;
    }
}

return compact('user', 'sizes') + ['error' => $error ?? null];
