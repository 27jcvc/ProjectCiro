<?php
// shopOrderSummary reúne el resumen de compra que solicita la tienda. Las consultas del catálogo están separadas en CatalogModel.

/**
 * Resume el seguimiento de pedidos en la tienda.
 *
 * @param int $userId ID de la cuenta, por ejemplo 7.
 * @return array{0:int,1:array|null} Par [pedidos en curso, último pedido].
 */
function shopOrderSummary(int $userId): array
{
    $shopInProgress = 0;
    $shopLatestOrder = null;
    try {
        $shopPdo = Database::getConnection();
        if ($shopPdo && $shopPdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn()) {
            $stmt = $shopPdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid AND estat IN ('pendent','confirmat','enviat')");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $shopInProgress = (int) $stmt->fetchColumn();

            $stmt = $shopPdo->prepare("SELECT id, estat FROM pedidos WHERE usuari_id = :uid AND estat IN ('pendent','confirmat','enviat') ORDER BY created_at DESC LIMIT 1");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $shopLatestOrder = $stmt->fetch() ?: null;
        }
    } catch (Throwable $e) {
        error_log('Error shop welcome: ' . $e->getMessage());
    }
    return [$shopInProgress, $shopLatestOrder];
}
