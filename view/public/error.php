<?php /* Presentación del error al visitante. ErrorController se ocupa del estado HTTP de la respuesta. */ ?>
<?php
$sitePage = 'error';
// Abre el documento HTML y carga los estilos, los scripts y la cabecera compartida.
require __DIR__ . '/../shared/Start.php';
?>
<main id="contingut-principal" class="error-page" tabindex="-1">
    <strong><?= $status ?></strong>
    <h1><?= htmlspecialchars($pageTitle) ?></h1>
    <p><?= htmlspecialchars($description) ?></p>
    <div class="error-links">
        <a href="index.php?action=home">Tornar a l’inici</a>
        <a href="index.php?action=shop">Anar a la botiga</a>
    </div>
</main>
<?php /* Añade el pie y los paneles compartidos y cierra el documento HTML. */ ?>
<?php require __DIR__ . '/../shared/End.php'; ?>
