<?php
/**
 * Admin Products Delete - Confirmar eliminar
 */
require_once __DIR__ . '/AdminLayout.php';

$currentPage = 'products';
?>
<?php $adminContent = <<<'HTML'
<main class="flex flex-1 flex-col gap-6 px-5 py-7 md:px-8">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
      <h1 class="text-[26px] font-medium italic leading-tight">Joyas</h1>
      <p class="text-sm text-muted">Gestiona el catálogo de joyas</p>
    </div>
    <a href="index.php?action=admin&admin_page=products&action=create" class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover px-6">+ Nueva joya</a>
  </div>
</main>
HTML;
require __DIR__ . '/AdminLayout.php';