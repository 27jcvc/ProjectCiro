<?php
// Gestiona los valores que personalizan el catálogo al iniciar sesión, como el orden, la cantidad por página y la medida del anillo.
// Las opciones permitidas se comparten con el catálogo y el editor de joyas.
// Carga las consultas para el perfil y los datos de la cuenta. require_once evita repetir la carga.
require_once __DIR__ . '/../../../model/AccountModel.php';
// Lee las opciones de ordenación que comparten el catálogo y las preferencias de la cuenta.
require_once __DIR__ . '/../../../config/shop_orders.php';
// Recoge la lista de diámetros permitidos para que el formulario y la validación usen las mismas
// medidas.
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
