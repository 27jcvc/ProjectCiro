<?php
$currentPage = 'products';
// La ficha recibe los datos validados y la URL del listado con sus filtros activos.
$adminBackUrl = $listUrl;
$adminPageTitle = $product['titol'];
// %04d muestra el ID con al menos cuatro cifras. El ID 7 se presenta como JOY-0007 sin modificar
// la base de datos.
$adminPageSubtitle = sprintf('Ref. JOY-%04d', $productId);
$esc = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$editUrl = $listUrl . '&admin_action=edit&id=' . $productId;
$available = (bool) $product['disponible'];
$info = [
    'Categoría' => $categories[$product['categoria'] ?? ''] ?? ($product['categoria'] ?? ''),
    'Material' => $product['material'] ?? '',
    'Piedra' => $product['pedra'] ?? '',
    'Precio' => number_format($product['preu'], 2, ',', '.') . ' €',
    'Stock' => $product['stock'] . ($product['stock'] == 1 ? ' unidad' : ' unidades'),
    // Solo convertimos la fecha si existe. Las joyas antiguas sin fecha de alta muestran «Sin
    // registrar».
    'Creada el' => empty($product['creada_el']) ? 'Sin registrar' : date('d/m/Y', strtotime($product['creada_el'])),
];
// Capturamos primero los botones Editar y Eliminar para colocarlos junto al título en
// AdminLayout.
ob_start();
?>
<a class="jd-btn" href="<?= $esc($editUrl) ?>">Editar</a>
<a class="jd-btn jd-primary" href="<?= $esc($listUrl) ?>&amp;admin_action=delete&amp;from=detail&amp;id=<?= $productId ?>">Eliminar joya</a>
<?php
// Recogemos los botones en una cadena y cerramos el búfer de la cabecera.
$adminHeaderActions = ob_get_clean();
// Abrimos otro búfer para el cuerpo de la ficha. Los botones de la cabecera ya están
// guardados.
ob_start();
?>
<div class="jd-detail">
    <section aria-label="Imágenes">
        <div class="jd-cover">
            <span>Sin imagen disponible</span>
            <?php if ($gallery): ?><img id="jd-photo" src="<?= $esc($gallery[0]) ?>" alt="<?= $esc($adminPageTitle) ?>"><?php endif ?>
        </div>
        <div class="jd-thumbs">
            <?php foreach ($gallery as $index => $src): ?>
                <button type="button" aria-label="Ver imagen <?= $index + 1 ?>" aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
                    <img src="<?= $esc($src) ?>" alt="">
                </button>
            <?php endforeach ?>
            <a href="<?= $esc($editUrl) ?>#imagenes" aria-label="Gestionar imágenes en el editor">
                <?= count($gallery) < 6 ? '<b>+</b>Añadir' : 'Editar' ?>
            </a>
        </div>
    </section>
    <section>
        <h2>Información</h2>
        <dl>
            <?php foreach ($info as $label => $value): ?>
                <div><dt><?= $label ?></dt><dd><?= $esc($value === '' ? 'Sin especificar' : $value) ?></dd></div>
            <?php endforeach ?>
        </dl>
        <h3>Descripción</h3>
        <p class="jd-description"><?= $esc($product['cos']) ?></p>
        <div class="jd-state">
            <h3>Estado</h3>
            <span data-switch-label aria-live="polite"><?= $available ? 'Disponible' : 'No disponible' ?></span>
        </div>
        <label class="jd-toggle">
            Visible para los usuarios
            <input type="checkbox" role="switch" data-switch data-id="<?= $productId ?>" data-field="disponible" <?= $available ? 'checked' : '' ?>>
        </label>
        <small>Si se desactiva, no aparecerá en la tienda.</small>
    </section>
</div>
<?php
// Recuperamos el HTML y cerramos el búfer. AdminLayout inserta esa cadena en su zona de
// contenido.
$adminContent = ob_get_clean();
// La plantilla incluida puede leer las variables locales $adminContent y $adminHeaderActions.
// Coloca el contenido de esta sección en el marco común con el menú y la cabecera de
// administración.
require __DIR__ . '/AdminLayout.php';
