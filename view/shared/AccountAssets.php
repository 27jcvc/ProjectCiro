<?php if (!empty($_SESSION['user_id'])): ?>
<link rel="stylesheet" href="./public/css/account.css?v=<?= filemtime(__DIR__ . '/../../public/css/account.css') ?>">
<script defer src="./public/js/account.js?v=<?= filemtime(__DIR__ . '/../../public/js/account.js') ?>"></script>
<?php endif; ?>
