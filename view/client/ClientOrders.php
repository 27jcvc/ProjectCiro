<?php
/**
 * ClientOrders.php - Les meves comandes
 *
 * @package ProjectCiro\View\Client
 */

require_once __DIR__ . '/../../model/UserModel.php';

/**
 * Format de preu del panell.
 */
if (!function_exists('clientPanelPrice')) {
    function clientPanelPrice(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', '.') . ' €';
    }
}

/**
 * Codi visible de la comanda.
 */
if (!function_exists('clientPanelOrderCode')) {
    function clientPanelOrderCode(int $orderId): string
    {
        return '#ORD-' . str_pad((string) $orderId, 4, '0', STR_PAD_LEFT);
    }
}

/**
 * Data curta en català.
 */
if (!function_exists('clientPanelDate')) {
    function clientPanelDate(?string $date): string
    {
        if (!$date) {
            return '—';
        }
        $timestamp = strtotime($date);
        if ($timestamp === false) {
            return '—';
        }
        $months = [1 => 'gen', 2 => 'feb', 3 => 'mar', 4 => 'abr', 5 => 'mai', 6 => 'jun',
            7 => 'jul', 8 => 'ago', 9 => 'set', 10 => 'oct', 11 => 'nov', 12 => 'des'];
        return date('d', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);
    }
}

/**
 * Etiqueta i colors d'estat.
 *
 * @return array{0:string,1:string}
 */
if (!function_exists('clientPanelStatus')) {
    function clientPanelStatus(?string $estat): array
    {
        return match ($estat) {
            'pendent' => ['Pendent', 'bg-chip-pend-bg text-chip-pend'],
            'confirmat' => ['Confirmada', 'bg-chip-sent-bg text-chip-sent'],
            'enviat' => ['Enviada', 'bg-chip-sent-bg text-chip-sent'],
            'entregat' => ['Lliurada', 'bg-chip-ok-bg text-chip-ok'],
            'cancel·lat' => ['Cancel·lada', 'bg-chip-off-bg text-muted'],
            default => [ucfirst((string) $estat), 'bg-chip-off-bg text-muted'],
        };
    }
}

$userId = (int) $_SESSION['user_id'];

$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;
$search = trim((string) ($_GET['q'] ?? ''));
$statusFilter = (string) ($_GET['estat'] ?? 'all');
$allowedStatuses = ['enviat', 'entregat', 'cancel·lat'];
if (!in_array($statusFilter, $allowedStatuses, true)) {
    $statusFilter = 'all';
}

$pdo = Database::getConnection();
$total = 0;
$orders = [];
$ordersCount = 0;
$inProgress = 0;
$totalSpent = 0.0;
$ordersThisMonth = 0;
$spentThisMonth = 0.0;
$spentPrevMonth = 0.0;
$primaryAddress = null;
$primaryPayment = null;

