<?php
/**
 * ClientFavorites.php - Llista de preferits
 *
 * @package ProjectCiro\View\Client
 */

require_once __DIR__ . '/../../model/ArticleClass.php';

if (!function_exists('clientPanelPrice')) {
    function clientPanelPrice(float|int|string|null $amount): string
    {
        return number_format((float) $amount, 2, ',', '.') . ' €';
    }
}

/**
 * Afegeix un article real a la cistella de la sessió.
 */
if (!function_exists('clientPanelAddArticleToCart')) {
    function clientPanelAddArticleToCart(int $articleId): bool
    {
        $pdo = Database::getConnection();
        if (!$pdo || $articleId <= 0) {
            return false;
        }

        $stmt = $pdo->prepare("SELECT id, titol, preu, imatge FROM articles WHERE id = :id");
        $stmt->bindValue(':id', $articleId, PDO::PARAM_INT);
        $stmt->execute();
        $article = $stmt->fetch();
        if (!$article) {
            return false;
        }

        $cart = $_SESSION['cart'] ?? [];
        if (isset($cart[$articleId]) && is_array($cart[$articleId])) {
            $cart[$articleId]['quantity'] = (int) ($cart[$articleId]['quantity'] ?? 0) + 1;
        } else {
            $cart[$articleId] = [
                'id' => $articleId,
                'titol' => $article['titol'],
                'preu' => $article['preu'],
                'imatge' => $article['imatge'],
                'quantity' => 1,
            ];
        }
        $_SESSION['cart'] = $cart;

        return true;
    }
}

$userId = (int) $_SESSION['user_id'];
$pdo = Database::getConnection();
$hasFavoritesTable = false;
$favorites = [];
$dbIds = [];

$sessionIds = array_values(array_unique(array_filter(array_map('intval', $_SESSION['wishlist'] ?? []))));

if ($pdo) {
    $hasFavoritesTable = (bool) $pdo->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn();

    if ($hasFavoritesTable) {
        $stmt = $pdo->prepare("SELECT article_id FROM favoritos WHERE usuari_id = :uid ORDER BY created_at DESC");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->execute();
        $dbIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }
}

