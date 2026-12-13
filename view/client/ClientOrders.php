<?php
/**
 * ClientOrders.php - Les meves comandes
 * 
 * @package ProjectCiro\View\Client
 */

require_once __DIR__ . '/../../model/UserModel.php';

$userId = (int) $_SESSION['user_id'];

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$pdo = Database::getConnection();
$total = 0;
$orders = [];

if ($pdo) {
    $hasOrders = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();

    if ($hasOrders) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $total = (int) $stmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $pdo->prepare("SELECT * FROM pedidos WHERE usuari_id = :uid ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $orders = $stmt->fetchAll();
    }
}

$totalPages = max(1, (int) ceil($total / $perPage));
?>

<!-- HEADER -->
<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Les meves comandes</h1>
        <p class="text-sm text-muted">Historial de compres i estat de les comandes</p>
    </div>
</div>

<!-- ORDERS TABLE -->
<section class="rounded-xl border border-colorBorderDark bg-white shadow-card overflow-hidden">
    <table class="w-full border-collapse">
        <thead class="bg-thead">
            <tr>
                <th
                    class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                    Comanda</th>
                <th
                    class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                    Data</th>
                <th
                    class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                    Estat</th>
                <th
                    class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                    Articles</th>
                <th
                    class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                    Total</th>
                <th
                    class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                    Accions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-line">
            <?php if (empty($orders)): ?>
                <tr>
                    <td colspan="6" class="px-3 py-12 text-center text-muted">
                        <i class="fa-regular fa-box-open text-3xl mb-3"></i>
                        <p class="text-lg font-medium text-colorTitol mb-1">No tens cap comanda</p>
                        <p class="text-muted">Quan facis una compra, apareixerà aquí</p>
                        <a href="index.php?action=shop"
                            class="mt-4 inline-flex items-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">
                            <i class="fa-solid fa-cart-shopping text-sm"></i> Anar a la botiga
                        </a>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($orders as $order): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-[17px] text-[13px] font-medium">#<?= (int) $order['id'] ?></td>
                        <td class="px-3 text-[13px] text-muted"><?= date('d M Y H:i', strtotime($order['created_at'])) ?></td>
                        <td class="px-3">
                            <span class="px-2 py-0.5 rounded text-xs 
                            <?= match ($order['estat'] ?? 'pendent') {
                                'pendent' => 'bg-yellow-100 text-yellow-700',
                                'confirmat' => 'bg-blue-100 text-blue-700',
                                'enviat' => 'bg-purple-100 text-purple-700',
                                'entregat' => 'bg-green-100 text-green-700',
                                'cancel·lat' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700'
                            } ?>">
                                <?= ucfirst($order['estat'] ?? 'pendent') ?>
                            </span>
                        </td>
                        <td class="px-3 text-[13px] text-muted"><?= (int) ($order['articles_count'] ?? 0) ?> articles</td>
                        <td class="px-3 text-[13px] font-medium"><?= number_format($order['total'] ?? 0, 2, ',', '.') ?> €</td>
                        <td class="px-3">
                            <div class="flex gap-2">
                                <a href="index.php?action=client&client_page=order_detail&id=<?= (int) $order['id'] ?>"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel">
                                    Veure detalls
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>

<!-- PAGINATION -->
<?php if ($totalPages > 1): ?>
    <nav class="mt-6 flex flex-wrap items-center justify-between gap-4" aria-label="Paginació">
        <div class="flex items-center gap-2">
            <?php if ($page > 1): ?>
                <a href="?action=client&client_page=orders&page=<?= $page - 1 ?>"
                    class="inline-flex items-center gap-2 rounded-md border border-colorPrimary px-4 py-1.5 text-sm text-colorPrimary transition-colors hover:bg-colorPrimary hover:text-white">
                    <i class="fa-solid fa-arrow-left text-xs"></i> Anterior
                </a>
            <?php endif; ?>

            <?php
            $start = max(1, $page - 2);
            $end = min($totalPages, $start + 4);
            $start = max(1, $end - 4);
            for ($i = $start; $i <= $end; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white"
                        aria-current="page"><?= $i ?></span>
                <?php else: ?>
                    <a href="?action=client&client_page=orders&page=<?= $i ?>"
                        class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?action=client&client_page=orders&page=<?= $page + 1 ?>"
                    class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-4 py-1.5 text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                    Següent <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>