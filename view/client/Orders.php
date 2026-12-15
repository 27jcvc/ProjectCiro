<?php
// Entrada del historial de compras. ClientOrders presenta los pedidos dentro de la estructura común de la cuenta.
/**
 * Client Orders - Gestió de comandes
 */
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
// require_once evita repetir la carga.
require_once __DIR__ . '/ClientLayout.php';

$userName = htmlspecialchars($viewer['name'] ?? 'Usuari');
// substr toma los dos primeros bytes y strtoupper convierte las letras ASCII a mayúsculas. Por
// ejemplo, Julia da JU.
$userInitials = strtoupper(substr($viewer['name'] ?? 'U', 0, 2));
$currentPage = 'orders';
?>
<?php $clientContent = <<<'HTML'
<div class="flex flex-wrap items-start justify-between gap-4">
  <div><h1 class="text-[28px] font-medium italic leading-tight">Les meves comandes</h1><p class="mt-1 text-[13px] text-muted">Consulta l'estat de les teves comandes i gestiona el teu compte</p></div>
  <a href="index.php?action=client&client_page=shop" class="inline-flex items-center rounded-lg bg-colorPrimary text-white px-4 py-2.5 text-[13px] font-medium hover:bg-colorPrimary-hover">Tornar a la botiga</a>
</div>
<div class="grid gap-4 sm:grid-cols-3">
  <article class="flex h-[128px] flex-col gap-5 rounded-xl border border-card-line bg-white shadow-card p-6"><p class="text-xs text-muted">Comandes totals</p><div class="flex items-center justify-between"><p class="text-[26px] font-semibold">12</p><span class="rounded-full bg-[#f0ede6] px-2 py-[3px] text-[10px] text-muted">+2 aquest mes</span></div></article>
  <article class="flex h-[128px] flex-col gap-5 rounded-xl bg-colorPrimary p-6 text-white shadow-card"><p class="text-xs text-colorFons">En curs</p><p class="text-[26px] font-semibold">1</p></article>
  <article class="flex h-[128px] flex-col gap-5 rounded-xl border border-card-line bg-white shadow-card p-6"><p class="text-xs text-muted">Despesa acumulada</p><div class="flex items-center justify-between"><p class="text-[26px] font-semibold">2.240 €</p><span class="rounded-full bg-[#f0ede6] px-2 py-[3px] text-[10px] text-muted">−8%</span></div></article>
</div>
<div class="flex flex-wrap items-center justify-between gap-3">
  <label class="flex h-10 w-full max-w-[220px] items-center gap-2 rounded-full bg-white px-4 text-xs text-label"><i class="fa-solid fa-magnifying-glass text-[10px]"></i><span class="sr-only">Cerca</span><input type="search" placeholder="Cerca a les meves comandes…" class="w-full bg-transparent placeholder:text-label focus:outline-none"></label>
  <div class="flex flex-wrap gap-2"><button type="button" class="inline-flex items-center gap-1.5 rounded-full bg-colorPrimary px-4 py-1.5 text-xs text-white"><i class="fa-solid fa-check text-[9px]"></i> Totes</button><button type="button" class="rounded-full border border-card-line bg-white px-4 py-1.5 text-xs text-colorPrimary hover:bg-panel">Enviada</button><button type="button" class="rounded-full border border-card-line bg-white px-4 py-1.5 text-xs text-colorPrimary hover:bg-panel">Lliurada</button><button type="button" class="rounded-full border border-card-line bg-white px-4 py-1.5 text-xs text-colorPrimary hover:bg-panel">Cancel·lada</button></div>