if ($pdo) {
    try {
        $hasOrders = $pdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn();

        if ($hasOrders) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $ordersCount = (int) $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid AND estat IN ('pendent','confirmat','enviat')");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $inProgress = (int) $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE usuari_id = :uid AND estat <> 'cancel·lat'");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $totalSpent = (float) $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid AND YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $ordersThisMonth = (int) $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE usuari_id = :uid AND estat <> 'cancel·lat' AND YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE())");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $spentThisMonth = (float) $stmt->fetchColumn();

            $stmt = $pdo->prepare("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE usuari_id = :uid AND estat <> 'cancel·lat' AND created_at >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01') AND created_at < DATE_FORMAT(CURDATE(), '%Y-%m-01')");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $spentPrevMonth = (float) $stmt->fetchColumn();

            // Filtres reals sobre les comandes (id o títol d'algun article)
            $where = 'p.usuari_id = :uid';
            $titleLike = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
            $idSearch = preg_replace('/\D+/', '', $search) ?? '';
            $idSearch = ltrim($idSearch, '0');
            if ($idSearch === '') {
                $idSearch = '0';
            }
            $idLike = '%' . $idSearch . '%';

            if ($search !== '') {
                $where .= " AND (CAST(p.id AS CHAR) LIKE :qid OR EXISTS (SELECT 1 FROM pedido_items pi WHERE pi.pedido_id = p.id AND pi.titol LIKE :qtitol))";
            }
            if ($statusFilter !== 'all') {
                $where .= ' AND p.estat = :estat';
            }

            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pedidos p WHERE $where");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            if ($search !== '') {
                $stmt->bindValue(':qid', $idLike, PDO::PARAM_STR);
                $stmt->bindValue(':qtitol', $titleLike, PDO::PARAM_STR);
            }
            if ($statusFilter !== 'all') {
                $stmt->bindValue(':estat', $statusFilter, PDO::PARAM_STR);
            }
            $stmt->execute();
            $total = (int) $stmt->fetchColumn();

            $totalPages = max(1, (int) ceil($total / $perPage));
            $page = min($page, $totalPages);
            $offset = ($page - 1) * $perPage;

            // FIX: la tabla pedidos no tiene columna articles_count; se calcula con los items del pedido.
            $stmt = $pdo->prepare("SELECT p.*,
                    (SELECT COALESCE(SUM(pi.quantitat), 0) FROM pedido_items pi WHERE pi.pedido_id = p.id) AS articles_count,
                    (SELECT pi.titol FROM pedido_items pi WHERE pi.pedido_id = p.id ORDER BY pi.id ASC LIMIT 1) AS first_item,
                    (SELECT a.imatge FROM pedido_items pi LEFT JOIN articles a ON a.id = pi.article_id WHERE pi.pedido_id = p.id ORDER BY pi.id ASC LIMIT 1) AS first_image
                FROM pedidos p
                WHERE $where
                ORDER BY p.created_at DESC
                LIMIT :limit OFFSET :offset");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            if ($search !== '') {
                $stmt->bindValue(':qid', $idLike, PDO::PARAM_STR);
                $stmt->bindValue(':qtitol', $titleLike, PDO::PARAM_STR);
            }
            if ($statusFilter !== 'all') {
                $stmt->bindValue(':estat', $statusFilter, PDO::PARAM_STR);
            }
            $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            $orders = $stmt->fetchAll();
        }

        if ($pdo->query("SHOW TABLES LIKE 'adreces'")->fetchColumn()) {
            $stmt = $pdo->prepare("SELECT * FROM adreces WHERE usuari_id = :uid ORDER BY es_principal DESC, created_at DESC LIMIT 1");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $primaryAddress = $stmt->fetch() ?: null;
        }

        if ($pdo->query("SHOW TABLES LIKE 'metodes_pagament'")->fetchColumn()) {
            $stmt = $pdo->prepare("SELECT * FROM metodes_pagament WHERE usuari_id = :uid ORDER BY es_principal DESC, created_at DESC LIMIT 1");
            $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
            $stmt->execute();
            $primaryPayment = $stmt->fetch() ?: null;
        }
    } catch (Throwable $e) {
        error_log('Error client orders: ' . $e->getMessage());
    }
}

$totalPages = max(1, (int) ceil($total / $perPage));
$page = min($page, $totalPages);
$shownFrom = $total > 0 ? (($page - 1) * $perPage) + 1 : 0;
$shownTo = min($page * $perPage, $total);

$spentDeltaLabel = '0%';
if ($spentPrevMonth > 0) {
    $delta = (int) round((($spentThisMonth - $spentPrevMonth) / $spentPrevMonth) * 100);
    $spentDeltaLabel = ($delta > 0 ? '+' : '') . $delta . '%';
} elseif ($spentThisMonth > 0) {
    $spentDeltaLabel = '+' . number_format($spentThisMonth, 0, ',', '.') . ' €';
}

$ordersUrl = static function (int $targetPage) use ($search, $statusFilter): string {
    $params = ['action' => 'client', 'client_page' => 'orders'];
    if ($search !== '') {
        $params['q'] = $search;
    }
    if ($statusFilter !== 'all') {
        $params['estat'] = $statusFilter;
    }
    if ($targetPage > 1) {
        $params['page'] = $targetPage;
    }
    return 'index.php?' . http_build_query($params);
};

$filterUrl = static function (string $status) use ($search): string {
    $params = ['action' => 'client', 'client_page' => 'orders'];
    if ($search !== '') {
        $params['q'] = $search;
    }
    if ($status !== 'all') {
        $params['estat'] = $status;
    }
    return 'index.php?' . http_build_query($params);
};

$statusTabs = [
    'all' => 'Totes',
    'enviat' => 'Enviades',
    'entregat' => 'Lliurades',
    'cancel·lat' => 'Cancel·lades',
];

