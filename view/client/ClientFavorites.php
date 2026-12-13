<?php
/**
 * ClientFavorites.php - Llista de preferits
 * 
 * @package ProjectCiro\View\Client
 */

require_once __DIR__ . '/../../model/ArticleClass.php';

$userId = (int) $_SESSION['user_id'];

$pdo = Database::getConnection();
$favorites = [];

if ($pdo) {
    $hasFavs = $pdo->query("SHOW TABLES LIKE 'favoritos'")->fetchColumn();

    if ($hasFavs) {
        $stmt = $pdo->prepare("SELECT a.* FROM articles a INNER JOIN favoritos f ON a.id = f.article_id WHERE f.usuari_id = :uid ORDER BY f.created_at DESC");
        $stmt->bindValue(':uid', (int) $_SESSION['user_id'], PDO::PARAM_INT);
        $stmt->execute();
        $favorites = $stmt->fetchAll();
    }
}
?>

<!-- HEADER -->
<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
        <h1 class="text-[26px] font-medium italic leading-tight">Els meus preferits</h1>
        <p class="text-sm text-muted">Articles guardats per comprar més endavant</p>
    </div>
</div>

<!-- FAVORITES GRID -->
<?php if (empty($favorites)): ?>
    <div class="text-center py-16">
        <i class="fa-regular fa-heart text-4xl text-muted mb-4"></i>
        <h3 class="text-lg font-medium text-colorTitol mb-2">No tens preferits</h3>
        <p class="text-muted mb-6">Marca els articles que t'agradin per guardar-los aquí</p>
        <a href="index.php?action=shop"
            class="inline-flex items-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">
            <i class="fa-solid fa-heart text-sm"></i> Descobrir productes
        </a>
    </div>
<?php else: ?>
    <section class="grid gap-x-8 gap-y-10 sm:grid-cols-2 lg:grid-cols-3" aria-label="Preferits">
        <?php foreach ($favorites as $product): ?>
            <article>
                <div class="relative h-[232px] bg-colorPrimary shadow-md" role="img"
                    aria-label="<?= htmlspecialchars($product['titol']) ?>">
                    <button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits"
                        class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105"
                        data-action="unfavorite" data-id="<?= $product['id'] ?>">
                        <i class="fa-solid fa-heart"></i>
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
                        class="rounded-md bg-colorPrimary px-2.5 py-1 text-[13px] text-white shadow-md transition-colors hover:bg-colorPrimary-hover"
                        data-action="add-to-cart" data-id="<?= $product['id'] ?>">
                        Afegir a la cistella
                    </button>
                </div>
                <h2 class="mt-2 text-[22px] font-medium italic leading-snug"> <?= htmlspecialchars($product['titol']) ?> </h2>
                <p class="mt-1 text-lg italic"> <?= number_format($product['preu'], 2, ',', '.') ?> € </p>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>