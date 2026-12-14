<?php
$currentPage = 'products';
$adminPageTitle = 'Joyas';
$adminPageSubtitle = 'Catálogo';
ob_start();
?>
<form method="post" action="index.php?action=admin&admin_page=products&admin_action=delete" class="space-y-6">
    <h2>¿Eliminar «<?= htmlspecialchars($product['titol']) ?>» del catálogo?</h2>
    <input type="hidden" name="id" value="<?= $productId ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
    <a href="?action=admin&admin_page=products">Cancelar</a>
    <button class="rounded-lg bg-colorPrimary text-white px-4 py-2">Confirmar eliminación</button>
</form>
<?php
$adminContent = ob_get_clean();
require __DIR__ . '/AdminLayout.php';
