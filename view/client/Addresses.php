<?php
// Entrada de la sección de direcciones. ClientLayout aporta el marco común y ClientAddresses contiene el listado y los formularios.
/**
 * Client Addresses - Adreces d'enviament
 */
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
// require_once evita repetir la carga.
require_once __DIR__ . '/ClientLayout.php';

$userName = htmlspecialchars($viewer['name'] ?? 'Usuari');
// substr toma los dos primeros bytes y strtoupper convierte las letras ASCII a mayúsculas. Por
// ejemplo, Julia da JU.
$userInitials = strtoupper(substr($viewer['name'] ?? 'U', 0, 2));
$currentPage = 'addresses';
?>
<?php $clientContent = <<<'HTML'
<div class="flex flex-wrap items-start justify-between gap-4">
  <div><h1 class="text-[28px] font-medium italic leading-tight">Adreces d'enviament</h1><p class="mt-1 text-[13px] text-muted">Gestiona on vols rebre les teves comandes</p></div>
  <a href="#" class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover !rounded-lg !px-6 !py-2.5 !text-[13px]"><span class="text-base leading-none">+</span> Afegir adreça</a>
</div>
<div class="grid gap-4 md:grid-cols-2">
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-5"><div class="flex items-center justify-between"><h2 class="text-sm font-semibold">Casa</h2><span class="rounded-full bg-[#ece7de] px-3 py-1 text-[10px] font-medium text-colorPrimary">Principal</span></div>
  <p class="mt-4 text-[13px] font-medium">Lucía Martín</p><p class="mt-1 text-xs leading-relaxed text-muted">Calle Mayor 12, 2º 1ª<br>08001 Barcelona, Espanya<br>+34 600 111 222</p>
  <div class="mt-3 flex items-center gap-2 border-t border-line pt-3"><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel !px-5 !py-1.5 !text-xs">Editar</a><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel !px-4 !py-1.5 !text-xs">Eliminar</a></div></article>
  <article class="rounded-xl border border-card-line bg-white shadow-card !rounded-xl p-5"><div class="flex items-center justify-between"><h2 class="text-sm font-semibold">Feina</h2></div>
  <p class="mt-4 text-[13px] font-medium">Lucía Martín</p><p class="mt-1 text-xs leading-relaxed text-muted">Av. Diagonal 450, 5º<br>08006 Barcelona, Espanya<br>+34 600 111 222</p>
  <div class="mt-3 flex items-center gap-2 border-t border-line pt-3"><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel !px-5 !py-1.5 !text-xs">Editar</a><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel !px-4 !py-1.5 !text-xs">Eliminar</a><a href="#" class="ml-auto text-[11px] font-medium text-colorPrimary hover:underline">Fer principal</a></div></article>
  <a href="#" class="flex min-h-[135px] flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-white bg-colorFons text-colorPrimary transition-colors hover:bg-white/40"><span class="text-2xl leading-none">+</span><span class="text-xs font-medium">Afegir nova adreça</span></a>
</div>
HTML;
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
require __DIR__ . '/ClientLayout.php';
