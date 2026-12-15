<?php /* Inicio del documento de las páginas públicas. Los módulos de catálogo y paneles se cargan antes que shop.js. */ ?>
<!doctype html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">
<head>
<?php /* Incluye el enlace al icono de la pestaña. Cambiarlo en Favicon.php actualiza todas las páginas. */ ?>
    <?php require __DIR__ . '/../shared/Favicon.php'; ?>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($sitePage === 'error'): ?>
        <base href="<?= htmlspecialchars($basePath) ?>">
    <?php endif; ?>
    <title><?= htmlspecialchars($pageTitle) ?> · Ciro</title>
    <link rel="stylesheet" href="./public/src/output.css">
<?php /* filemtime lee la última modificación del archivo en el servidor. Al cambiar el valor de ?v=,
   el navegador solicita la versión nueva. */ ?>
    <link rel="stylesheet" href="./public/css/site.css?v=<?= filemtime(__DIR__ . '/../../public/css/site.css') ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;1,500;1,600&display=swap">
    <link rel="stylesheet" href="./public/css/icons.css">
    <script defer src="./public/js/shop-drawers.js?v=<?= filemtime(__DIR__ . '/../../public/js/shop-drawers.js') ?>"></script>
    <script defer src="./public/js/shop-catalog.js?v=<?= filemtime(__DIR__ . '/../../public/js/shop-catalog.js') ?>"></script>
    <script defer src="./public/js/shop.js?v=<?= filemtime(__DIR__ . '/../../public/js/shop.js') ?>"></script>
<?php /* Carga los estilos y el script del menú de cuenta que se mostrará en la cabecera. */ ?>
    <?php require __DIR__ . '/AccountAssets.php'; ?>
    <link rel="stylesheet" href="./public/css/commerce.css?v=<?= filemtime(__DIR__ . '/../../public/css/commerce.css') ?>">
</head>
<body class="ciro-site" data-logged-in="<?= empty($viewer['id']) ? '0' : '1' ?>">
    <a class="skip-link" href="#contingut-principal">Saltar al contingut principal</a>
<?php /* Inserta la navegación común de la tienda en este punto de la página. */ ?>
    <?php require __DIR__ . '/Header.php'; ?>
