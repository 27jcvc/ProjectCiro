<!doctype html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ($sitePage === 'error'): ?>
        <base href="<?= htmlspecialchars(rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'), '/\\') . '/') ?>">
    <?php endif; ?>
    <title><?= htmlspecialchars($pageTitle) ?> · Ciro</title>
    <link rel="stylesheet" href="./public/src/output.css">
    <link rel="stylesheet" href="./public/css/site.css?v=<?= filemtime(__DIR__ . '/../../public/css/site.css') ?>">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;1,500;1,600&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="./public/js/shop.js?v=<?= filemtime(__DIR__ . '/../../public/js/shop.js') ?>"></script>
    <?php require __DIR__ . '/AccountAssets.php'; ?>
    <link rel="stylesheet" href="./public/css/commerce.css?v=<?= filemtime(__DIR__ . '/../../public/css/commerce.css') ?>">
</head>
<body class="ciro-site" data-logged-in="<?= empty($_SESSION['user_id']) ? '0' : '1' ?>">
    <a class="skip-link" href="#contingut-principal">Saltar al contingut principal</a>
    <?php require __DIR__ . '/Header.php'; ?>