</div>
<section class="rounded-xl border border-card-line bg-white shadow-card !rounded-2xl p-5">
  <div class="mb-2 flex items-center justify-between"><h2 class="text-sm font-semibold">Últimes comandes</h2><a href="#" class="text-xs font-medium text-colorPrimary hover:underline">Veure-ho tot →</a></div>
  <div class="overflow-x-auto"><table class="w-full min-w-[640px] border-collapse"><thead class="bg-thead"><tr><th class="first:rounded-l-md last:rounded-r-md first:pl-3 py-1.5 pr-3 text-left text-[9.5px] font-medium uppercase tracking-[.6px] text-label">Comanda</th><th class="first:rounded-l-md last:rounded-r-md first:pl-3 py-1.5 pr-3 text-left text-[9.5px] font-medium uppercase tracking-[.6px] text-label">Articles</th><th class="first:rounded-l-md last:rounded-r-md first:pl-3 py-1.5 pr-3 text-left text-[9.5px] font-medium uppercase tracking-[.6px] text-label">Data</th><th class="first:rounded-l-md last:rounded-r-md first:pl-3 py-1.5 pr-3 text-left text-[9.5px] font-medium uppercase tracking-[.6px] text-label">Total</th><th class="first:rounded-l-md last:rounded-r-md first:pl-3 py-1.5 pr-3 text-left text-[9.5px] font-medium uppercase tracking-[.6px] text-label">Estat</th></tr></thead><tbody class="divide-y divide-line"><tr><td class="py-5 pl-3 pr-3 text-[13px] font-medium text-colorPrimary">#ORD-1042</td>
  <td class="pr-3"><div class="flex items-center gap-3"><span class="size-[26px] shrink-0 rounded-md bg-thumb"></span><span class="text-xs text-muted">Anillo Compromiso Gold Royale</span></div></td>
  <td class="pr-3 text-xs text-muted">28 nov 2026</td><td class="pr-3 text-xs font-semibold">1.250,00 €</td><td><span class="inline-flex rounded-full px-3 py-[5px] text-[11px] font-medium bg-chip-sent-bg text-chip-sent">Enviada</span></td></tr><tr><td class="py-5 pl-3 pr-3 text-[13px] font-medium text-colorPrimary">#ORD-1029</td>
  <td class="pr-3"><div class="flex items-center gap-3"><span class="size-[26px] shrink-0 rounded-md bg-thumb"></span><span class="text-xs text-muted">Gargantilla Perlas Cultivadas</span></div></td>
  <td class="pr-3 text-xs text-muted">14 nov 2026</td><td class="pr-3 text-xs font-semibold">580,00 €</td><td><span class="inline-flex rounded-full px-3 py-[5px] text-[11px] font-medium bg-chip-ok-bg text-chip-ok">Lliurada</span></td></tr><tr><td class="py-5 pl-3 pr-3 text-[13px] font-medium text-colorPrimary">#ORD-1017</td>
  <td class="pr-3"><div class="flex items-center gap-3"><span class="size-[26px] shrink-0 rounded-md bg-thumb"></span><span class="text-xs text-muted">Pendientes Hoop Silver Classic</span></div></td>
  <td class="pr-3 text-xs text-muted">02 nov 2026</td><td class="pr-3 text-xs font-semibold">120,00 €</td><td><span class="inline-flex rounded-full px-3 py-[5px] text-[11px] font-medium bg-chip-ok-bg text-chip-ok">Lliurada</span></td></tr><tr><td class="py-5 pl-3 pr-3 text-[13px] font-medium text-colorPrimary">#ORD-1008</td>
  <td class="pr-3"><div class="flex items-center gap-3"><span class="size-[26px] shrink-0 rounded-md bg-thumb"></span><span class="text-xs text-muted">Pulsera Rígida Titanio Black</span></div></td>
  <td class="pr-3 text-xs text-muted">21 oct 2026</td><td class="pr-3 text-xs font-semibold">290,00 €</td><td><span class="inline-flex rounded-full px-3 py-[5px] text-[11px] font-medium bg-chip-off-bg text-muted">Cancel·lada</span></td></tr></tbody></table></div>
  <div class="mt-4 flex flex-wrap items-center justify-between gap-3"><p class="text-[11px] text-label">Mostrant 4 de 12 comandes</p>
  <div class="flex items-center gap-2"><a href="#" class="inline-flex items-center gap-2 rounded-md border border-colorPrimary px-3.5 py-1.5 text-sm text-colorPrimary"><i class="fa-solid fa-arrow-left text-xs"></i> Anterior</a><a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white">1</a><a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white">2</a><a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white">3</a><a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white">…</a><a href="#" class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-3.5 py-1.5 text-sm text-white">Següent <i class="fa-solid fa-arrow-right text-xs"></i></a></div></div>
</section>
<div class="grid gap-4 sm:grid-cols-2">
  <section class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-4"><p class="text-[9.5px] uppercase tracking-wide text-label">Adreça d'enviament</p><p class="mt-2 text-[13px] font-medium">Calle Mayor 12, 2º 1ª</p><p class="mt-1 text-xs text-muted">08001 Barcelona, Espanya</p><a href="index.php?action=client&client_page=addresses" class="mt-1 inline-block text-xs font-medium text-colorPrimary hover:underline">Canviar</a></section>
  <section class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-4"><p class="text-[9.5px] uppercase tracking-wide text-label">Mètode de pagament</p><p class="mt-2 text-[13px] font-medium">Visa •••• 4417</p><p class="mt-1 text-xs text-muted">Caduca 08/28</p><a href="index.php?action=client&client_page=payments" class="mt-1 inline-block text-xs font-medium text-colorPrimary hover:underline">Canviar</a></section>
</div>
HTML;
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
require __DIR__ . '/ClientLayout.php';
