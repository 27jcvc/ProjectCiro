<?php

/** Recibe cantidades por ID. Los precios se consultan de nuevo para el resumen del panel. */
function clientCartSummary(array $cart): array
{
    $cartItems = [];
    $subtotal = 0.0;
    if (!empty($cart)) {
        $ids = array_keys($cart);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $pdo = Database::getConnection();
        if ($pdo) {
            $stmt = $pdo->prepare("SELECT id, titol, preu, imatge FROM articles WHERE id IN ($placeholders)");
            $stmt->execute($ids);
            // Indexamos los artículos por ID para recuperar su ficha al recorrer el carrito.
            $articles = [];
            foreach ($stmt->fetchAll() as $row) {
                $articles[$row['id']] = $row;
            }

            foreach ($cart as $id => $item) {
                if (!isset($articles[$id])) {
                    continue;
                }
                $qty = (int) $item;
                if ($qty <= 0) {
                    continue;
                }
                $article = $articles[$id];
                $price = (float) $article['preu'];
                $lineTotal = $price * $qty;
                $subtotal += $lineTotal;
                $cartItems[] = [
                    'id' => $id,
                    'titol' => $article['titol'],
                    'preu' => $price,
                    'imatge' => $article['imatge'] ?? '',
                    'quantitat' => $qty,
                    'subtotal' => $lineTotal
                ];
            }
        }
    }

    $shipping = 0.0; // El envío es gratuito para todos los pedidos.
    $total = $subtotal + $shipping;
    return [$cartItems, $subtotal, $shipping, $total];
}
