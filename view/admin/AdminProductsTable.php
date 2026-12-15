<?php
// Presentación en filas del mismo conjunto de joyas que usa AdminProductsGrid. Al cambiar una acción, revisa las dos presentaciones.
/**
 * Admin Products Table - Vista tabla detallada
 *
 * Reproduce el disseny de Figma "Admin - Joyas / Tabla" (node 34:230).
 */


$currentPage = 'products';
$viewMode = 'table';

// Capçalera de la pàgina (la renderitza AdminLayout)
$adminPageTitle = 'Joyas';
$adminPageSubtitle = 'Gestiona el catálogo de joyas';
$adminHeaderActions = '<div class="inline-flex overflow-hidden rounded-lg border border-field-line text-[13px] font-medium" role="group" aria-label="Vista">
    <a href="index.php?action=admin&admin_page=products&view=grid" class="px-4 py-2.5 bg-white text-ink hover:bg-panel">Cuadrícula</a>
    <a href="index.php?action=admin&admin_page=products&view=table" class="px-4 py-2.5 bg-colorPrimary text-white">Tabla</a>
  </div><a href="index.php?action=admin&admin_page=products&admin_action=create" class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-colorPrimary px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-colorPrimary-hover px-6">+ Nueva joya</a>';

// Guardamos temporalmente el HTML de esta sección. AdminLayout decidirá en qué parte de la
// página mostrarlo.
ob_start();
?>
<section class="min-h-[690px] rounded-xl border border-line bg-white px-[19px] pb-5 pt-[19px]" aria-label="Catálogo de joyas">
  <div class="overflow-x-auto">
    <table class="w-full min-w-[1064px] table-fixed border-collapse text-left">
      <colgroup>
        <col class="w-[80px]">
        <col class="w-[236px]">
        <col class="w-[140px]">
        <col class="w-[120px]">
        <col class="w-[140px]">
        <col class="w-[160px]">
        <col class="w-[188px]">
      </colgroup>
      <thead>
        <tr class="h-[29px] bg-[#f0ede6]">
          <th scope="col"
            class="rounded-l-md pl-4 text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Imagen</th>
          <th scope="col" class="text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Nombre</th>
          <th scope="col" class="text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Categoría</th>
          <th scope="col" class="text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Precio</th>
          <th scope="col" class="text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Stock</th>
          <th scope="col" class="text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Visible</th>
          <th scope="col" class="rounded-r-md text-[10.5px] font-medium uppercase leading-[13px] tracking-[0.6px] text-label">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($products)): ?>
          <tr>
            <td colspan="7" class="px-4 py-8 text-center text-muted">No hay productos.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($products as $index => $product): ?>
            <?php
              $id = (int)($product['id'] ?? 0);
              $name = htmlspecialchars($product['titol'] ?? '');
              $description = htmlspecialchars($product['cos'] ?? '');
              $price = number_format((float)($product['preu'] ?? 0), 2, ',', '.') . ' €';
              $image = htmlspecialchars($product['imatge'] ?? '');
              $available = !empty($product['disponible']);
              $stock = (int)($product['stock'] ?? 0);
              // Categoría simple basada en descripción o ID
              $category = 'Joya';
              // Buscamos la categoría en nombre y descripción sin distinguir mayúsculas ASCII. Usamos !==
              // false porque una coincidencia al inicio vale 0.
              if (stripos($description, 'anillo') !== false || stripos($name, 'anillo') !== false) $category = 'Anillos';
              elseif (stripos($description, 'collar') !== false || stripos($name, 'collar') !== false) $category = 'Collares';
              elseif (stripos($description, 'pendiente') !== false || stripos($name, 'pendiente') !== false) $category = 'Pendientes';
              elseif (stripos($description, 'pulsera') !== false || stripos($name, 'pulsera') !== false) $category = 'Pulseras';
              elseif (stripos($description, 'reloj') !== false || stripos($name, 'reloj') !== false) $category = 'Relojes';
            ?>
            <tr class="border-b border-line align-middle <?= $index === 0 ? 'h-20' : 'h-[72px]' ?>">
              <td class="pl-4">
                <?php if ($image): ?>
                  <img src="<?= $image ?>" alt="<?= htmlspecialchars($name) ?>" class="block size-12 rounded-lg border border-line object-cover">
                <?php else: ?>
                  <span class="block size-12 rounded-lg border border-line bg-[#f0ede6]"></span>
                <?php endif; ?>
              </td>
              <td class="text-sm font-medium leading-[17px] text-[#292929]"><?= $name ?></td>
              <td class="text-[13px] leading-[16px] text-muted"><?= $category ?></td>
              <td class="text-sm font-medium leading-[17px] text-[#292929]"><?= $price ?></td>
              <td class="text-[13px] leading-[16px] text-muted"><?= $stock ?></td>
              <td>
                <label class="inline-flex cursor-pointer items-center gap-2">
                  <input type="checkbox" class="peer sr-only" <?= $available ? 'checked' : '' ?> data-switch
                    data-id="<?= $id ?>" data-field="disponible"
                    data-on="Disponible" data-off="No disponible">
                <span
                  class="relative h-5 w-9 shrink-0 rounded-full bg-[#bdb5ad] transition-colors after:absolute after:left-0.5 after:top-0.5 after:size-4 after:rounded-full after:bg-white after:transition-transform peer-checked:bg-colorPrimary peer-checked:after:translate-x-4 peer-focus-visible:ring-2 peer-focus-visible:ring-colorPrimary/40"></span>
                <span class="text-[13px] leading-[16px] text-[#292929]"
                  data-switch-label><?= $available ? 'Disponible' : 'No disponible' ?></span>
              </label>
            </td>
            <td>
              <div class="flex items-center gap-3">
                <a href="<?= htmlspecialchars($listUrl) ?>&amp;admin_action=view&id=<?= $id ?>"
                  class="inline-flex h-9 w-[70px] items-center justify-center rounded-[10px] border border-[#ded4ca] bg-white text-[13px] font-medium leading-[16px] text-[#292929] transition-colors hover:bg-panel">Ver</a>
                <a href="<?= htmlspecialchars($listUrl) ?>&amp;admin_action=delete&id=<?= $id ?>"
                  class="inline-flex h-9 w-[90px] items-center justify-center rounded-[10px] border border-[#ded4ca] bg-white text-[13px] font-medium leading-[16px] text-colorPrimary transition-colors hover:bg-panel">Eliminar</a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</section>
<?php /* Dibuja los enlaces de página con los filtros y el total calculados para este listado. */ ?>
<?php require __DIR__ . '/AdminPagination.php'; ?>
<?php /* Recuperamos el HTML y cerramos el búfer. AdminLayout inserta esa cadena en su zona de
   contenido. */ ?>
<?php $adminContent = ob_get_clean(); ?>
<?php /* Coloca el contenido de esta sección en el marco común con el menú y la cabecera de
   administración. */ ?>
<?php require __DIR__ . '/AdminLayout.php'; ?>