$pageLinks = [];
$windowStart = max(1, $page - 1);
$windowEnd = min($totalPages, $page + 1);
if ($windowStart > 1) {
    $pageLinks[] = 1;
    if ($windowStart > 2) {
        $pageLinks[] = null;
    }
}
for ($i = $windowStart; $i <= $windowEnd; $i++) {
    $pageLinks[] = $i;
}
if ($windowEnd < $totalPages) {
    if ($windowEnd < $totalPages - 1) {
        $pageLinks[] = null;
    }
    $pageLinks[] = $totalPages;
}

$addressLine = trim((string) ($primaryAddress['adreca'] ?? ''));
$addressMeta = trim((string) ($primaryAddress['codi_postal'] ?? '') . ' ' . (string) ($primaryAddress['ciutat'] ?? ''));
if ($addressMeta !== '' && !empty($primaryAddress['pais'])) {
    $addressMeta .= ', ' . $primaryAddress['pais'];
}
$paymentLabel = (string) ($primaryPayment['numero_masked'] ?? '');
if ($paymentLabel === '') {
    $paymentLabel = (string) ($primaryPayment['titular'] ?? '');
}
$paymentMeta = '';
if ($primaryPayment) {
    if (($primaryPayment['tipus'] ?? '') === 'targeta' && !empty($primaryPayment['expiracio'])) {
        $paymentMeta = 'Caduca ' . date('m/y', strtotime((string) $primaryPayment['expiracio']));
    } else {
        $paymentMeta = ucfirst((string) ($primaryPayment['tipus'] ?? ''));
    }
}
?>

<!-- HEADER -->
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Les meves comandes</h1>
        <p class="text-sm text-muted">Consulta l'estat de les teves comandes i gestiona el teu compte</p>
    </div>
    <a href="index.php?action=shop"
        class="inline-flex items-center rounded-lg bg-colorPrimary px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-colorPrimary-hover">
        Tornar a la botiga
    </a>
</div>

<!-- STATS -->
<section class="mb-6 grid gap-4 sm:grid-cols-3" aria-label="Resum de comandes">
    <article class="flex min-h-[128px] flex-col gap-5 rounded-xl border border-card-line bg-white p-6 shadow-card">
        <p class="text-[13px] text-muted">Comandes totals</p>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-[24px] font-semibold leading-none"><?= $ordersCount ?></span>
            <span class="rounded-full bg-thead px-2.5 py-1 text-[11px] font-medium text-muted">+<?= $ordersThisMonth ?> aquest mes</span>
        </div>
    </article>
    <article class="flex min-h-[128px] flex-col gap-5 rounded-xl bg-colorPrimary p-6 text-white shadow-card">
        <p class="text-[13px] text-colorFons/90">En curs</p>
        <span class="text-[24px] font-semibold leading-none"><?= $inProgress ?></span>
    </article>
    <article class="flex min-h-[128px] flex-col gap-5 rounded-xl border border-card-line bg-white p-6 shadow-card">
        <p class="text-[13px] text-muted">Despesa acumulada</p>
        <div class="flex flex-wrap items-center justify-between gap-2">
            <span class="text-[24px] font-semibold leading-none"><?= clientPanelPrice($totalSpent) ?></span>
            <span class="rounded-full bg-thead px-2.5 py-1 text-[11px] font-medium text-muted"><?= htmlspecialchars($spentDeltaLabel) ?></span>
        </div>
    </article>
</section>

<!-- SEARCH I FILTRES -->
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <form method="get" action="index.php" class="relative w-full sm:w-[300px]" role="search">
        <input type="hidden" name="action" value="client">
        <input type="hidden" name="client_page" value="orders">
        <?php if ($statusFilter !== 'all'): ?>
            <input type="hidden" name="estat" value="<?= htmlspecialchars($statusFilter) ?>">
        <?php endif; ?>
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-[11px] text-label"
            aria-hidden="true"></i>
        <label for="orders-search" class="sr-only">Cercar a les meves comandes</label>
        <input type="search" id="orders-search" name="q" value="<?= htmlspecialchars($search) ?>"
            placeholder="Cerca a les meves comandes…"
            class="h-10 w-full rounded-full border border-field-line bg-white px-10 text-[13px] text-ink placeholder:text-label focus:border-colorPrimary focus:outline-none focus:ring-2 focus:ring-colorPrimary/20">
    </form>

    <nav class="flex flex-wrap gap-2 text-[12px] font-medium" aria-label="Filtrar comandes per estat">
        <?php foreach ($statusTabs as $statusKey => $statusLabel): ?>
            <?php if ($statusFilter === $statusKey): ?>
                <span
                    class="inline-flex items-center gap-1.5 rounded-full bg-colorPrimary px-4 py-1.5 text-white"
                    aria-current="page">
                    <i class="fa-solid fa-check text-[9px]" aria-hidden="true"></i><?= $statusLabel ?>
                </span>
            <?php else: ?>
                <a href="<?= htmlspecialchars($filterUrl($statusKey)) ?>"
                    class="rounded-full border border-card-line bg-white px-4 py-1.5 text-colorPrimary transition-colors hover:bg-panel"><?= $statusLabel ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
