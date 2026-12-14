<?php
$currentPage = 'products';
$adminPageTitle = 'Joyas';
$adminPageSubtitle = 'Catálogo';
ob_start();
?>
<div class="max-w-4xl mx-auto">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-[26px] font-medium italic leading-tight"> <?= htmlspecialchars($product['titol']) ?> </h2>
        <div class="flex gap-2">
            <a href="?action=admin&admin_page=products&admin_action=edit&id=<?= $productId ?>"
                class="rounded-lg border border-field-line bg-white px-4 py-2 text-sm font-medium text-ink transition-colors hover:bg-panel">Editar</a>
            <a href="?action=admin&admin_page=products&admin_action=delete&id=<?= $productId ?>"
                class="rounded-lg border border-field-line bg-white px-4 py-2 text-sm font-medium text-colorPrimary transition-colors hover:bg-panel"
                >Eliminar</a>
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
<?php
$adminContent = ob_get_clean();
require __DIR__ . '/AdminLayout.php';
