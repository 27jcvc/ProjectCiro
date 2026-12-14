<?php
/**
 * Admin Products Detail - Detalle de producto
 */
require_once __DIR__ . '/AdminLayout.php';

$currentPage = 'products';
?>
<?php $adminContent = <<<'HTML'
<main class="flex flex-1 flex-col gap-6 px-5 py-7 md:px-8">
  <div class="flex flex-wrap items-end justify-between gap-4">
    <div><a href="index.php?action=admin&admin_page=products" class="text-xs text-colorPrimary hover:underline">← Volver a joyas</a>
    <h1 class="mt-1 text-[26px] font-medium italic leading-tight">Anillo solitario oro 18k</h1><p class="mt-1 text-xs text-muted">Ref. JOY-0001</p></div>
    <div class="flex gap-3"><a href="index.php?action=admin&admin_page=products&action=edit" class="inline-flex items-center rounded-lg bg-white px-8 py-3 text-[13px] font-medium hover:bg-panel">Editar</a>
    <a href="index.php?action=admin&admin_page=products&action=delete" class="inline-flex items-center rounded-lg bg-colorPrimary px-6 py-3 text-[13px] font-medium text-white hover:bg-colorPrimary-hover">Eliminar joya</a></div>
  </div>
  <div class="grid flex-1 gap-5 xl:grid-cols-[1fr_minmax(0,500px)]">
    <section class="rounded-xl border border-card-line bg-white shadow-card p-3.5">
      <div class="flex aspect-[1.35] max-h-[430px] w-full items-center justify-center rounded-xl border border-sand bg-panel text-xs text-muted">Imagen principal</div>
      <div class="mt-3.5 grid grid-cols-4 gap-3">
        <span class="aspect-[1.2] rounded-lg border border-sand bg-panel"></span><span class="aspect-[1.2] rounded-lg border border-sand bg-panel"></span><span class="aspect-[1.2] rounded-lg border border-sand bg-panel"></span>
        <button type="button" class="flex aspect-[1.2] flex-col items-center justify-center rounded-lg border-2 border-dashed border-colorPrimary/70 text-colorPrimary"><span class="text-xl leading-none">+</span><span class="mt-1 text-[10px]">Añadir</span></button></div>
    </section>
    <section class="flex flex-col rounded-xl border border-card-line bg-white shadow-card p-6">
      <h2 class="text-sm font-semibold">Información</h2>
      <div class="mt-3"><div class="flex items-center border-b border-line py-3.5"><span class="w-[134px] shrink-0 text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Categoría</span><span class="text-[13px] font-medium">Anillos</span></div><div class="flex items-center border-b border-line py-3.5"><span class="w-[134px] shrink-0 text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Material</span><span class="text-[13px] font-medium">Oro 18k</span></div><div class="flex items-center border-b border-line py-3.5"><span class="w-[134px] shrink-0 text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Piedra</span><span class="text-[13px] font-medium">Diamante 0,5 ct</span></div><div class="flex items-center border-b border-line py-3.5"><span class="w-[134px] shrink-0 text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Precio</span><span class="text-[13px] font-medium">450,00 €</span></div><div class="flex items-center border-b border-line py-3.5"><span class="w-[134px] shrink-0 text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Stock</span><span class="text-[13px] font-medium">12 unidades</span></div><div class="flex items-center border-b border-line py-3.5"><span class="w-[134px] shrink-0 text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Fecha de alta</span><span class="text-[13px] font-medium">12 nov 2026</span></div></div>
      <div class="mt-5"><p class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label !text-[10px]">Descripción</p>
      <p class="mt-2 max-w-[260px] text-xs leading-relaxed text-ink">Anillo solitario en oro amarillo de 18k con diamante central engastado en garras.</      </div>
      <div class="mt-auto border-t border-line pt-5">
        <div class="flex items-center justify-between"><span class="text-xs text-muted">Estado</span><span class="rounded-full bg-[#E9E2D8] px-3 py-1 text-[11px] font-medium text-colorPrimary">Disponible</span></div>
        <div class="mt-4 flex items-center justify-between"><span class="text-[13px] font-medium">Visible para los usuarios</span><label class="inline-flex cursor-pointer items-center gap-2 text-xs text-ink ">
        <input type="checkbox" class="peer sr-only" checked data-switch data-on="" data-off="">
        <span class="relative h-[18px] w-[34px] shrink-0 rounded-full bg-[#bdb2a8] transition-colors after:absolute after:left-[2px] after:top-[2px] after:size-[14px] after:rounded-full after:bg-white after:transition-transform peer-checked:bg-colorPrimary peer-checked:after:translate-x-4 peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40"></span>
        <span data-switch-label></span></label></div>
        <p class="mt-1 text-[11px] text-label">Si la desactivas, no aparecerá en la tienda.</p></div>
    </section>
  </div>
</main>
HTML;
require __DIR__ . '/AdminLayout.php';