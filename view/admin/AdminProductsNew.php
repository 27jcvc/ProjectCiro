<?php
/**
 * Admin Products New - Nueva joya
 */
require_once __DIR__ . '/AdminLayout.php';

$currentPage = 'products';
?>
<?php $adminContent = <<<'HTML'
<main class="flex flex-1 flex-col gap-6 px-5 py-7 md:px-8">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
      <h1 class="text-[26px] font-medium italic leading-tight">Nueva joya</h1>
      <p class="text-sm text-muted">Añade una joya a la base de datos</p>
    </div>
  </div>
  <form action="index.php?action=admin&admin_page=products" class="flex flex-1 flex-col rounded-xl border border-card-line bg-white shadow-card p-6">
    <div class="grid flex-1 gap-8 lg:grid-cols-[300px_1fr]">
      <div>
        <label class="flex aspect-square cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-colorPrimary/70 bg-panel text-center transition-colors hover:bg-thumb">
          <input type="file" accept="image/png,image/jpeg" class="sr-only">
          <span class="flex size-10 items-center justify-center rounded-full bg-colorPrimary text-xl text-white">+</span>
          <span class="text-xs font-semibold text-colorPrimary">Haz clic para añadir una imagen</span>
          <span class="text-[10.5px] text-label">PNG o JPG · máx. 5 MB</span></label>
        <p class="mt-5 text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Imágenes (2 de 6)</p>
        <div class="mt-2 flex gap-3">
          <span class="relative block h-[66px] w-[66px] rounded-lg border border-card-line bg-panel"><span class="absolute right-1.5 top-1.5 flex size-4 items-center justify-center rounded-full bg-colorPrimary text-[9px] text-white"><i class="fa-solid fa-xmark"></i></span></span>
          <span class="relative block h-[66px] w-[66px] rounded-lg border border-card-line bg-panel"><span class="absolute right-1.5 top-1.5 flex size-4 items-center justify-center rounded-full bg-colorPrimary text-[9px] text-white"><i class="fa-solid fa-xmark"></i></span></span>
          <button type="button" class="flex h-[66px] w-[66px] items-center justify-center rounded-lg border border-dashed border-colorPrimary/70 text-colorPrimary">+</button></div>
        <p class="mt-5 text-[11px] leading-snug text-label">Puedes añadir hasta 6 imágenes.<br>La primera será la principal.</p>
      </div>
      <div class="flex flex-col gap-4">
        <label class="flex flex-col gap-1.5"><span class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Nombre</span><input type="text" class="h-11 w-full rounded-lg border border-field-line bg-white px-4 text-sm text-ink placeholder:text-label focus:border-colorPrimary focus:outline-none"></label><label class="flex flex-col gap-1.5"><span class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Categoría</span><input type="text" class="h-11 w-full rounded-lg border border-field-line bg-white px-4 text-sm text-ink placeholder:text-label focus:border-colorPrimary focus:outline-none"></label><label class="flex flex-col gap-1.5"><span class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Precio (€)</span><input type="text" class="h-11 w-full rounded-lg border border-field-line bg-white px-4 text-sm text-ink placeholder:text-label focus:border-colorPrimary focus:outline-none"></label><label class="flex flex-col gap-1.5"><span class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Stock</span><input type="text" class="h-11 w-full rounded-lg border border-field-line bg-white px-4 text-sm text-ink placeholder:text-label focus:border-colorPrimary focus:outline-none"></label><label class="flex flex-col gap-1.5"><span class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Descripción</span><textarea rows="4" class="min-h-[110px] w-full rounded-lg border border-field-line bg-white p-4 text-sm focus:border-colorPrimary focus:outline-none"></textarea></label>
        <div><p class="text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Diámetros disponibles (solo anillos)</p><div class="mt-2 flex flex-wrap gap-2.5"><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" >
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">15,9 mm</span></label><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" checked>
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">16,6 mm</span></label><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" checked>
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">17,2 mm</span></label><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" checked>
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">17,8 mm</span></label><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" checked>
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">18,5 mm</span></label><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" >
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">19,1 mm</span></label><label class="cursor-pointer"><input type="checkbox" class="peer sr-only" >
        <span class="block rounded-md border border-field-line bg-white px-3.5 py-2 text-xs text-ink transition-colors peer-checked:border-colorPrimary peer-checked:bg-colorPrimary peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40">19,7 mm</span></label></div></div>
      </div>
    </div>
    <div class="mt-8 flex justify-end gap-3"><a href="index.php?action=admin&admin_page=products" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-6 py-3">Cancelar</a>
    <button type="submit" class="rounded-lg bg-colorPrimary px-6 py-3 text-[13px] font-medium text-white transition-colors hover:bg-colorPrimary-hover">Guardar joya</button></div>
  </form>
</main>
HTML;
require __DIR__ . '/AdminLayout.php';