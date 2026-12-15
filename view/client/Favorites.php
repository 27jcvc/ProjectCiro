<?php
// Entrada del apartado de favoritos del panel. La presentación de las joyas se encuentra en ClientFavorites.php.
/**
 * Client Favorites - Llista de preferits
 */
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
// require_once evita repetir la carga.
require_once __DIR__ . '/ClientLayout.php';

$userName = htmlspecialchars($viewer['name'] ?? 'Usuari');
// substr toma los dos primeros bytes y strtoupper convierte las letras ASCII a mayúsculas. Por
// ejemplo, Julia da JU.
$userInitials = strtoupper(substr($viewer['name'] ?? 'U', 0, 2));
$currentPage = 'favorites';
?>
<?php $clientContent = <<<'HTML'
<div class="flex flex-wrap items-start justify-between gap-4">
  <div><h1 class="text-[28px] font-medium italic leading-tight">Llista de preferits</h1><p class="mt-1 text-[13px] text-muted">6 articles guardats</p></div>
  <a href="index.php?action=client&client_page=cart" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-2.5 text-xs font-medium shadow-card hover:bg-panel"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir-ho tot a la cistella</a>
</div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-2.5"><div class="relative h-[130px] rounded-lg bg-thumb"><button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits" class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-white text-xs text-colorPrimary"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button></div>
  <h2 class="mt-3 text-xs font-semibold">Anillo Solitario Diamond</h2><p class="mt-1 text-xs text-colorPrimary">450,00 €</p>
  <button type="button" data-add class="mt-3 flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir a la cistella</button></article>
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-2.5"><div class="relative h-[130px] rounded-lg bg-thumb"><button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits" class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-white text-xs text-colorPrimary"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button></div>
  <h2 class="mt-3 text-xs font-semibold">Pendientes Hoop Silver</h2><p class="mt-1 text-xs text-colorPrimary">120,00 €</p>
  <button type="button" data-add class="mt-3 flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir a la cistella</button></article>
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-2.5"><div class="relative h-[130px] rounded-lg bg-thumb"><button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits" class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-white text-xs text-colorPrimary"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button></div>
  <h2 class="mt-3 text-xs font-semibold">Pulsera Rígida Titanio</h2><p class="mt-1 text-xs text-colorPrimary">290,00 €</p>
  <button type="button" data-add class="mt-3 flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir a la cistella</button></article>
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-2.5"><div class="relative h-[130px] rounded-lg bg-thumb"><button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits" class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-white text-xs text-colorPrimary"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button></div>
  <h2 class="mt-3 text-xs font-semibold">Colgante Medalla Rose Gold</h2><p class="mt-1 text-xs text-colorPrimary">323,00 €</p>
  <button type="button" data-add class="mt-3 flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir a la cistella</button></article>
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-2.5"><div class="relative h-[130px] rounded-lg bg-thumb"><button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits" class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-white text-xs text-colorPrimary"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button></div>
  <h2 class="mt-3 text-xs font-semibold">Anillo Compromiso Gold</h2><p class="mt-1 text-xs text-colorPrimary">1.250,00 €</p>
  <button type="button" data-add class="mt-3 flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir a la cistella</button></article>
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-2.5"><div class="relative h-[130px] rounded-lg bg-thumb"><button type="button" data-fav aria-pressed="true" aria-label="Treure de preferits" class="absolute right-2 top-2 flex size-7 items-center justify-center rounded-full bg-white text-xs text-colorPrimary"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button></div>
  <h2 class="mt-3 text-xs font-semibold">Gargantilla Perlas Cultivadas</h2><p class="mt-1 text-xs text-colorPrimary">580,00 €</p>
  <button type="button" data-add class="mt-3 flex h-9 w-full items-center justify-center gap-2 rounded-lg bg-colorPrimary text-xs font-medium text-white transition-colors hover:bg-colorPrimary-hover"><span class="commerce-icon commerce-cart text-[10px]" aria-hidden="true"></span> Afegir a la cistella</button></article>
</div>
HTML;
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
require __DIR__ . '/ClientLayout.php';