</div>

<!-- TAULA DE COMANDES -->
<section class="rounded-xl border border-card-line bg-white p-5 shadow-card" aria-label="Últimes comandes">
    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-sm font-semibold">Últimes comandes</h2>
        <?php if ($search !== '' || $statusFilter !== 'all'): ?>
            <a href="index.php?action=client&client_page=orders"
                class="text-[12px] font-medium text-colorPrimary hover:underline">Neteja els filtres</a>
        <?php else: ?>
            <span class="text-[12px] text-label">Mostrant <?= $shownFrom ?>–<?= $shownTo ?> de <?= $total ?></span>
        <?php endif; ?>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[680px] border-collapse text-left">
            <thead>
                <tr class="bg-thead text-[9.5px] uppercase tracking-[.6px] text-label">
                    <th class="rounded-l-md py-2 pl-3 pr-3 font-medium">Comanda</th>
                    <th class="py-2 pr-3 font-medium">Articles</th>
                    <th class="py-2 pr-3 font-medium">Data</th>
                    <th class="py-2 pr-3 font-medium">Total</th>
                    <th class="rounded-r-md py-2 pr-3 font-medium">Estat</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line text-[13px]">
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="5" class="px-4 py-14 text-center">
                            <i class="fa-solid fa-box-open mb-3 text-3xl text-label" aria-hidden="true"></i>
                            <?php if ($ordersCount === 0): ?>
                                <p class="text-base font-medium text-ink">Encara no tens cap comanda</p>
                                <p class="mt-1 text-sm text-muted">Quan facis una compra, la veuràs aquí.</p>
                                <a href="index.php?action=shop"
                                    class="mt-4 inline-flex items-center gap-2 rounded-lg bg-colorPrimary px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-colorPrimary-hover">
                                    <i class="fa-solid fa-cart-shopping text-xs" aria-hidden="true"></i> Anar a la botiga
                                </a>
                            <?php else: ?>
                                <p class="text-base font-medium text-ink">No hi ha comandes que coincideixin</p>
                                <p class="mt-1 text-sm text-muted">Prova un altre text de cerca o un altre estat.</p>
                                <a href="index.php?action=client&client_page=orders"
                                    class="mt-4 inline-flex items-center gap-2 rounded-lg border border-colorPrimary px-5 py-2.5 text-[13px] font-medium text-colorPrimary transition-colors hover:bg-panel">Veure totes les comandes</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <?php [$statusLabel, $statusClasses] = clientPanelStatus($order['estat'] ?? null); ?>
                        <tr class="h-[72px] transition-colors hover:bg-panel/50">
                            <td class="py-3 pl-3 pr-3">
                                <a href="index.php?action=client&client_page=order_detail&id=<?= (int) $order['id'] ?>"
                                    class="font-medium text-colorPrimary hover:underline">
                                    <?= clientPanelOrderCode((int) $order['id']) ?>
                                </a>
                            </td>
                            <td class="py-3 pr-3">
                                <div class="flex items-center gap-3">
                                    <?php if (!empty($order['first_image'])): ?>
                                        <img src="<?= htmlspecialchars((string) $order['first_image']) ?>" alt=""
                                            class="size-[30px] shrink-0 rounded-md border border-card-line object-cover"
                                            loading="lazy">
                                    <?php else: ?>
                                        <span class="flex size-[30px] shrink-0 items-center justify-center rounded-md bg-thumb text-[10px] text-label"
                                            aria-hidden="true"><i class="fa-solid fa-gem"></i></span>
                                    <?php endif; ?>
                                    <div class="min-w-0">
                                        <p class="max-w-[240px] truncate text-xs text-muted">
                                            <?= htmlspecialchars((string) ($order['first_item'] ?? 'Sense articles')) ?>
                                        </p>
                                        <p class="text-[10px] text-label"><?= (int) ($order['articles_count'] ?? 0) ?> article<?= (int) ($order['articles_count'] ?? 0) === 1 ? '' : 's' ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 pr-3 text-xs text-muted"><?= clientPanelDate($order['created_at'] ?? null) ?></td>
                            <td class="py-3 pr-3 text-xs font-semibold"><?= clientPanelPrice($order['total'] ?? 0) ?></td>
                            <td class="py-3 pr-3">
                                <span class="inline-flex rounded-full px-3 py-[5px] text-[11px] font-medium <?= $statusClasses ?>">
                                    <?= $statusLabel ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($total > 0): ?>
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
            <p class="text-[11px] text-label">Mostrant <?= $shownFrom ?>–<?= $shownTo ?> de <?= $total ?> comandes</p>
            <nav class="flex flex-wrap items-center gap-1.5" aria-label="Paginació de comandes">
                <?php if ($page > 1): ?>
                    <a href="<?= htmlspecialchars($ordersUrl($page - 1)) ?>" rel="prev"
                        class="inline-flex items-center gap-1.5 rounded-md border border-colorPrimary px-3 py-1.5 text-[13px] text-colorPrimary transition-colors hover:bg-colorPrimary hover:text-white">
                        <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Anterior
                    </a>
                <?php else: ?>
                    <span
                        class="inline-flex cursor-not-allowed items-center gap-1.5 rounded-md border border-field-line px-3 py-1.5 text-[13px] text-label/60">
                        <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Anterior
                    </span>
                <?php endif; ?>

                <?php foreach ($pageLinks as $pageLink): ?>
                    <?php if ($pageLink === null): ?>
                        <span class="flex size-8 items-center justify-center text-sm text-label" aria-hidden="true">…</span>
                    <?php elseif ($pageLink === $page): ?>
                        <span aria-current="page"
                            class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm font-medium text-white ring-2 ring-colorPrimary ring-offset-2 ring-offset-white"><?= $pageLink ?></span>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($ordersUrl((int) $pageLink)) ?>"
                            class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover"
                            aria-label="Anar a la pàgina <?= (int) $pageLink ?>"><?= (int) $pageLink ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="<?= htmlspecialchars($ordersUrl($page + 1)) ?>" rel="next"
                        class="inline-flex items-center gap-1.5 rounded-md bg-colorPrimary px-3 py-1.5 text-[13px] text-white transition-colors hover:bg-colorPrimary-hover">
                        Següent <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <span
                        class="inline-flex cursor-not-allowed items-center gap-1.5 rounded-md bg-colorPrimary/60 px-3 py-1.5 text-[13px] text-white/70">
                        Següent <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </span>
                <?php endif; ?>
            </nav>
        </div>
    <?php endif; ?>
