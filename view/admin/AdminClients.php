<?php
/**
 * Admin Clients - Gestió de clients
 */
require_once __DIR__ . '/AdminLayout.php';

$currentPage = 'clients';
?>
<?php $adminContent = <<<'HTML'
<main class="flex flex-1 flex-col gap-6 px-5 py-7 md:px-8">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div class="flex flex-col gap-1">
      <h1 class="text-[26px] font-medium italic leading-tight">Clientes</h1>
      <p class="text-sm text-muted">Consulta los clientes registrados</p>
    </div>
  </div>
  <section class="rounded-xl border border-card-line bg-white shadow-card min-h-[460px] p-3.5">
    <div class="overflow-x-auto"><table class="w-full min-w-[900px] border-collapse"><thead class="bg-thead"><tr><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Cliente</th><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Email</th><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Teléfono</th><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Pedidos</th><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Registro</th><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Total gastado</th><th class="first:rounded-l-md last:rounded-r-md px-3 py-2 text-left text-[10.5px] font-medium uppercase tracking-[.6px] text-label">Acciones</th></tr></thead><tbody class="divide-y divide-line"><tr><td class="px-3 py-[17px] text-[13px] font-medium">Lucía Martín</td><td class="px-3 text-[13px] text-muted">lucia@mail.com</td>
    <td class="px-3 text-[13px] text-muted">+34 600 111 222</td><td class="px-3 text-[13px] text-muted">4</td><td class="px-3 text-[13px] text-muted">12 mar 2026</td>
    <td class="px-3 text-[13px] text-muted">1.340,00 €</td>
    <td class="px-3"><div class="flex gap-2"><a href="index.php?action=admin&admin_page=clients&action=edit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-5">Editar</a><a href="index.php?action=admin&admin_page=clients&action=delete" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel px-5">Eliminar</a></div></td></tr><tr><td class="px-3 py-[17px] text-[13px] font-medium">Carlos Ruiz</td><td class="px-3 text-[13px] text-muted">carlos@mail.com</td>
    <td class="px-3 text-[13px] text-muted">+34 611 333 444</td><td class="px-3 text-[13px] text-muted">1</td><td class="px-3 text-[13px] text-muted">28 may 2026</td>
    <td class="px-3 text-[13px] text-muted">280,00 €</td>
    <td class="px-3"><div class="flex gap-2"><a href="index.php?action=admin&admin_page=clients&action=edit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-5">Editar</a><a href="index.php?action=admin&admin_page=clients&action=delete" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel px-5">Eliminar</a></div></td></tr><tr><td class="px-3 py-[17px] text-[13px] font-medium">Ana Soler</td><td class="px-3 text-[13px] text-muted">ana@mail.com</td>
    <td class="px-3 text-[13px] text-muted">+34 622 555 666</td><td class="px-3 text-[13px] text-muted">7</td><td class="px-3 text-[13px] text-muted">02 ene 2026</td>
    <td class="px-3 text-[13px] text-muted">2.910,00 €</td>
    <td class="px-3"><div class="flex gap-2"><a href="index.php?action=admin&admin_page=clients&action=edit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-5">Editar</a><a href="index.php?action=admin&admin_page=clients&action=delete" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel px-5">Eliminar</a></div></td></tr><tr><td class="px-3 py-[17px] text-[13px] font-medium">Marc Puig</td><td class="px-3 text-[13px] text-muted">marc@mail.com</td>
    <td class="px-3 text-[13px] text-muted">+34 633 777 888</td><td class="px-3 text-[13px] text-muted">2</td><td class="px-3 text-[13px] text-muted">19 sep 2026</td>
    <td class="px-3 text-[13px] text-muted">515,00 €</td>
    <td class="px-3"><div class="flex gap-2"><a href="index.php?action=admin&admin_page=clients&action=edit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-5">Editar</a><a href="index.php?action=admin&admin_page=clients&action=delete" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel px-5">Eliminar</a></div></td></tr><tr><td class="px-3 py-[17px] text-[13px] font-medium">Elena Vidal</td><td class="px-3 text-[13px] text-muted">elena@mail.com</td>
    <td class="px-3 text-[13px] text-muted">+34 644 999 000</td><td class="px-3 text-[13px] text-muted">3</td><td class="px-3 text-[13px] text-muted">07 nov 2026</td>
    <td class="px-3 text-[13px] text-muted">870,00 €</td>
    <td class="px-3"><div class="flex gap-2"><a href="index.php?action=admin&admin_page=clients&action=edit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-5">Editar</a><a href="index.php?action=admin&admin_page=clients&action=delete" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel px-5">Eliminar</a></div></td></tr><tr><td class="px-3 py-[17px] text-[13px] font-medium">Jordi Camps</td><td class="px-3 text-[13px] text-muted">jordi@mail.com</td>
    <td class="px-3 text-[13px] text-muted">+34 655 123 456</td><td class="px-3 text-[13px] text-muted">1</td><td class="px-3 text-[13px] text-muted">01 dic 2026</td>
    <td class="px-3 text-[13px] text-muted">65,00 €</td>
    <td class="px-3"><div class="flex gap-2"><a href="index.php?action=admin&admin_page=clients&action=edit" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-ink transition-colors hover:bg-panel px-5">Editar</a><a href="index.php?action=admin&admin_page=clients&action=delete" class="inline-flex items-center justify-center gap-2 rounded-lg border border-field-line bg-white px-4 py-2 text-[13px] text-colorPrimary transition-colors hover:bg-panel px-5">Eliminar</a></div></td></tr></tbody></table></div>
  </section>
</main>
HTML;
require __DIR__ . '/AdminLayout.php';