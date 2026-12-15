<?php
// Formulario compartido por el alta y la edición. El controlador suministra la galería y los errores.
$currentPage = 'products';
$jewelForm = true;
$adminPageTitle = $productId ? 'Editar joya' : 'Nueva joya';
$adminPageSubtitle = $productId ? 'Actualiza los datos de la joya' : 'Añade una joya a la base de datos';
$esc = static fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
// Guardamos temporalmente el HTML de esta sección. AdminLayout decidirá en qué parte de la
// página mostrarlo.
ob_start();
?>
<?php foreach ($errors as $error): ?>
    <p role="alert" class="jewel-note"><?= $esc($error) ?></p>
<?php endforeach ?>
<form id="jewel" method="post" enctype="multipart/form-data"
      action="?action=admin&amp;admin_page=products&amp;admin_action=<?= $productId ? 'update' : 'store' ?>">
    <input type="hidden" name="id" value="<?= $productId ?>">
    <input type="hidden" name="csrf_token" value="<?= $esc($csrfToken) ?>">
    <section>
        <label class="photo-pick" id="imagenes">
            <input id="photos" type="file" name="photos[]" multiple accept="image/png,image/jpeg" class="sr-only">
            <b>+</b>Haz clic para añadir una imagen
            <small>PNG o JPG · máx. 5 MB</small>
        </label>
        <p class="j-label" id="photo-total" aria-live="polite">Imágenes</p>
        <div id="photo-grid">
            <?php foreach ($gallery as $index => $src): ?>
                <div><img src="<?= $esc($src) ?>" alt="Imagen <?= $index+1 ?>">
                    <input type="hidden" name="keep[]" value="<?= $index ?>">
                    <button type="button" aria-label="Quitar imagen <?= $index+1 ?>">×</button>
                </div>
            <?php endforeach ?>
            <button type="button" id="more-photos" aria-label="Añadir imagen">+</button>
        </div>
        <small>Puedes añadir hasta 6 imágenes.<br>La primera será la principal.</small>
        <p role="alert" id="photo-error"></p>
        <details <?= !empty($imageUrl) ? 'open' : '' ?>>
            <summary>Usar una URL como portada</summary>
            <input name="imatge" type="url" maxlength="500" aria-label="URL de portada" placeholder="https://" value="<?= $esc($imageUrl ?? '') ?>">
        </details>
    </section>
    <section class="j-fields">
        <label>Nombre<input name="titol" required maxlength="255" value="<?= $esc($product['titol']) ?>"></label>
        <label>Material<input name="material" maxlength="120" value="<?= $esc($product['material'] ?? '') ?>"></label>
        <label>Piedra<input name="pedra" maxlength="120" value="<?= $esc($product['pedra'] ?? '') ?>"></label>
        <label>Categoría<select name="categoria" <?= !$productId ? 'required' : '' ?>>
            <option value="">Selecciona una categoría</option>
            <?php foreach ($categories as $key => $name): ?>
                <option value="<?= $key ?>" <?= ($product['categoria'] ?? '') === $key ? 'selected' : '' ?>><?= $name ?></option>
            <?php endforeach ?>
        </select></label>
        <label>Precio (€)<input name="preu" type="number" step=".01" min="0" max="99999999.99" required value="<?= $esc($product['preu']) ?>"></label>
        <label>Stock<input name="stock" type="number" min="0" max="2147483647" required value="<?= (int) $product['stock'] ?>"></label>
        <label>Descripción<textarea name="cos" rows="4" required><?= $esc($product['cos']) ?></textarea></label>
        <fieldset id="diameters">
            <legend>Diámetros disponibles (solo anillos)</legend>
            <?php foreach ($sizes as $size): ?>
                <label><input type="checkbox" name="diametres[]" value="<?= $size ?>" <?= in_array($size, explode(',', $product['diametres'] ?? ''), true) ? 'checked' : '' ?>>
                    <span><?= str_replace('.', ',', $size) ?> mm</span></label>
            <?php endforeach ?>
        </fieldset>
        <footer><a href="?action=admin&amp;admin_page=products">Cancelar</a><button type="submit">Guardar joya</button></footer>
    </section>
</form>
<script defer src="./public/js/admin-jewel.js"></script>
<?php
// Recuperamos el HTML y cerramos el búfer. AdminLayout inserta esa cadena en su zona de
// contenido.
$adminContent = ob_get_clean();
// Coloca el contenido de esta sección en el marco común con el menú y la cabecera de
// administración.
require __DIR__ . '/AdminLayout.php';
