<?php
// Gestiona las peticiones de la cesta. El ID identifica la joya y la cantidad indica cuántas unidades se quieren gestionar.
use App\Services\Cart;

// Conserva las claves JSON que consume public/js/shop.js.
// La consulta de la cesta se admite por GET. Las operaciones que cambian cantidades requieren
// POST.
if ($action !== 'cart_get' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    ajaxError('Método no permitido', 405);
}
if ($action === 'cart_get') {
    $cart = $_SESSION['cart'] ?? [];
    ajaxSuccess(['cart' => array_values($cart), 'count' => Cart::count($cart), 'total' => Cart::total($cart)]);
}
if ($action === 'cart_clear') {
    $_SESSION['cart'] = [];
    ajaxSuccess(['cart' => [], 'count' => 0, 'total' => 0], 'Carrito vaciado');
}

$id = filter_var($_POST['article_id'] ?? '', FILTER_VALIDATE_INT);
if (!$id) ajaxError('ID de artículo inválido', 400);
try {
    if ($action === 'cart_add') {
        Cart::add($id, max(1, (int) ($_POST['quantity'] ?? 1)));
    } elseif ($action === 'cart_update') {
        if (!isset($_SESSION['cart'][$id])) ajaxError('Artículo no está en el carrito', 404);
        Cart::setQuantity($id, max(0, (int) ($_POST['quantity'] ?? 0)));
    } else {
        Cart::setQuantity($id, 0);
    }
} catch (DomainException $e) {
    ajaxError($e->getMessage(), $e->getCode());
}

$cart = $_SESSION['cart'] ?? [];
$summary = ['cart_count' => Cart::count($cart), 'cart_total' => Cart::total($cart)];
if ($action === 'cart_add') {
    ajaxSuccess($summary + ['item' => $cart[$id]], 'Artículo añadido al carrito');
}
ajaxSuccess($summary + ['cart' => array_values($cart)],
    $action === 'cart_update' ? 'Carrito actualizado' : 'Artículo eliminado del carrito');
