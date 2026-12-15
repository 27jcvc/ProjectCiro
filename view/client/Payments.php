<?php
// Monta la sección de métodos de pago. ClientPayments contiene la presentación y los formularios de este apartado.
/**
 * Client Payments - Mètodes de pagament
 */
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
// require_once evita repetir la carga.
require_once __DIR__ . '/ClientLayout.php';

$userName = htmlspecialchars($viewer['name'] ?? 'Usuari');
// substr toma los dos primeros bytes y strtoupper convierte las letras ASCII a mayúsculas. Por
// ejemplo, Julia da JU.
$userInitials = strtoupper(substr($viewer['name'] ?? 'U', 0, 2));
$currentPage = 'payments';
?>
<?php $clientContent = <<<'HTML'
<div class="flex flex-wrap items-start justify-between gap-4">
  <div><h1 class="text-[28px] font-medium italic leading-tight">Mètodes de pagament</h1><p class="mt-1 text-[13px] text-muted">Gestiona les teves targetes i formes de pagament</p></div>
  <a href="#" class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover !rounded-lg !px-6 !py-2.5 !text-[13px]"><span class="text-base leading-none">+</span> Afegir mètode</a>
</div>
<section class="rounded-xl border border-card-line bg-white shadow-card !rounded-2xl px-5">
  <ul class="divide-y divide-line">
    <li class="flex flex-wrap items-center gap-4 py-5"><span class="flex h-[46px] w-[70px] items-center justify-center rounded-lg bg-thumb text-[11px] font-bold text-colorPrimary">VISA</span>
    <div class="min-w-[220px]"><p class="text-[13px] font-medium">Visa •••• 4417</p><p class="mt-0.5 text-[11px] text-muted">Caduca 08/28 · Lucía Martín</p></div><span class="rounded-full bg-[#ece7de] px-3 py-1 text-[10px] font-medium text-colorPrimary">Principal</span>
    <div class="ml-auto flex gap-2"><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel !px-5 !py-1.5 !text-xs">Editar</a><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel !px-4 !py-1.5 !text-xs">Eliminar</a></div></li>
    <li class="flex flex-wrap items-center gap-4 py-5"><span class="flex h-[46px] w-[70px] items-center justify-center rounded-lg bg-thumb text-[11px] font-bold text-colorPrimary">MC</span>
    <div class="min-w-[220px]"><p class="text-[13px] font-medium">Mastercard •••• 2096</p><p class="mt-0.5 text-[11px] text-muted">Caduca 03/27 · Lucía Martín</p></div>
    <div class="ml-auto flex gap-2"><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel !px-5 !py-1.5 !text-xs">Editar</a><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel !px-4 !py-1.5 !text-xs">Eliminar</a></div></li>
    <li class="flex flex-wrap items-center gap-4 py-5"><span class="flex h-[46px] w-[70px] items-center justify-center rounded-lg bg-thumb text-[11px] font-bold text-colorPrimary">PP</span>
    <div class="min-w-[220px]"><p class="text-[13px] font-medium">PayPal</p><p class="mt-0.5 text-[11px] text-muted">lucia.martin@mail.com</p></div>
    <div class="ml-auto flex gap-2"><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel !px-5 !py-1.5 !text-xs">Editar</a><a href="#" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel !px-4 !py-1.5 !text-xs">Eliminar</a></div></li>
  </ul>
</section>
<a href="#" class="flex h-[58px] items-center justify-center rounded-xl border-2 border-dashed border-white text-xs font-medium text-colorPrimary transition-colors hover:bg-white/40">+&nbsp; Afegir mètode de pagament</a>
<p class="text-[11px] text-label">Pagaments segurs i xifrats. Mai mostrem les dades completes de la targeta.</p>
HTML;
// Carga la estructura compartida del panel de cliente para reutilizar su navegación y presentación.
require __DIR__ . '/ClientLayout.php';
