<?php
/**
 * Admin Orders - Gestió de pedidos
 */
require_once __DIR__ . '/AdminLayout.php';

$currentPage = 'orders';
?>
<?php $adminContent = <<<'HTML'
<main class="flex flex-1 flex-col gap-6 px-5 py-7 md:px-8">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
      <h1 class="text-[26px] font-medium italic leading-tight">Gestión de pedidos</h1>
      <p class="text-sm text-muted">Resumen de actividad de la tienda</p>
    </div>
    <a href="#" class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover">+ Nuevo pedido</a>
  </div>
  <section class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4" aria-label="Métricas">
    <article class="flex h-32 flex-col gap-5 rounded-xl border border-card-line bg-white shadow-card p-6"><p class="text-[13px] text-muted">Pedidos hoy</p><div class="flex items-center justify-between"><p class="text-[22px] font-semibold">18</p><span class="rounded-full bg-[#f0ede6] px-2 py-[3px] text-[11px] font-medium text-muted">+12%</span></div></article>
    <article class="flex h-32 flex-col gap-5 rounded-xl border border-card-line bg-white shadow-card p-6"><p class="text-[13px] text-muted">Ingresos del mes</p><div class="flex items-center justify-between"><p class="text-[22px] font-semibold">24.870 €</p><span class="rounded-full bg-[#f0ede6] px-2 py-[3px] text-[11px] font-medium text-muted">+5,4%</span></div></article>
    <article class="flex h-32 flex-col gap-5 rounded-lg border border-colorPrimary bg-colorPrimary p-6 shadow-[0_4px_4px_rgb(0_0_0/.2)]"><p class="text-[13px] text-colorFons">Pendientes de envío</p><p class="text-[22px] font-semibold text-white">7</p></article>
    <article class="flex h-32 flex-col gap-5 rounded-xl border border-card-line bg-white shadow-card p-6"><p class="text-[13px] text-muted">Ticket medio</p><div class="flex items-center justify-between"><p class="text-[22px] font-semibold">412 €</p><span class="rounded-full bg-[#f0ede6] px-2 py-[3px] text-[11px] font-medium text-muted">+2,1%</span></div></article>
  </section>
  <div class="flex flex-col gap-6 xl:flex-row">
    <section class="min-w-0 flex-1 rounded-xl border border-card-line bg-white shadow-card p-6">
      <div class="mb-2 flex items-center justify-between"><h2 class="text-base font-semibold">Pedidos recientes</h2><a href="#" class="text-[13px] font-medium text-colorPrimary hover:underline">Ver todos →</a></div>
      <div class="overflow-x-auto"><table class="w-full min-w-[620px] border-collapse"><thead class="bg-thead"><tr><th class="first:rounded-l-md last:rounded-r-md py-2 pl-0 pr-3 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label first:pl-3">Pedido</th><th class="first:rounded-l-md last:rounded-r-md py-2 pl-0 pr-3 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label first:pl-3">Cliente</th><th class="first:rounded-l-md last:rounded-r-md py-2 pl-0 pr-3 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label first:pl-3">Fecha</th><th class="first:rounded-l-md last:rounded-r-md py-2 pl-0 pr-3 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label first:pl-3">Total</th><th class="first:rounded-l-md last:rounded-r-md py-2 pl-0 pr-3 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label first:pl-3">Estado</th></tr></thead><tbody class="divide-y divide-line [&>tr>td:first-child]:pl-3"><tr><td class="py-3.5 pr-3 text-[13px] font-medium">#ORD-1042</td><td class="py-3.5 pr-3 text-[13px] text-muted">Lucía Martín</td>
      <td class="py-3.5 pr-3 text-[13px] text-muted">28 nov 2026</td><td class="py-3.5 pr-3 text-[13px] font-medium">1.250,00 €</td><td class="py-3.5"><span class="inline-flex rounded-full px-3 py-[5px] text-xs font-medium bg-chip-sent-bg text-chip-sent">Enviado</span></td></tr><tr><td class="py-3.5 pr-3 text-[13px] font-medium">#ORD-1041</td><td class="py-3.5 pr-3 text-[13px] text-muted">Marc Puig</td>
      <td class="py-3.5 pr-3 text-[13px] text-muted">28 nov 2026</td><td class="py-3.5 pr-3 text-[13px] font-medium">450,00 €</td><td class="py-3.5"><span class="inline-flex rounded-full px-3 py-[5px] text-xs font-medium bg-chip-pend-bg text-chip-pend">Pendiente</span></td></tr><tr><td class="py-3.5 pr-3 text-[13px] font-medium">#ORD-1040</td><td class="py-3.5 pr-3 text-[13px] text-muted">Ana Ruiz</td>
      <td class="py-3.5 pr-3 text-[13px] text-muted">27 nov 2026</td><td class="py-3.5 pr-3 text-[13px] font-medium">580,00 €</td><td class="py-3.5"><span class="inline-flex rounded-full px-3 py-[5px] text-xs font-medium bg-chip-ok-bg text-chip-ok">Entregado</span></td></tr><tr><td class="py-3.5 pr-3 text-[13px] font-medium">#ORD-1039</td><td class="py-3.5 pr-3 text-[13px] text-muted">Jordi Serra</td>
      <td class="py-3.5 pr-3 text-[13px] text-muted">27 nov 2026</td><td class="py-3.5 pr-3 text-[13px] font-medium">120,00 €</td><td class="py-3.5"><span class="inline-flex rounded-full px-3 py-[5px] text-xs font-medium bg-chip-ok-bg text-chip-ok">Entregado</span></td></tr><tr><td class="py-3.5 pr-3 text-[13px] font-medium">#ORD-1038</td><td class="py-3.5 pr-3 text-[13px] text-muted">Sofía Navarro</td>
      <td class="py-3.5 pr-3 text-[13px] text-muted">26 nov 2026</td><td class="py-3.5 pr-3 text-[13px] font-medium">290,00 €</td><td class="py-3.5"><span class="inline-flex rounded-full px-3 py-[5px] text-xs font-medium bg-chip-off-bg text-muted">Cancelado</span></td></tr><tr><td class="py-3.5 pr-3 text-[13px] font-medium">#ORD-1037</td><td class="py-3.5 pr-3 text-[13px] text-muted">Pere Vidal</td>
      <td class="py-3.5 pr-3 text-[13px] text-muted">26 nov 2026</td><td class="py-3.5 pr-3 text-[13px] font-medium">323,00 €</td><td class="py-3.5"><span class="inline-flex rounded-full px-3 py-[5px] text-xs font-medium bg-chip-sent-bg text-chip-sent">Enviado</span></td></tr></tbody></table></div>
    </section>
    <aside class="flex w-full flex-col gap-4 rounded-xl border border-card-line bg-white shadow-card p-6 xl:w-80">
      <h2 class="text-base font-semibold">Roles y accesos</h2>
      <div class="flex justify-between text-[13px]"><span class="text-muted">Administradores</span><b class="font-semibold">2</b></div><hr class="border-line">
      <div class="flex justify-between text-[13px]"><span class="text-muted">Clientes</span><b class="font-semibold">148</b></div><hr class="border-line">
      <div class="flex justify-between text-[13px]"><span class="text-muted">Invitados</span><b class="font-semibold">Sesión</b></div>
      <a href="#" class="mt-auto inline-flex items-center justify-center gap-2 rounded-[10px] border border-colorPrimary px-5 py-3 text-sm font-medium text-colorPrimary transition-colors hover:bg-colorPrimary hover:text-white w-full py-[13px]">Gestionar permisos</a>
    </aside>
  </div>
</main>
HTML;
require __DIR__ . '/AdminLayout.php';