// Accions reals del panell (el CSRF ja es valida a ClientController)
$favAction = (string) ($_POST['fav_action'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($favAction, ['remove', 'add', 'add_all'], true)) {
    if ($favAction === 'remove') {
        $articleId = (int) ($_POST['article_id'] ?? 0);
        if ($articleId > 0) {
            if ($pdo && $hasFavoritesTable) {
                $stmt = $pdo->prepare("DELETE FROM favoritos WHERE usuari_id = :uid AND article_id = :aid");
                $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
                $stmt->bindValue(':aid', $articleId, PDO::PARAM_INT);
                $stmt->execute();
            }
            $_SESSION['wishlist'] = array_values(array_diff(
                array_map('intval', $_SESSION['wishlist'] ?? []),
                [$articleId]
            ));
            $_SESSION['client_flash'] = ['type' => 'success', 'message' => 'Article eliminat de la llista de preferits.'];
        }
        header('Location: index.php?action=client&client_page=favorites');
        exit;
    }

    if ($favAction === 'add') {
        $articleId = (int) ($_POST['article_id'] ?? 0);
        if (clientPanelAddArticleToCart($articleId)) {
            $_SESSION['client_flash'] = ['type' => 'success', 'message' => 'Article afegit a la cistella.'];
        }
        header('Location: index.php?action=client&client_page=favorites');
        exit;
    }

    if ($favAction === 'add_all') {
        $allIds = array_values(array_unique(array_merge($dbIds, $sessionIds)));
        $added = 0;
        foreach ($allIds as $articleId) {
            if (clientPanelAddArticleToCart((int) $articleId)) {
                $added++;
            }
        }
        $_SESSION['client_flash'] = [
            'type' => $added > 0 ? 'success' : 'error',
            'message' => $added > 0
                ? $added . ' article' . ($added === 1 ? '' : 's') . ' afegit' . ($added === 1 ? '' : 's') . ' a la cistella.'
                : 'No hi havia cap article per afegir a la cistella.',
        ];
        header('Location: index.php?action=client&client_page=' . ($added > 0 ? 'cart' : 'favorites'));
        exit;
    }
}

// Sincronitza els preferits de sessió amb la base de dades perquè el panell i la botiga comparteixin estat.
if ($pdo && $hasFavoritesTable) {
    $insertStmt = $pdo->prepare("INSERT IGNORE INTO favoritos (usuari_id, article_id) SELECT :uid, id FROM articles WHERE id = :aid");
    foreach ($sessionIds as $sessionArticleId) {
        $insertStmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $insertStmt->bindValue(':aid', $sessionArticleId, PDO::PARAM_INT);
        $insertStmt->execute();
    }

    $stmt = $pdo->prepare("SELECT article_id FROM favoritos WHERE usuari_id = :uid ORDER BY created_at DESC");
    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $dbIds = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

    $mergedIds = array_values(array_unique(array_merge($sessionIds, $dbIds)));
    $_SESSION['wishlist'] = $mergedIds;

    $stmt = $pdo->prepare("SELECT a.* FROM articles a INNER JOIN favoritos f ON a.id = f.article_id WHERE f.usuari_id = :uid ORDER BY f.created_at DESC, f.id DESC");
    $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
    $stmt->execute();
    $favorites = $stmt->fetchAll();
} elseif ($pdo && !empty($sessionIds)) {
    $placeholders = implode(',', array_fill(0, count($sessionIds), '?'));
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id IN ($placeholders)");
    $stmt->execute($sessionIds);
    $favorites = $stmt->fetchAll();
}

$favoritesCount = count($favorites);
?>

<!-- HEADER -->
<div class="mb-6 flex flex-wrap items-start justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Llista de preferits</h1>
        <p class="text-sm text-muted"><?= $favoritesCount ?> article<?= $favoritesCount === 1 ? '' : 's' ?> guardat<?= $favoritesCount === 1 ? '' : 's' ?></p>
    </div>

    <?php if ($favoritesCount > 0): ?>
        <form method="post" action="index.php?action=client&client_page=favorites">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
            <input type="hidden" name="fav_action" value="add_all">
            <button type="submit"
                class="inline-flex items-center gap-2 rounded-lg border border-card-line bg-white px-5 py-2.5 text-xs font-medium text-colorPrimary shadow-card transition-colors hover:bg-panel">
                <i class="fa-solid fa-cart-shopping text-[10px]" aria-hidden="true"></i>
                Afegir-ho tot a la cistella
            </button>
        </form>
    <?php endif; ?>
</div>

<?php if ($favoritesCount === 0): ?>
    <div class="rounded-xl border border-card-line bg-white px-6 py-16 text-center shadow-card">
        <i class="fa-regular fa-heart mb-4 text-4xl text-label" aria-hidden="true"></i>
        <h2 class="text-lg font-medium text-ink">Encara no tens preferits</h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-muted">Marca amb un cor els articles que t'agradin i els tindràs guardats aquí per comprar-los més endavant.</p>
        <a href="index.php?action=shop"
            class="mt-6 inline-flex items-center gap-2 rounded-lg bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">
            <i class="fa-solid fa-gem text-xs" aria-hidden="true"></i> Descobrir productes
        </a>
    </div>
<?php else: ?>
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Articles preferits">
        <?php foreach ($favorites as $product): ?>
            <?php
            $productId = (int) $product['id'];
            $productTitle = (string) ($product['titol'] ?? 'Producte');
            ?>
            <article class="flex flex-col rounded-xl border border-card-line bg-white p-2.5 shadow-card">
                <div class="relative aspect-[4/3] overflow-hidden rounded-lg bg-thumb">
                    <?php if (!empty($product['imatge'])): ?>
                        <img src="<?= htmlspecialchars((string) $product['imatge']) ?>"
                            alt="<?= htmlspecialchars($productTitle) ?>"
                            class="h-full w-full object-cover" loading="lazy">
                    <?php else: ?>
                        <div class="flex h-full w-full items-center justify-center text-label" aria-hidden="true">
                            <i class="fa-solid fa-gem text-4xl"></i>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="index.php?action=client&client_page=favorites"
                        class="absolute right-2 top-2">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                        <input type="hidden" name="fav_action" value="remove">
                        <input type="hidden" name="article_id" value="<?= $productId ?>">
                        <button type="submit" data-fav aria-pressed="true"
                            aria-label="Treure de preferits: <?= htmlspecialchars($productTitle) ?>"
                            class="flex size-8 items-center justify-center rounded-full bg-white text-xs text-colorPrimary shadow-sm transition-transform hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                            <i class="fa-solid fa-heart" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>

                <h2 class="mt-3 line-clamp-2 min-h-[2.4rem] text-[13px] font-semibold leading-snug">
                    <?= htmlspecialchars($productTitle) ?></h2>
                <p class="mt-1 text-xs text-colorPrimary"><?= clientPanelPrice($product['preu'] ?? 0) ?></p>

                <form method="post" action="index.php?action=client&client_page=favorites" class="mt-3">
                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
                    <input type="hidden" name="fav_action" value="add">
                    <input type="hidden" name="article_id" value="<?= $productId ?>">
                    <button type="submit" data-add
                        aria-label="Afegir a la cistella: <?= htmlspecialchars($productTitle) ?>"
                        class="flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        <i class="fa-solid fa-cart-shopping text-[10px]" aria-hidden="true"></i>
                        Afegir a la cistella
                    </button>
                </form>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>
