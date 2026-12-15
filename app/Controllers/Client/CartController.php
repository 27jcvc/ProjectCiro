<?php
// Convierte líneas antiguas y actuales en cantidades por ID antes de consultar los precios.

require_once __DIR__ . '/../../../model/CartModel.php';
[$cartItems, $subtotal, $shipping, $total] = clientCartSummary(array_map([\App\Services\Cart::class, 'quantity'], $_SESSION['cart'] ?? []));

return compact('cartItems', 'subtotal', 'shipping', 'total');
