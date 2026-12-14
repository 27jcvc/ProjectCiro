<?php
$isLoggedIn = !empty($_SESSION['user_id']);
$shopUserName = (string) ($_SESSION['user_nom'] ?? 'Usuari');
$shopUserParts = preg_split('/\s+/u', trim($shopUserName)) ?: [];
$shopUserInitials = count($shopUserParts) > 1
    ? mb_strtoupper(mb_substr($shopUserParts[0], 0, 1) . mb_substr($shopUserParts[count($shopUserParts) - 1], 0, 1))
    : mb_strtoupper(mb_substr($shopUserName !== '' ? $shopUserName : 'Usuari', 0, 2));

$shopInProgress = 0;
$shopLatestOrder = null;
if ($isLoggedIn) {
    try {
        $shopPdo = Database::getConnection();
        if ($shopPdo && $shopPdo->query("SHOW TABLES LIKE 'pedidos'")->fetchColumn()) {
            $stmt = $shopPdo->prepare("SELECT COUNT(*) FROM pedidos WHERE usuari_id = :uid AND estat IN ('pendent','confirmat','enviat')");
            $stmt->bindValue(':uid', (int) $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->execute();
            $shopInProgress = (int) $stmt->fetchColumn();

            $stmt = $shopPdo->prepare("SELECT id, estat FROM pedidos WHERE usuari_id = :uid AND estat IN ('pendent','confirmat','enviat') ORDER BY created_at DESC LIMIT 1");
            $stmt->bindValue(':uid', (int) $_SESSION['user_id'], PDO::PARAM_INT);
            $stmt->execute();
            $shopLatestOrder = $stmt->fetch() ?: null;
        }
    } catch (Throwable $e) {
        error_log('Error shop welcome: ' . $e->getMessage());
    }
}

$shopOrderStatusLabels = [
    'pendent' => 'pendent',
    'confirmat' => 'confirmada',
    'enviat' => 'enviada',
    'entregat' => 'lliurat',
    'cancel·lat' => 'cancel·lada',
];
$shopWelcomeMeta = 'Benvingut/da a Ciro · Descobreix les nostres joies';
if ($shopInProgress > 0) {
    $shopWelcomeMeta = 'Tens ' . $shopInProgress . ' comanda' . ($shopInProgress === 1 ? '' : 'es') . ' en curs';
    if ($shopLatestOrder) {
        $shopWelcomeMeta .= ' · #ORD-' . str_pad((string) $shopLatestOrder['id'], 4, '0', STR_PAD_LEFT)
            . ' ' . ($shopOrderStatusLabels[$shopLatestOrder['estat']] ?? 'en curs');
    }
}
?>
<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciro - Joieria</title>

    <script src="./public/js/shop.js?v=<?= filemtime(__DIR__ . '/../../public/js/shop.js') ?>" defer></script>
    <link href="./public/src/output.css?v=<?= filemtime(__DIR__ . '/../../public/src/output.css') ?>" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap"
        rel="stylesheet">

    <!-- Accessibilitat: estils que no depenen de recompilar Tailwind -->
    <style>
        /* Text només per a lectors de pantalla */
        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* Enllaç "saltar al contingut": ocult fins que rep el focus amb el tabulador */
        .skip-link {
            position: absolute;
            top: -100px;
            left: 0.5rem;
            z-index: 50;
            padding: 0.5rem 1rem;
            background: #fff;
            color: #000;
            text-decoration: underline;
            border-radius: 0.25rem;
            outline: 2px solid currentColor;
            outline-offset: 2px;
        }

        .skip-link:focus {
            top: 0.5rem;
        }

        /* Indicador de focus per als botons d'ordenació (el checkbox està ocult) */
        .sort-option input:focus + span {
            outline: 2px solid #5C1D24;
            outline-offset: 2px;
        }

        /* Mostra el check només a l'opció d'ordenació activa (guanya a Font Awesome) */
        .sort-option .sort-check {
            display: none;
        }

        .sort-option input:checked + span .sort-check {
            display: inline-block;
        }

        /* Tag toggle styles */
        .tag-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .tag-toggle-input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .tag-toggle-input:checked + .tag-toggle-label {
            background-color: #5C1D24;
            color: #FFFFFF;
            border-color: #5C1D24;
        }

        .tag-toggle-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.375rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid #D9CFC3;
            background-color: #FFFFFF;
            color: #3E3835;
        }

        .tag-toggle-label:hover {
            background-color: #F5F1EA;
        }

        .tag-toggle-label:focus-visible {
            outline: 2px solid #5C1D24;
            outline-offset: 2px;
        }

        /* Product card styles */
        .product-card {
            display: flex;
            flex-direction: column;
            background: #FFFFFF;
            border: 1px solid #E9E4DB;
            border-radius: 12px;
            box-shadow: 0 4px 16px 0 rgb(92 28 36 / 0.07);
            overflow: hidden;
            transition: all 0.2s ease;
        }

        .product-card:hover {
            box-shadow: 0 8px 24px 0 rgb(92 28 36 / 0.1);
            border-color: #D9CFC3;
        }

        .product-card-image {
            position: relative;
            width: 100%;
            aspect-ratio: 404/231;
            background-color: #F5F1EA;
            overflow: hidden;
        }

        .product-card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover .product-card-image img {
            transform: scale(1.02);
        }

        .product-card-favorite {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #FFFFFF;
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .product-card-favorite:hover {
            background-color: #F5F1EA;
            transform: scale(1.05);
        }

        .product-card-favorite:focus-visible {
            outline: 2px solid #5C1D24;
            outline-offset: 2px;
        }

        .product-card-favorite svg {
            width: 20px;
            height: 20px;
            color: #3E3835;
            transition: color 0.2s ease;
        }

        .product-card-favorite[aria-pressed="true"] svg {
            color: #5C1D24;
        }

        .product-card-content {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .product-card-tag {
            margin-bottom: 12px;
        }

        .product-card-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: #1F1F1F;
            line-height: 1.4;
            margin-bottom: 8px;
        }

        .product-card-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #5C1D24;
        }

        .product-card-price-original {
            font-size: 1rem;
            font-weight: 400;
            color: #6B625D;
            text-decoration: line-through;
            margin-right: 8px;
        }

        .product-card-price-sale {
            font-size: 1.5rem;
            font-weight: 700;
            color: #5C1D24;
        }

        /* Pagination styles */
        .pagination {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pagination-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
            padding: 0 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 8px;
            border: 1px solid #D9CFC3;
            background: #FFFFFF;
            color: #3E3835;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover:not(:disabled) {
            background-color: #F5F1EA;
            border-color: #5C1D24;
        }

        .pagination-btn:focus-visible {
            outline: 2px solid #5C1D24;
            outline-offset: 2px;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-btn--active {
            background-color: #5C1D24;
            border-color: #5C1D24;
            color: #FFFFFF;
        }

        .pagination-btn--prev,
        .pagination-btn--next {
            padding: 0 1rem;
        }

        .pagination-gap {
            color: #6B625D;
            padding: 0 0.5rem;
        }

        /* Select styles */
        .select-custom {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%233E3835' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        /* Cart drawer styles */
        .cart-drawer-item {
            display: flex;
            gap: 12px;
            padding: 16px 0;
            border-bottom: 1px solid #E9E4DB;
        }

        .cart-drawer-item-image {
            width: 64px;
            height: 64px;
            border-radius: 8px;
            background-color: #F5F1EA;
            overflow: hidden;
            flex-shrink: 0;
        }

        .cart-drawer-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-drawer-item-details {
            flex-grow: 1;
            min-width: 0;
        }

        .cart-drawer-item-name {
            font-size: 0.875rem;
            font-weight: 500;
            color: #1F1F1F;
            line-height: 1.4;
            margin-bottom: 4px;
        }

        .cart-drawer-item-price {
            font-size: 0.875rem;
            font-weight: 600;
            color: #5C1D24;
        }

        .cart-drawer-item-quantity {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }

        .cart-drawer-qty-btn {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #D9CFC3;
            border-radius: 6px;
            background: #FFFFFF;
            color: #3E3835;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cart-drawer-qty-btn:hover {
            background-color: #F5F1EA;
            border-color: #5C1D24;
        }

        .cart-drawer-qty-value {
            min-width: 24px;
            text-align: center;
            font-size: 0.875rem;
            font-weight: 500;
            color: #1F1F1F;
        }

        .cart-drawer-remove {
            font-size: 0.75rem;
            color: #6B625D;
            text-decoration: underline;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .cart-drawer-remove:hover {
            color: #5C1D24;
        }

        .cart-drawer-summary {
            padding: 16px 0;
        }

        .cart-drawer-summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 0.875rem;
            color: #3E3835;
        }

        .cart-drawer-summary-row.total {
            font-size: 1.125rem;
            font-weight: 700;
            color: #1F1F1F;
            border-top: 1px solid #E9E4DB;
            margin-top: 8px;
            padding-top: 16px;
        }

        .cart-drawer-shipping-free {
            color: #3E5C36;
            font-weight: 500;
        }

        .cart-drawer-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 16px;
        }

        .cart-drawer-checkout {
            width: 100%;
            padding: 16px;
            font-size: 1rem;
            font-weight: 600;
            color: #FFFFFF;
            background-color: #5C1D24;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease;
        }

        .cart-drawer-checkout:hover {
            background-color: #45151B;
        }

        .cart-drawer-checkout:focus-visible {
            outline: 2px solid #5C1D24;
            outline-offset: 2px;
        }

        .cart-drawer-continue {
            width: 100%;
            padding: 16px;
            font-size: 1rem;
            font-weight: 500;
            color: #3E3835;
            background-color: #FFFFFF;
            border: 1px solid #D9CFC3;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .cart-drawer-continue:hover {
            background-color: #F5F1EA;
            border-color: #5C1D24;
        }

        .cart-drawer-note {
            font-size: 0.75rem;
            color: #6B625D;
            text-align: center;
            margin-top: 16px;
        }
    </style>
</head>

<body class="bg-colorFons min-h-screen flex flex-col justify-between overflow-x-hidden"
    data-logged-in="<?= !empty($_SESSION['user_id']) ? '1' : '0' ?>">
    <!-- Enllaç per saltar al contingut (primer element en tabular) -->
    <a href="#contingut-principal" class="skip-link">
        Saltar al contingut principal
    </a>

    <!-- HEADER / NAVIGATION -->
    <header class="w-full px-6 py-3 md:px-12 flex items-center justify-between gap-4 border-b border-colorLine">
        <a href="index.php?action=home" aria-label="Ciro, joieria: inici" class="shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary rounded-sm">
            <img src="./public/logo/logoNegre.png" alt="Ciro, joieria" class="h-12 md:h-14 w-auto object-contain" />
        </a>

        <div class="flex items-center gap-3 md:gap-6 text-xs md:text-sm font-medium">
            <nav aria-label="Navegació principal" class="flex items-center gap-3 md:gap-6">
                <a href="index.php?action=shop"
                    aria-current="page"
                    class="text-colorTitol underline underline-offset-8 decoration-colorPrimary decoration-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Botiga</a>
                <a href="index.php?action=home#qui-som" id="nav-qui-som"
                    class="text-colorTitol hover:text-colorPrimary transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Qui som?</a>
                <a href="index.php?action=contacto"
                    class="text-colorTitol hover:text-colorPrimary transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Contacte</a>
                <?php if ($isLoggedIn): ?>
                    <a href="index.php?action=client&client_page=orders"
                        class="inline-flex items-center gap-2 rounded-md bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-2.5 py-2 rounded-md transition-colors text-xs md:text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-colorFons text-[9px] font-bold text-colorPrimary"><?= htmlspecialchars($shopUserInitials) ?></span>
                        <span class="hidden max-w-[110px] truncate sm:inline"><?= htmlspecialchars($shopUserName) ?></span>
                        <i class="fa-solid fa-chevron-down text-[8px]" aria-hidden="true"></i>
                    </a>
                <?php else: ?>
                    <a href="index.php?action=login"
                        class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-2 rounded-md transition-colors text-xs md:text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Iniciar sessió</a>
                    <a href="index.php?action=register"
                        class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-2 rounded-md transition-colors text-xs md:text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Crear compte</a>
                <?php endif; ?>
            </nav>

            <!-- Wishlist icon with badge -->
            <button type="button" id="wishlist-button" aria-label="Obri els preferits" aria-haspopup="dialog" aria-controls="wishlist-drawer" aria-expanded="false"
                class="relative p-1 group cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">
                <i class="fa-regular fa-heart group-hover:text-colorPrimary transition-colors text-lg md:text-xl" aria-hidden="true"></i>
                <span class="sr-only">Articles a preferits:</span>
                <span id="wishlist-badge" class="absolute -top-1 -right-2 bg-colorPrimary text-colorBtnText text-[10px] font-medium w-4 h-4 rounded-full flex items-center justify-center">0</span>
            </button>

            <!-- Cart Icon with badge -->
            <button type="button" id="cart-button" aria-label="Obrir la cistella" aria-haspopup="dialog" aria-controls="cart-drawer" aria-expanded="false"
                class="relative p-1 group cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">
                <i class="fa-solid fa-cart-shopping group-hover:text-colorPrimary transition-colors text-lg md:text-xl" aria-hidden="true"></i>
                <span class="sr-only">Articles al carret:</span>
                <span id="cart-badge" class="absolute -top-1 -right-2 bg-colorPrimary text-colorBtnText text-[10px] font-medium w-4 h-4 rounded-full flex items-center justify-center">0</span>
            </button>
            <p id="cart-status" class="sr-only" role="status" aria-live="polite"></p>
        </div>
    </header>

    <!-- CONTINGUT PRINCIPAL (CONTROLS I BOTIGA) -->
    <main id="contingut-principal" tabindex="-1"
        class="flex-grow p-4 md:p-8 lg:p-10 max-w-7xl mx-auto w-full focus:outline-none">

        <h1 class="visually-hidden">Ciro - Catàleg de joieria</h1>

        <?php if ($isLoggedIn): ?>
            <!-- BENVINGUDA DEL CLIENT AMB SESSIÓ -->
            <section class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-colorPrimary px-5 py-4 text-colorFons"
                aria-label="Benvinguda">
                <div class="flex min-w-0 items-center gap-4">
                    <span
                        class="flex size-11 shrink-0 items-center justify-center rounded-full bg-colorFons text-sm font-bold text-colorPrimary"><?= htmlspecialchars($shopUserInitials) ?></span>
                    <div class="min-w-0">
                        <p class="truncate text-xl font-medium italic leading-tight md:text-2xl">Hola, <?= htmlspecialchars($shopUserName) ?></p>
                        <p class="mt-0.5 text-[11px] leading-snug text-colorFons/85"><?= htmlspecialchars($shopWelcomeMeta) ?></p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="index.php?action=client&client_page=orders"
                        class="rounded-md bg-colorFons px-4 py-2 text-xs font-medium text-colorPrimary transition-colors hover:bg-white focus:outline-none focus-visible:ring-2 focus-visible:ring-colorFons focus-visible:ring-offset-2 focus-visible:ring-offset-colorPrimary">Les meves comandes</a>
                    <a href="index.php?action=client&client_page=favorites"
                        class="rounded-md border border-colorFons/70 px-4 py-2 text-xs font-medium text-colorFons transition-colors hover:bg-colorFons/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorFons focus-visible:ring-offset-2 focus-visible:ring-offset-colorPrimary">Preferits</a>
                    <a href="index.php?action=client&client_page=addresses"
                        class="rounded-md border border-colorFons/70 px-4 py-2 text-xs font-medium text-colorFons transition-colors hover:bg-colorFons/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorFons focus-visible:ring-offset-2 focus-visible:ring-offset-colorPrimary">Adreces</a>
                </div>
            </section>
        <?php endif; ?>

        <!-- BARRA DE FILTRES I CERCA -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center mb-8">

            <!-- Esquerra: menú de filtres + cercador -->
            <div class="flex items-center gap-3">
                <div class="relative shrink-0">
                    <button type="button" id="filter-toggle"
                        class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText w-10 h-10 rounded-full flex items-center justify-center transition-colors text-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                        aria-label="Filtres" aria-haspopup="true" aria-expanded="false" aria-controls="category-filters">
                        <i class="fa-solid fa-bars" aria-hidden="true"></i>
                    </button>

                    <!-- Filtres de categoria (desplegable) -->
                    <div id="category-filters"
                        class="hidden absolute left-0 top-full mt-2 z-30 w-64 bg-white border border-colorLine rounded-xl shadow-lg p-4"
                        role="group" aria-label="Filtres per categoria">
                        <p class="text-xs font-semibold uppercase tracking-wide text-colorSubtitol mb-3">Categories</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <label class="tag-toggle cursor-pointer">
                                <input type="radio" name="category-filter" value="all" class="tag-toggle-input visually-hidden" checked aria-label="Totes les categories">
                                <span class="tag-toggle-label">Totes</span>
                            </label>
                            <label class="tag-toggle cursor-pointer">
                                <input type="radio" name="category-filter" value="anells" class="tag-toggle-input visually-hidden" aria-label="Anells">
                                <span class="tag-toggle-label">Anells</span>
                            </label>
                            <label class="tag-toggle cursor-pointer">
                                <input type="radio" name="category-filter" value="collarets" class="tag-toggle-input visually-hidden" aria-label="Collarets">
                                <span class="tag-toggle-label">Collarets</span>
                            </label>
                            <label class="tag-toggle cursor-pointer">
                                <input type="radio" name="category-filter" value="pendents" class="tag-toggle-input visually-hidden" aria-label="Pendents">
                                <span class="tag-toggle-label">Pendents</span>
                            </label>
                            <label class="tag-toggle cursor-pointer">
                                <input type="radio" name="category-filter" value="polseres" class="tag-toggle-input visually-hidden" aria-label="Polseres">
                                <span class="tag-toggle-label">Polseres</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="relative flex-grow sm:flex-grow-0">
                    <input type="search" placeholder="Cerca" id="search-input" aria-label="Cercar productes" autocomplete="off"
                        class="bg-colorPrimary text-colorBtnText placeholder-colorBtnText/70 text-xs rounded-full px-4 py-2 pr-8 w-full sm:w-32 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-colorBtnText/70 text-xs"
                        aria-hidden="true"></i>
                </div>
            </div>

            <!-- Dreta: botons d'ordenació (checkboxes exclusius) -->
            <fieldset class="flex flex-wrap items-center gap-2 text-sm md:ml-auto">
                <legend class="visually-hidden">Ordenar per</legend>
                <label class="cursor-pointer sort-option group/sort">
                    <input type="checkbox" name="sort" value="new" data-sort="id" data-order="DESC" class="peer visually-hidden" checked>
                    <span class="bg-colorPrimary text-colorBtnText hover:bg-colorPrimary-hover peer-checked:bg-colorTitol peer-checked:hover:bg-colorTitol px-3 py-1.5 rounded-md font-normal transition-colors inline-flex items-center gap-1.5">
                        <i class="sort-check fa-solid fa-check text-xs hidden" aria-hidden="true"></i>Novetats
                    </span>
                </label>
                <label class="cursor-pointer sort-option group/sort">
                    <input type="checkbox" name="sort" value="price-asc" data-sort="preu" data-order="ASC" class="peer visually-hidden">
                    <span class="bg-colorPrimary text-colorBtnText hover:bg-colorPrimary-hover peer-checked:bg-colorTitol peer-checked:hover:bg-colorTitol px-3 py-1.5 rounded-md font-normal transition-colors inline-flex items-center gap-1.5">
                        <i class="sort-check fa-solid fa-check text-xs hidden" aria-hidden="true"></i>Preu ascendent
                    </span>
                </label>
                <label class="cursor-pointer sort-option group/sort">
                    <input type="checkbox" name="sort" value="price-desc" data-sort="preu" data-order="DESC" class="peer visually-hidden">
                    <span class="bg-colorPrimary text-colorBtnText hover:bg-colorPrimary-hover peer-checked:bg-colorTitol peer-checked:hover:bg-colorTitol px-3 py-1.5 rounded-md font-normal transition-colors inline-flex items-center gap-1.5">
                        <i class="sort-check fa-solid fa-check text-xs hidden" aria-hidden="true"></i>Preu descendent
                    </span>
                </label>
                <label class="cursor-pointer sort-option group/sort">
                    <input type="checkbox" name="sort" value="rating" data-sort="id" data-order="DESC" class="peer visually-hidden">
                    <span class="bg-colorPrimary text-colorBtnText hover:bg-colorPrimary-hover peer-checked:bg-colorTitol peer-checked:hover:bg-colorTitol px-3 py-1.5 rounded-md font-normal transition-colors inline-flex items-center gap-1.5">
                        <i class="sort-check fa-solid fa-check text-xs hidden" aria-hidden="true"></i>Valoració
                    </span>
                </label>
            </fieldset>
        </div>

        <h2 class="visually-hidden">Productes</h2>

        <!-- GRAELLA DE PRODUCTES (3 COLUMNES A ESCRIPTORI) -->
        <div id="articles-container">
            <!-- Loader -->
            <div id="articles-loader" class="flex justify-center py-12" style="display: none;">
                <div class="flex items-center gap-3 text-colorPrimary">
                    <i class="fa-solid fa-spinner fa-spin text-2xl" aria-hidden="true"></i>
                    <span>Carregant articles...</span>
                </div>
            </div>

            <!-- Grid de articles -->
            <div id="articles-grid" role="list" aria-label="Catàleg de joies" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10">
                <?= carregarArticles(); ?>
            </div>
        </div>

        <?php carregarPaginacio(); ?>
    </main>

    <!-- FOOTER -->
    <footer class="w-full border-t border-colorBorder mt-12 pt-12 pb-8 px-6 md:px-12">
        <div class="max-w-7xl mx-auto">

            <!-- Graella de 4 columnes -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-12 text-xs md:text-sm">

                <!-- Columna 1: Atenció al Client -->
                <section class="space-y-3">
                    <h3 class="font-normal text-base md:text-lg text-colorTitol mb-3">Atenció al Client</h3>
                    <ul class="space-y-2 text-colorSubtitol text-sm">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Preguntes Freqüents (FAQ)</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Seguiment de comandes</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Política de devolucions i reemborsaments</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Informació d'enviaments i terminis de lliurament</a></li>
                        <li class="pt-1"><a href="#" class="hover:text-colorPrimary-hover transition-colors leading-relaxed block">Contacte: Correu de suport, telèfon o accés directe a WhatsApp/Xat.</a></li>
                    </ul>
                </section>

                <!-- Columna 2: Confiança i Seguretat -->
                <section class="space-y-3">
                    <h3 class="font-normal text-base md:text-lg text-colorTitol mb-3">Confiança i Seguretat</h3>
                    <ul class="space-y-2 text-colorSubtitol text-sm">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Mètodes de pagament acceptats</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Empreses de transport</a></li>
                    </ul>
                </section>

                <!-- Columna 3: Informació Legal i Corporativa -->
                <section class="space-y-3">
                    <h3 class="font-normal text-base md:text-lg text-colorTitol mb-3">Informació Legal i Corporativa</h3>
                    <ul class="space-y-2 text-colorSubtitol text-sm">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Termes i condicions</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Política de privacitat i Avís legal</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Configuració / Política de cookies</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Sobre nosaltres / La nostra història</a></li>
                    </ul>
                </section>

                <!-- Columna 4: Navegació i Localització -->
                <section class="space-y-3">
                    <h3 class="font-normal text-base md:text-lg text-colorTitol mb-3">Navegació i Localització</h3>
                    <ul class="space-y-2 text-colorSubtitol text-sm">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Selector d'idioma i moneda</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Cercador de botigues físiques</a></li>
                    </ul>
                </section>

            </div>

            <!-- Mapa del lloc: segona via de navegació cap a les pàgines del lloc -->
            <nav aria-label="Mapa del lloc" class="pt-6 border-t border-colorBorder/60">
                <h3 class="font-normal text-base md:text-lg text-colorTitol mb-3">Mapa del lloc</h3>
                <ul class="flex flex-wrap gap-4 text-sm text-colorSubtitol">
                    <li><a href="index.php?action=home" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici</a></li>
                    <li><a href="index.php?action=shop" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Botiga</a></li>
                    <?php if ($isLoggedIn): ?>
                        <li><a href="index.php?action=client&client_page=orders" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">El meu compte</a></li>
                        <li><a href="index.php?action=logout" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Tancar sessió</a></li>
                    <?php else: ?>
                        <li><a href="index.php?action=login" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici de sessió</a></li>
                        <li><a href="index.php?action=register" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Crear compte</a></li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Línia inferior del peu -->
            <div class="mt-12 pt-6 border-t border-colorBorder/60 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-brand-muted">
                <p class="text-colorTitol">© 2026 Ciro. Tots els drets reservats.</p>

                <!-- Icones de xarxes socials -->
                <ul class="flex items-center space-x-4 text-base text-colorTitol">
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a></li>
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a></li>
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a></li>
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="LinkedIn"><i class="fa-brands fa-linkedin" aria-hidden="true"></i></a></li>
                </ul>
            </div>

        </div>
    </footer>

    <!-- MODAL: CAL INICIAR SESSIÓ PER ALS PREFERITS -->
    <div id="auth-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4"
        role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
        <div id="auth-modal-overlay" class="absolute inset-0 bg-black/50"></div>
        <div class="relative w-full max-w-sm max-h-[90vh] overflow-y-auto bg-white rounded-2xl shadow-2xl px-6 py-8 md:px-8 text-center">
            <button type="button" id="auth-modal-close" aria-label="Tancar el missatge"
                class="absolute top-3 right-3 w-9 h-9 flex items-center justify-center rounded-full text-colorSubtitol hover:text-colorPrimary hover:bg-colorFons transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>

            <div class="mx-auto w-14 h-14 rounded-full bg-colorFons flex items-center justify-center mb-4">
                <i class="fa-solid fa-heart text-colorPrimary text-xl" aria-hidden="true"></i>
            </div>

            <h2 id="auth-modal-title" class="text-xl md:text-2xl font-medium text-colorTitol leading-snug">
                Guarda els teus preferits
            </h2>
            <p class="text-sm text-colorSubtitol mt-2 mb-6 leading-relaxed">
                Inicia sessió o crea un compte per desar els teus articles preferits i no perdre'ls de vista.
            </p>

            <a href="index.php?action=login&redirect=shop"
                class="block w-full bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText uppercase tracking-wide text-xs font-semibold px-4 py-3 rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Inicia sessió
            </a>
            <a href="index.php?action=register&redirect=shop"
                class="block w-full mt-3 border border-colorPrimary text-colorPrimary hover:bg-colorFons uppercase tracking-wide text-xs font-semibold px-4 py-3 rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Crear compte
            </a>

            <button type="button" data-auth-close
                class="mt-5 text-xs text-colorSubtitol underline underline-offset-2 hover:text-colorPrimary transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">
                Continuar sense iniciar sessió
            </button>
        </div>
    </div>

    <!-- CALAIX DEL CARRET -->
    <div id="cart-overlay" class="hidden fixed inset-0 bg-black/50 z-40"></div>
    <aside id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title"
        class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 flex flex-col shadow-xl translate-x-full invisible transition-[transform,visibility] duration-300 motion-reduce:transition-none">
        <div class="flex items-start justify-between px-6 pt-6 pb-4 border-b border-colorLine">
            <div>
                <h2 id="cart-drawer-title" class="text-2xl italic font-medium text-colorTitol"><i class="fa-solid fa-cart-shopping text-colorPrimary text-lg mr-2" aria-hidden="true"></i>La meva cistella</h2>
                <p id="cart-drawer-count" class="text-sm text-colorSubtitol mt-1 ml-7">0 articles</p>
            </div>
            <button type="button" id="cart-close" aria-label="Tancar la cistella" class="w-9 h-9 text-xl cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div id="cart-drawer-body" class="flex-1 overflow-y-auto px-6"></div>
        <div id="cart-drawer-foot" class="px-6 py-6 border-t border-colorLine"></div>
    </aside>

    <!-- CALAIX DELS PREFERITS -->
    <div id="wishlist-overlay" class="hidden fixed inset-0 bg-black/50 z-40"></div>
    <aside id="wishlist-drawer" role="dialog" aria-modal="true" aria-labelledby="wishlist-drawer-title"
        class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 flex flex-col shadow-xl translate-x-full invisible transition-[transform,visibility] duration-300 motion-reduce:transition-none">
        <div class="flex items-start justify-between px-6 pt-6 pb-4 border-b border-colorLine">
            <div>
                <h2 id="wishlist-drawer-title" class="text-2xl italic font-medium text-colorTitol"><i class="fa-regular fa-heart text-colorPrimary text-lg mr-2" aria-hidden="true"></i>Els meus preferits</h2>
                <p id="wishlist-drawer-count" class="text-sm text-colorSubtitol mt-1 ml-7">0 articles</p>
            </div>
            <button type="button" id="wishlist-close" aria-label="Tancar els preferits" class="w-9 h-9 text-xl cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div id="wishlist-drawer-body" class="flex-1 overflow-y-auto px-6"></div>
        <div id="wishlist-drawer-foot" class="px-6 py-6 border-t border-colorLine"></div>
    </aside>

</body>

</html>
