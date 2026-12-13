<?php
/**
 * AdminOrders.php - Gestió de comandes
 * 
 * @package ProjectCiro\View\Admin
 */

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$status = $_GET['status'] ?? '';
$search = trim($_GET['search'] ?? '');

$where = "WHERE 1=1";
$params = [];

if ($status !== '') {
    $where .= " AND estat = :status";
    $params[':status'] = $status;
}

if ($search !== '') {
    $where .= " AND (id = :search_id OR usuari_email LIKE :search_email)";
    $params[':search_id'] = is_numeric($search) ? (int) $search : 0;
    $params[':search_email'] = "%{$search}%";
}

$pdo = Database::getConnection();
$total = 0;
$orders = [];

if ($pdo) {
    // Verificar si existeix la taula
    $tableExists = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();

    if ($tableExists) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos {$where}");
        foreach ($params as $k => $v)
            $stmt->bindValue($k, $v);
        $stmt->execute();
        $total = (int) $stmt->fetchColumn();

        $offset = ($page - 1) * $perPage;
        $stmt = $pdo->prepare("SELECT * FROM pedidos {$where} ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
        foreach ($params as $k => $v)
            $stmt->bindValue($k, $v);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $orders = $stmt->fetchAll();
    }
}

$totalPages = max(1, (int) ceil($total / 20));
$statuses = ['pendent', 'confirmat', 'enviat', 'entregat', 'cancel·lat'];
?>

<!-- HEADER -->
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Comandes</h1>
        <p class="text-sm text-muted">Gestiona les comandes de la botiga</p>
    </div>

    <form method="get" class="flex flex-wrap gap-2">
        <input type="hidden" name="action" value="admin">
        <input type="hidden" name="admin_page" value="orders">
        <input type="search" name="search" placeholder="Buscar per ID o email..."
            value="<?= htmlspecialchars($search) ?>"
            class="h-11 w-full max-w-[360px] rounded-full border border-field-line bg-white px-4 text-[13px] text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">

        <select name="status"
            class="h-11 rounded-full border border-field-line bg-white px-4 text-[13px] text-ink focus:border-colorPrimary focus:outline-none">
            <option value="">Tots els estats</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<!-- ORDERS TABLE -->
<section class="rounded-xl border border-card-line bg-white shadow-card min-h-[460px] p-3.5">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[1000px] border-collapse">
            <thead class="bg-thead">
                <tr>
                    <th
                        class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                        ID</th>
                    <th
                        class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                        Client</th>
                    <th
                        class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                        Email</th>
                    <th
                        class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                        Data</th>
                    <th
                        class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">
                        Estat</th>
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
                        <td colspan="7" class="px-3 py-8 text-center text-muted">No s'han trobat comandes</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="px-3 py-[17px] text-[13px] font-medium">#<?= (int) $order['id'] ?></td>
                            <td class="px-3 text-[13px] font-medium"><?= htmlspecialchars($order['usuari_nom'] ?? '—') ?></td>
                            <td class="px-3 text-[13px] text-muted"><?= htmlspecialchars($order['usuari_email'] ?? '—') ?></td>
                            <td class="px-3 text-[13px] text-muted"><?= date('d M Y H:i', strtotime($order['created_at'])) ?>
                            </td>
                            <td class="px-3">
                                <span class="px-2 py-0.5 rounded text-xs 
                    <?= match ($order['estat']) {
                        'pendent' => 'bg-yellow-100 text-yellow-700',
                        'confirmat' => 'bg-blue-100 text-blue-700',
                        'enviat' => 'bg-purple-100 text-purple-700',
                        'entregat' => 'bg-green-100 text-green-700',
                        'cancel·lat' => 'bg-red-100 text-red-700',
                        default => 'bg-gray-100 text-gray-700'
                    } ?>">
                                    <?= ucfirst($order['estat']) ?>
                                </span>
                            </td>
                            <td class="px-3 text-[13px] font-medium"><?= number_format($order['total'] ?? 0, 2, ',', '.') ?> €
                            </td>
                            <td class="px-3">
                                <div class="flex gap-2">
                                    <a href="?action=admin&admin_page=order_detail&id=<?= (int) $order['id'] ?>"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel">
                                        Veure
                                    </a>
                                    <?php if (($order['estat'] ?? '') !== 'cancel·lat'): ?>
                                        <a href="?action=admin&admin_page=order_status&id=<?= (int) $order['id'] ?>"
                                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel">
                                            Canviar estat
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- PAGINATION -->
<?php if ($totalPages > 1): ?>
    <nav class="mt-6 flex flex-wrap items-center justify-between gap-4" aria-label="Paginació">
        <div class="flex items-center gap-2">
            <?php if ($page > 1): ?>
                <a href="?action=admin&admin_page=orders&page=<?= $page - 1 ?>&status=<?= urlencode($status) ?>&search=<?= urlencode($search) ?>"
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
                    <a href="?action=admin&admin_page=orders&page=<?= $i ?>&status=<?= urlencode($status) ?>&search=<?= urlencode($search) ?>"
                        class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?action=admin&admin_page=orders&page=<?= $page + 1 ?>&status=<?= urlencode($status) ?>&search=<?= urlencode($search) ?>"
                    class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-4 py-1.5 text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                    Següent <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>