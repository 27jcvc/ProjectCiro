<?php
/**
 * AdminProducts.php - Gestió de productes (articles)
 * 
 * @package ProjectCiro\View\Admin
 */

require_once __DIR__ . '/../../model/ArticleClass.php';

$view = $_GET['view'] ?? 'grid'; // grid, table, detail, new, edit
$productId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 20;
$search = trim($_GET['search'] ?? '');

$where = '';
$params = [];
if ($search !== '') {
    $where = "WHERE titol LIKE :search OR cos LIKE :search";
    $params[':search'] = "%{$search}%";
}

$pdo = Database::getConnection();
$total = 0;
$products = [];

if ($pdo && $view === 'grid') {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM articles {$where}");
    foreach ($params as $k => $v)
        $stmt->bindValue($k, $v);
    $stmt->execute();
    $total = (int) $stmt->fetchColumn();

    $offset = ($page - 1) * $perPage;
    $stmt = $pdo->prepare("SELECT * FROM articles {$where} ORDER BY id DESC LIMIT :limit OFFSET :offset");
    foreach ($params as $k => $v)
        $stmt->bindValue($k, $v);
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $products = $stmt->fetchAll();
}

$totalPages = max(1, (int) ceil($total / $perPage));
?>

<!-- HEADER -->
<div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Productes</h1>
        <p class="text-sm text-muted">Gestiona el catàleg de joies</p>
    </div>

    <div class="flex flex-wrap gap-2">
        <!-- VIEW TOGGLE -->
        <div class="flex items-center gap-1 bg-white/5 rounded-lg p-1">
            <a href="?action=admin&admin_page=products&view=grid"
                class="px-3 py-1.5 text-sm rounded-md <?= $view === 'grid' ? 'bg-colorFons text-colorPrimary' : 'text-colorFons/70 hover:text-colorFons' ?>">
                <i class="fa-solid fa-th-large"></i> Graella
            </a>
            <a href="?action=admin&admin_page=products&view=table"
                class="px-3 py-1.5 text-sm rounded-md <?= $view === 'table' ? 'bg-colorFons text-colorPrimary' : 'text-colorFons/70 hover:text-colorFons' ?>">
                <i class="fa-solid fa-table"></i> Taula
            </a>
        </div>

        <!-- SEARCH -->
        <form method="get" class="flex items-center gap-2">
            <input type="hidden" name="action" value="admin">
            <input type="hidden" name="admin_page" value="products">
            <input type="hidden" name="view" value="<?= htmlspecialchars($view) ?>">
            <input type="search" name="search" placeholder="Buscar productes..."
                value="<?= htmlspecialchars($search) ?>"
                class="h-11 w-full max-w-[360px] rounded-full border border-field-line bg-white px-4 text-[13px] text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
        </form>

        <!-- NEW PRODUCT -->
        <a href="?action=admin&admin_page=products&view=new"
            class="rounded-md bg-colorPrimary px-5 py-2 text-sm text-white transition-colors hover:bg-colorPrimary-hover">
            <i class="fa-solid fa-plus text-xs mr-1"></i> Nou producte
        </a>
    </div>
</div>

<?php if ($view === 'grid'): ?>
    <!-- GRID VIEW -->
    <section class="grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3" aria-label="Productes">
        <?php if (empty($products)): ?>
            <div class="col-span-full text-center py-12 text-muted">No s'han trobat productes</div>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <article>
                    <div class="relative h-[232px] bg-colorPrimary shadow-md" role="img"
                        aria-label="<?= htmlspecialchars($product['titol']) ?>">
                        <button type="button" data-fav aria-pressed="false" aria-label="Afegir a preferits"
                            class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <?php if ($product['imatge']): ?>
                            <img src="<?= htmlspecialchars($product['imatge']) ?>" alt="<?= htmlspecialchars($product['titol']) ?>"
                                class="w-full h-full object-cover">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-colorFons/50">
                                <i class="fa-solid fa-gem text-4xl"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <button type="button" data-add
                            class="rounded-md bg-colorPrimary px-2.5 py-1 text-[13px] text-white shadow-md transition-colors hover:bg-colorPrimary-hover">
                            Afegir a la cistella
                        </button>
                    </div>
                    <h2 class="mt-2 text-[22px] font-medium italic leading-snug"> <?= htmlspecialchars($product['titol']) ?> </h2>
                    <p class="mt-1 text-lg italic"> <?= number_format($product['preu'], 2, ',', '.') ?> € </p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <!-- PAGINATION -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-10 flex flex-wrap items-center justify-between gap-4" aria-label="Paginació">
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?action=admin&admin_page=products&view=grid&page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>"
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
                        <a href="?action=admin&admin_page=products&view=grid&page=<?= $i ?>&search=<?= urlencode($search) ?>"
                            class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                            <?= $i ?>
                        </a>
                    <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?action=admin&admin_page=products&view=grid&page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>"
                        class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-4 py-1.5 text-sm text-white transition-colors hover:bg-colorPrimary-hover">
                        Següent <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
    <?php endif; ?>

