<?php
// Prepara los datos de una joya para ProductView. El ID de la URL identifica el artículo y el modelo comprueba su visibilidad.
// La ficha combina una joya visible, su galería, la talla guardada y hasta cuatro sugerencias.
$id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
$product = $id ? getArticleByIdApi($id) : false;
if (!$product) renderSiteError(404);

$sitePage = 'shop';
$pageTitle = $product['titol'];
$loggedIn = !empty($_SESSION['user_id']);
$preferredDiameter = null;
if ($loggedIn && !empty($product['diametres'])) {
    // Carga las consultas para el perfil y los datos de la cuenta. require_once evita repetir la carga.
    require_once __DIR__ . '/../../../model/AccountModel.php';
    $preferredDiameter = clientProfile((int) $_SESSION['user_id'])['diametre_anell'] ?? null;
}
$category = match (true) {
    (bool) preg_match('/anell|anillo|sortija/iu', $pageTitle) => 'Anells',
    (bool) preg_match('/pulsera|polsera|braçalet|brazalete/iu', $pageTitle) => 'Polseres',
    (bool) preg_match('/pendient|pendent|arracada/iu', $pageTitle) => 'Pendents',
    (bool) preg_match('/collar|penjoll|colgante/iu', $pageTitle) => 'Collarets',
    default => 'Joies',
};
$category = ['anells'=>'Anells','pendents'=>'Pendents','collarets'=>'Collarets','polseres'=>'Polseres','altres'=>'Joies'][$product['categoria']] ?? $category;
$gallery = json_decode($product['galeria'] ?? '[]', true) ?: [];
if ($product['imatge']) array_unshift($gallery, $product['imatge']);
$related = [];
foreach (getArticlesFiltered(24, 0) as $item) {
    if ($item['id'] == $id || !$item['imatge']) continue;
    $related[] = $item;
    if (count($related) === 4) break;
}
\App\Helpers\View::render('shop/ProductView', compact(
    'product', 'id', 'pageTitle', 'sitePage', 'loggedIn', 'gallery', 'category', 'preferredDiameter', 'related'
));
