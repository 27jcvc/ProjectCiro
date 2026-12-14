<?php
require_once __DIR__ . '/../../../model/CatalogModel.php';
require_once __DIR__ . '/../../../model/ShopModel.php';
require_once __DIR__ . '/../../../model/ArticleClass.php';
require_once __DIR__ . '/../../../view/shop/ArticlesPage.php';
require_once __DIR__ . '/../../../view/Utils.php';

// Cantidad de joyas por página. Se usa primero la elección de la URL, después la cookie y por último el mínimo de seis.
function comprovarDades(): int {
    $articlesQt = 0;
    $minArticles = 6;
    $maxArticles = 24;

    if (isset($_GET['qt_pagines'])) {
        $qt = filter_var($_GET['qt_pagines'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $minArticles, 'max_range' => $maxArticles]
        ]);

        // Ensure $qt is a valid integer within range (filter_var returns 0 for "0" which is not false)
        if ($qt !== false && $qt >= $minArticles && $qt <= $maxArticles) {
            $articlesQt = $qt;
            setcookie('paginacio', $articlesQt, [
                'expires' => time() + (30 * 24 * 60 * 60),
                'path' => '/',
                // FIX: con Secure=true en HTTP el navegador no guarda la preferencia y el selector de artículos por página no persiste.
                'secure' => (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            return $articlesQt;
        }
        header('Location: index.php?action=shop');
        exit();
    } elseif (isset($_COOKIE['paginacio'])) {
        $cookieVal = filter_var($_COOKIE['paginacio'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $minArticles, 'max_range' => $maxArticles]
        ]);
        if ($cookieVal !== false && $cookieVal >= $minArticles && $cookieVal <= $maxArticles) {
            return $cookieVal;
        }
    }

    return $minArticles;
}

$isLoggedIn = !empty($_SESSION['user_id']);
$shopUserName = trim((string) ($_SESSION['user_nom'] ?? '')) ?: 'Usuari';
[$shopInProgress, $shopLatestOrder] = $isLoggedIn
    ? shopOrderSummary((int) $_SESSION['user_id'])
    : [0, null];

$paginationParams = $_GET;
$aPerPagina = comprovarDades();
$totalPages = 1;
$currentPage = 1;
$articles = [];
try {
    // Limitamos la página al rango disponible antes de calcular cuántas filas debe saltar la consulta.
    $totalPages = max(1, (int) ceil(getTotalArticlesFiltered() / $aPerPagina));
    $currentPage = max(1, min((int) ($_GET['p'] ?? 1), $totalPages));
    $articles = getArticlesFiltered($aPerPagina, ($currentPage - 1) * $aPerPagina);
} catch (Throwable $e) {
    error_log('Error cargando artículos: ' . $e->getMessage());
    renderSiteError(500);
}

require_once __DIR__ . '/../../../view/shop/ShopView.php';
