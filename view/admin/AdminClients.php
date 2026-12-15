<?php
// Tabla de clientes del administrador. Esta plantilla presenta los datos preparados por ClientsController y el layout aporta la navegación.
$currentPage = 'clients';
$adminPageTitle = 'Clientes';
$adminPageSubtitle = 'Total · ' . $total;
// Guardamos temporalmente el HTML de esta sección. AdminLayout decidirá en qué parte de la
// página mostrarlo.
ob_start();
?>
<section class="rounded-xl border border-card-line bg-white shadow-card p-6">
    <form method="get" class="flex flex-wrap gap-3 mb-4">
        <input type="hidden" name="action" value="admin">
        <input type="hidden" name="admin_page" value="clients">
        <input class="rounded-lg border px-3 py-2" name="search" type="search" aria-label="Buscar" placeholder="Nombre o email" value="<?= htmlspecialchars($search) ?>">
        <button class="rounded-lg bg-colorPrimary text-white px-4 py-2">Buscar</button>
    </form>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-thead"><tr>
                <th scope="col" class="p-3">Cliente</th>
                <th scope="col" class="p-3">Email</th>
                <th scope="col" class="p-3">Registro</th>
            </tr></thead>
            <tbody>
            <?php foreach ($users as $row): ?>
                <tr class="border-b">
                    <td class="p-3"><?= htmlspecialchars((string) ($row['nom'] ?? '—')) ?></td>
                    <td class="p-3"><?= htmlspecialchars((string) ($row['email'] ?? '—')) ?></td>
                    <td class="p-3"><?= htmlspecialchars((string) ($row['created_at'] ?? '—')) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?>
                <tr><td class="p-3" colspan="3">Sin resultados</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php
// Dibuja los enlaces de página con los filtros y el total calculados para este listado.
require __DIR__ . '/AdminPagination.php';
// Recuperamos el HTML y cerramos el búfer. AdminLayout inserta esa cadena en su zona de
// contenido.
$adminContent = ob_get_clean();
// Coloca el contenido de esta sección en el marco común con el menú y la cabecera de
// administración.
require __DIR__ . '/AdminLayout.php';
