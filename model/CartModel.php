<?php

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
                // Una sesión antigua puede contener solo la cantidad en lugar de la ficha completa.
                $qty = is_array($item) ? (int) ($item['quantity'] ?? 0) : (int) $item;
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

    $shipping = $subtotal > 0 ? 0.0 : 0.0; // Gratuït
    $total = $subtotal + $shipping;
    return [$cartItems, $subtotal, $shipping, $total];
}
