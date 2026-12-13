<?php
/**
 * ArticlesPage.php - Vista para renderizado de artículos y paginación
 * 
 * Todas las salidas usan htmlspecialchars() para prevenir XSS.
 * URLs generadas con http_build_query() para seguridad.
 */

// Renderiza una tarjeta de artículo individual
function renderArticleCard(Article $article): string
{
    // Sanitizar todas las salidas
    $id = (int) $article->id();
    $titol = htmlspecialchars($article->title(), ENT_QUOTES, 'UTF-8');
    $preu = number_format((float) $article->preu(), 2, ',', '.') . ' €';
    $imatge = htmlspecialchars($article->imatge() ?? '', ENT_QUOTES, 'UTF-8');
    $alt = htmlspecialchars($article->title(), ENT_QUOTES, 'UTF-8');

    return <<<HTML
            <section class="flex flex-col items-start group">
                <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                    <img src="{$imatge}"
                        alt="{$alt}"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                </div>
                <button onclick="addToCart()" data-id="{$id}" class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">
                    Afegir a la cesta
                </button>
                <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">{$titol}</h3>
                <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1">{$preu}</p>
            </section>
    HTML;
}

// Renderiza la sección completa de artículos (grid)
function renderArticleSection(array $articles): void
{
    echo '<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">';

    foreach ($articles as $article) {
        // getArticles() devuelve objetos Article; getArticlesPaginados() devuelve arrays.
        if (is_array($article)) {
            $article = new Article(
                (int) ($article['id'] ?? 0),
                $article['titol'] ?? '',
                $article['cos'] ?? '',
                $article['preu'] ?? 0,
                $article['imatge'] ?? ''
            );
        }

        if ($article instanceof Article) {
            echo renderArticleCard($article);
        }
    }

    echo '</section>';
}

/**
 * Imprime paginación completa con selector de cantidad por página
 * 
 * @param int $articles_per_pagina Artículos por página actual
 * @param int $currentPage Página actual
 * @param int $nPages Total de páginas
 * @param array $opt_per_pagina Opciones disponibles para el usuario
 */
