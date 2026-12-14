<?php
/**
 * ShopController.php - Controlador de la tienda (shop)
 * 
 * @package ProjectCiro\Controllers\Shop
 */

require_once __DIR__ . '/../../../model/ArticleClass.php';
require_once __DIR__ . '/../../../view/shop/ArticlesPage.php';
// require_once __DIR__ . '/../../FuncionsController.php';
require_once __DIR__ . '/../../../view/Utils.php';
// ShopView.php is included at the END of the file (after all logic)

$aPerPagina = 6;

// desarDades();
$aPerPagina = comprovarDades();

function carregarArticles(): void {
    global $aPerPagina;

    // Safety: ensure aPerPagina is never 0 or negative (prevents Division by zero)
    if ($aPerPagina < 6 || $aPerPagina > 24) {
        $aPerPagina = 6;
    }

    $total_articulos = getTotalArticles();
    $total_paginas = (int)ceil($total_articulos / $aPerPagina);
    if ($total_paginas < 1) $total_paginas = 1;

    $paginaActual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $paginaActual = max(1, min($paginaActual, $total_paginas));

    $offset = ($paginaActual - 1) * $aPerPagina;

    try {
        $articulosPagina = getArticlesPaginados($aPerPagina, $offset);
        renderArticleSection($articulosPagina);
    } catch (Throwable $e) {
        error_log("Error cargando artículos: " . $e->getMessage());
        mostrarMensaje("Error al cargar los artículos. Inténtelo más tarde.");
    }
}

function carregarPaginacio(): void {
    global $aPerPagina;
    $optArticles = [6, 12, 24];

    if ($aPerPagina < 6 || $aPerPagina > 24) {
        $aPerPagina = 6;
    }

    $total_articulos = getTotalArticles();
    $total_paginas = (int)ceil($total_articulos / $aPerPagina);
    if ($total_paginas < 1) $total_paginas = 1;

    $paginaActual = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $paginaActual = max(1, min($paginaActual, $total_paginas));

    imprimirPaginacionCompleta($aPerPagina, $paginaActual, $total_paginas, $optArticles);
}

function getSessionUserId(): string {
    return session_id();
}

function desarSessio(): void {
    if (isset($_COOKIE['sessio'])) {
        $userid = getSessionUserId();
        setcookie('sessio', $userid, [
            'expires' => time() + (30 * 24 * 60 * 60),
            'path' => '/',
            // FIX: una cookie Secure se descarta en localhost (HTTP). Solo se marca Secure cuando la petición es HTTPS.
            'secure' => (!empty($_SERVER['HTTPS']) && strtolower((string)$_SERVER['HTTPS']) !== 'off'),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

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

// Incluir vista AL FINAL (después de todo el procesamiento)
require_once __DIR__ . '/../../../view/shop/ShopView.php';