<?php elseif ($view === 'new'): ?>
    <!-- NEW PRODUCT FORM -->
    <div class="max-w-2xl mx-auto">
        <h2 class="text-[26px] font-medium italic leading-tight mb-6">Nou producte</h2>

        <form method="post" action="index.php?action=admin&admin_page=products&view=create" class="space-y-6"
            enctype="multipart/form-data">
            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32))) ?>">

            <div class="rounded-xl border border-card-line bg-white shadow-card p-6">
                <h3 class="text-lg font-medium mb-4">Informació bàsica</h3>

                <div class="space-y-4">
                    <div>
                        <label for="titol" class="block text-sm font-medium mb-1">Títol *</label>
                        <input type="text" id="titol" name="titol" required maxlength="255"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                    </div>

                    <div>
                        <label for="cos" class="block text-sm font-medium mb-1">Descripció *</label>
                        <textarea id="cos" name="cos" required rows="4"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none"></textarea>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="preu" class="block text-sm font-medium mb-1">Preu (€) *</label>
                            <input type="number" id="preu" name="preu" required step="0.01" min="0"
                                class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                        </div>

                        <div>
                            <label for="imatge" class="block text-sm font-medium mb-1">URL imatge</label>
                            <input type="url" id="imatge" name="imatge" maxlength="500"
                                class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-line">
                <a href="?action=admin&admin_page=products"
                    class="rounded-lg border border-field-line bg-white px-5 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-panel">Cancel·lar</a>
                <button type="submit"
                    class="rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">Crear
                    producte</button>
            </div>
        </form>
    </div>

<?php elseif ($view === 'detail' && $productId): ?>
    <!-- PRODUCT DETAIL -->
    <?php
    $product = null;
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
    }

    if (!$product):
        echo '<div class="text-center py-12 text-muted">Producte no trobat</div>';
    else:
        ?>
        <div class="max-w-4xl mx-auto">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-[26px] font-medium italic leading-tight"> <?= htmlspecialchars($product['titol']) ?> </h2>
                <div class="flex gap-2">
                    <a href="?action=admin&admin_page=products&view=edit&id=<?= $productId ?>"
                        class="rounded-lg border border-field-line bg-white px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-panel">Editar</a>
                    <a href="?action=admin&admin_page=products&view=delete&id=<?= $productId ?>"
                        class="rounded-lg border border-field-line bg-white px-4 py-2 text-sm font-medium text-colorPrimary transition-colors hover:bg-panel"
                        onclick="return confirm('Eliminar producte?');">Eliminar</a>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div>
                    <?php if ($product['imatge']): ?>
                        <img src="<?= htmlspecialchars($product['imatge']) ?>" alt="<?= htmlspecialchars($product['titol']) ?>"
                            class="w-full h-[400px] object-cover rounded-xl">
                    <?php else: ?>
                        <div class="w-full h-[400px] rounded-xl bg-colorPrimary flex items-center justify-center text-colorFons/50">
                            <i class="fa-solid fa-gem text-6xl"></i>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="space-y-6">
                    <div>
                        <h3 class="text-lg font-semibold mb-2">Descripció</h3>
                        <p class="text-muted whitespace-pre-wrap"><?= htmlspecialchars($product['cos']) ?></p>
                    </div>

                    <dl class="space-y-4 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-muted">ID</dt>
                            <dd class="font-medium">#<?= (int) $product['id'] ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted">Preu</dt>
                            <dd class="font-medium text-colorPrimary"><?= number_format($product['preu'], 2, ',', '.') ?> €</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-muted">Creació</dt>
                            <dd><?= $product['created_at'] ?? '—' ?></dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    <?php endif; ?>

<?php elseif ($view === 'edit' && $productId): ?>
    <!-- EDIT PRODUCT FORM -->
    <?php
    $product = null;
    if ($pdo) {
        $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
        $stmt->bindValue(':id', $productId, PDO::PARAM_INT);
        $stmt->execute();
        $product = $stmt->fetch();
    }

    if (!$product):
        echo '<div class="text-center py-12 text-muted">Producte no trobat</div>';
    else:
        ?>
        <div class="max-w-2xl mx-auto">
            <h2 class="text-[26px] font-medium italic leading-tight mb-6">Editar producte</h2>

            <form method="post" action="index.php?action=admin&admin_page=products&view=update&id=<?= $productId ?>"
                class="space-y-6" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? bin2hex(random_bytes(32))) ?>">

                <div class="rounded-xl border border-card-line bg-white shadow-card p-6">
                    <div class="space-y-4">
                        <div>
                            <label for="titol" class="block text-sm font-medium mb-1">Títol *</label>
                            <input type="text" id="titol" name="titol" required maxlength="255"
                                value="<?= htmlspecialchars($product['titol']) ?>"
                                class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                        </div>

                        <div>
                            <label for="cos" class="block text-sm font-medium mb-1">Descripció *</label>
                            <textarea id="cos" name="cos" required rows="4"
                                class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none"><?= htmlspecialchars($product['cos']) ?></textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="preu" class="block text-sm font-medium mb-1">Preu (€) *</label>
                                <input type="number" id="preu" name="preu" required step="0.01" min="0"
                                    value="<?= number_format($product['preu'], 2, '.', '') ?>"
                                    class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                            </div>

                            <div>
                                <label for="imatge" class="block text-sm font-medium mb-1">URL imatge</label>
                                <input type="url" id="imatge" name="imatge" maxlength="500"
                                    value="<?= htmlspecialchars($product['imatge'] ?? '') ?>"
                                    class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-line">
                    <a href="?action=admin&admin_page=products&view=detail&id=<?= $productId ?>"
                        class="rounded-lg border border-field-line bg-white px-5 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-panel">Cancel·lar</a>
                    <button type="submit"
                        class="rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">Actualitzar</button>
                </div>
            </form>
        </div>
    <?php endif; ?>

<?php endif; ?>