function imprimirPaginacionCompleta(int $articles_per_pagina, int $currentPage, int $nPages, array $opt_per_pagina): void
{
    // Normalizar valores
    if ($articles_per_pagina < 1) {
        $articles_per_pagina = 6;
    } elseif ($articles_per_pagina > max($opt_per_pagina)) {
        $articles_per_pagina = max($opt_per_pagina);
    }

    if ($nPages < 1) {
        $nPages = 1;
    }
    $currentPage = max(1, min($currentPage, $nPages));

    echo '<section class="mt-12 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs">';

    // 1. Selector de cantidad por página (formulario GET)
    $classSelect = 'appearance-none bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-1.5 pr-8 rounded-md font-medium cursor-pointer focus:outline-none';
    echo '<form method="get" action="" class="relative m-0">';

    // Mantener el resto de filtros de la URL (ordenación, búsqueda, etc.)
    foreach ($_GET as $clau => $valor) {
        if ($clau === 'p' || $clau === 'qt_pagines' || is_array($valor)) {
            continue;
        }
        // Sanitizar clave y valor para hidden inputs
        $safeKey = htmlspecialchars((string)$clau, ENT_QUOTES, 'UTF-8');
        $safeVal = htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
        echo '<input type="hidden" name="' . $safeKey . '" value="' . $safeVal . '">';
    }

    // Al cambiar cantidad, volver a página 1
    echo '<input type="hidden" name="p" value="1">';
    echo '<select name="qt_pagines" id="qt_pagines_select" class="' . $classSelect . '" onchange="this.form.submit()">';

    // Opciones habituales + valor actual si no está en la lista
    $opcions = array_values(array_unique(array_merge($opt_per_pagina, [$articles_per_pagina])));
    sort($opcions);
    foreach ($opcions as $cantidad) {
        $selected = ($cantidad === $articles_per_pagina) ? ' selected' : '';
        $safeCant = htmlspecialchars((string)$cantidad, ENT_QUOTES, 'UTF-8');
        echo '<option value="' . $safeCant . '"' . $selected . '>' . $safeCant . '</option>';
    }

    echo '</select>';
    echo '<i class="fa-solid fa-chevron-down absolute right-2.5 top-2.5 text-colorBtnText text-[10px] pointer-events-none"></i>';
    echo '</form>';

    // 2. Controles de paginación
    $classAnterior = 'bg-colorPrimary/10 text-colorPrimary hover:bg-colorPrimary-hover hover:text-colorBtnText border border-colorPrimary/30 px-3 py-1.5 rounded-md font-medium transition-colors flex items-center gap-1 cursor-pointer';
    $classSeguent = 'bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-3 py-1.5 rounded-md font-medium transition-colors flex items-center gap-1 cursor-pointer';
    $classNumber = 'w-7 h-7 bg-colorPrimary text-colorBtnText rounded-md flex items-center justify-center font-bold cursor-pointer';
    $classNumberInactiu = 'w-7 h-7 bg-colorPrimary/10 hover:bg-colorPrimary-hover text-colorPrimary border border-colorPrimary/30 hover:text-colorBtnText rounded-md flex items-center justify-center font-medium transition-colors cursor-pointer';

    echo '<nav class="flex flex-wrap items-center justify-center gap-1.5" aria-label="Paginació">';

    // Botón anterior (solo si no estamos en la primera página)
    if ($currentPage > 1) {
        $prevUrl = urlPaginacio(['p' => $currentPage - 1]);
        echo '<a class="' . $classAnterior . '" href="' . htmlspecialchars($prevUrl, ENT_QUOTES, 'UTF-8') . '" rel="prev">';
        echo '<i class="fa-solid fa-arrow-left text-[10px]"></i> Anterior';
        echo '</a>';
    }

    // Mostrar máximo 3 botones de página, centrados en la actual
    $inici = max(1, $currentPage - 1);
    $final = min($nPages, $inici + 2);
    $inici = max(1, $final - 2);

    for ($i = $inici; $i <= $final; $i++) {
        $pageUrl = urlPaginacio(['p' => $i]);
        $safeUrl = htmlspecialchars($pageUrl, ENT_QUOTES, 'UTF-8');
        
        if ($i === $currentPage) {
            echo '<span class="' . $classNumber . '" aria-current="page">' . $i . '</span>';
        } else {
            echo '<a class="' . $classNumberInactiu . '" href="' . $safeUrl . '">' . $i . '</a>';
        }
    }

    // Botón siguiente (solo si no estamos en la última página)
    if ($currentPage < $nPages) {
        $nextUrl = urlPaginacio(['p' => $currentPage + 1]);
        echo '<a class="' . $classSeguent . '" href="' . htmlspecialchars($nextUrl, ENT_QUOTES, 'UTF-8') . '" rel="next">';
        echo 'Seguent <i class="fa-solid fa-arrow-right text-[10px]"></i>';
        echo '</a>';
    }

    echo '</nav>';
    echo '</section>';
}

/**
 * Conserva los parámetros actuales de la URL y aplica los cambios indicados.
 * Usa http_build_query() para generar query string seguro (urlencode automático).
 * 
 * @param array $canvis Parámetros a cambiar/añadir
 * @return string URL con query string
 */
function urlPaginacio(array $canvis): string
{
    $params = $_GET;

    // Descartar valores vacíos o arrays para no generar enlaces incorrectos
    foreach ($params as $clau => $valor) {
        if ($valor === '' || is_array($valor)) {
            unset($params[$clau]);
        }
    }

    $params = array_merge($params, $canvis);

    // http_build_query aplica urlencode() automáticamente a claves y valores
    return '?' . http_build_query($params);
}