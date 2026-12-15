<?php /* Centraliza los recursos del menú de cuenta para reutilizarlos donde se muestra el mismo menú. */ ?>
<?php if (!empty($viewer['id'])): ?>
<?php /* filemtime lee la última modificación del archivo en el servidor. Al cambiar el valor de ?v=,
   el navegador solicita la versión nueva. */ ?>
<link rel="stylesheet" href="./public/css/account.css?v=<?= filemtime(__DIR__ . '/../../public/css/account.css') ?>">
<script defer src="./public/js/account.js?v=<?= filemtime(__DIR__ . '/../../public/js/account.js') ?>"></script>
<?php endif; ?>