</section>

<!-- ADREÇA I PAGAMENT -->
<section class="mt-6 grid gap-4 sm:grid-cols-2" aria-label="Dades del compte">
    <article class="rounded-xl border border-card-line bg-white p-5 shadow-card">
        <h2 class="text-[10px] uppercase tracking-[.12em] text-label">Adreça d'enviament</h2>
        <?php if ($primaryAddress): ?>
            <p class="mt-2 text-[13px] font-medium"><?= htmlspecialchars($addressLine) ?></p>
            <p class="mt-1 text-xs text-muted"><?= htmlspecialchars($addressMeta) ?></p>
        <?php else: ?>
            <p class="mt-2 text-[13px] text-muted">Encara no tens cap adreça guardada.</p>
        <?php endif; ?>
        <a href="index.php?action=client&client_page=addresses"
            class="mt-3 inline-block text-[12px] font-medium text-colorPrimary hover:underline"><?= $primaryAddress ? 'Canviar' : 'Afegir adreça' ?></a>
    </article>

    <article class="rounded-xl border border-card-line bg-white p-5 shadow-card">
        <h2 class="text-[10px] uppercase tracking-[.12em] text-label">Mètode de pagament</h2>
        <?php if ($primaryPayment): ?>
            <p class="mt-2 text-[13px] font-medium"><?= htmlspecialchars($paymentLabel) ?></p>
            <p class="mt-1 text-xs text-muted"><?= htmlspecialchars($paymentMeta) ?></p>
        <?php else: ?>
            <p class="mt-2 text-[13px] text-muted">Encara no tens cap mètode de pagament guardat.</p>
        <?php endif; ?>
        <a href="index.php?action=client&client_page=payments"
            class="mt-3 inline-block text-[12px] font-medium text-colorPrimary hover:underline"><?= $primaryPayment ? 'Canviar' : 'Afegir mètode' ?></a>
    </article>
</section>
