<?php
namespace App\Services;

require_once __DIR__ . '/../../model/CatalogModel.php';

/** Carrito de sesión compartido por la tienda, los favoritos y el panel. */
final class Cart
{
    /** Las sesiones anteriores guardaban solo un entero por artículo. */
    public static function quantity(mixed $line): int
    {
        return (int) (is_array($line) ? ($line['quantity'] ?? 0) : $line);
    }

    public static function count(array $cart): int
    {
        return array_sum(array_map([self::class, 'quantity'], $cart));
    }

    /** El cajón usa la última ficha guardada. El resumen del panel consulta los precios actuales. */
    public static function total(array $cart): float
    {
        $total = 0.0;
        foreach ($cart as $line) {
            $total += (float) ($line['preu'] ?? 0) * self::quantity($line);
        }
        return round($total, 2);
    }

    public static function add(int $articleId, int $amount = 1): void
    {
        if ($amount < 1) throw new \DomainException('Quantitat no vàlida', 400);
        $current = self::quantity($_SESSION['cart'][$articleId] ?? 0);
        self::setQuantity($articleId, $current + $amount);
    }

    /** Una cantidad cero permite quitar incluso una joya que ya no se vende. */
    public static function setQuantity(int $articleId, int $amount): void
    {
        if ($amount < 0) throw new \DomainException('Quantitat no vàlida', 400);
        if ($amount === 0) {
            unset($_SESSION['cart'][$articleId]);
            return;
        }

        $article = getArticleByIdApi($articleId);
        if (!$article) throw new \DomainException('Article no trobat', 404);
        if ($amount > $article['stock']) throw new \DomainException('Estoc insuficient', 409);
        $_SESSION['cart'][$articleId] = [
            'id' => $articleId,
            'titol' => $article['titol'],
            'preu' => $article['preu'],
            'imatge' => $article['imatge'],
            'quantity' => $amount,
        ];
    }
}
