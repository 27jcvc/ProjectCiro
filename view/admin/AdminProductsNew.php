<?php
$currentPage = 'products';
$adminPageTitle = 'Joyas';
$adminPageSubtitle = 'Catálogo';
ob_start();
?>
<?php foreach ($errors as $error): ?>
    <p role="alert"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>
<div class="max-w-2xl mx-auto">
    <h2 class="text-[26px] font-medium italic leading-tight mb-6"><?= $productId ? 'Editar joya' : 'Nueva joya' ?></h2>
    <form method="post" action="index.php?action=admin&admin_page=products&admin_action=<?= $productId ? 'update' : 'store' ?>" class="space-y-6">
        <input type="hidden" name="id" value="<?= $productId ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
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
                        <input type="text" id="imatge" name="imatge" maxlength="500"
                            value="<?= htmlspecialchars($product['imatge'] ?? '') ?>"
                            class="w-full rounded-lg border border-field-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted focus:border-colorPrimary focus:outline-none">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-line">
            <a href="?action=admin&admin_page=products"
                class="rounded-lg border border-field-line bg-white px-5 py-2.5 text-sm font-medium text-ink transition-colors hover:bg-panel">Cancel·lar</a>
            <button type="submit"
                class="rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">Guardar</button>
        </div>
    </form>
</div>
<?php
$adminContent = ob_get_clean();
require __DIR__ . '/AdminLayout.php';
