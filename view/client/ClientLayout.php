<?php
/**
 * ClientLayout.php - Layout base per a les vistes de client
 *
 * @package ProjectCiro\View\Client
 */

// FIX: las vistas hacen require_once del layout al principio y require al final. La primera inclusión emitía un HTML vacío y la segunda el completo, duplicando la página. Solo se renderiza cuando ya existe contenido que mostrar.
if (!isset($clientContent)) {
    return;
}

// Verificar que l'usuari ha iniciat sessió
if (empty($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? 'index.php?action=client&client_page=orders';
    header('Location: index.php?action=login');
    exit;
}

$currentPage = $_GET['client_page'] ?? 'orders';
$settingsAction = $_GET['settings_action'] ?? 'profile';
$pageTitles = [
    'orders' => 'Les meves comandes',
    'order_detail' => 'Detall de la comanda',
    'favorites' => 'Llista de preferits',
    'addresses' => 'Adreces',
    'payments' => 'Mètodes de pagament',
    'settings' => 'Configuració',
    'cart' => 'La meva cistella',
    'cart_sidebar' => 'La meva cistella',
    'cart_empty' => 'La meva cistella',
];
$pageTitle = $pageTitles[$currentPage] ?? 'El meu compte';
$userName = $_SESSION['user_nom'] ?? 'Usuari';
$userEmail = $_SESSION['user_email'] ?? '';

/**
 * Retorna les inicials visibles de l'usuari (p. ex. "Lucía Martín" -> "LM").
 */
$clientInitials = static function (string $name): string {
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    if (count($parts) > 1) {
        return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts) - 1], 0, 1));
    }
    return mb_strtoupper(mb_substr($name !== '' ? $name : 'Usuari', 0, 2));
};
$userInitials = $clientInitials($userName);

// Comptadors reals de la sessió
$cartCount = 0;
foreach (($_SESSION['cart'] ?? []) as $cartItem) {
    $cartCount += is_array($cartItem) ? (int) ($cartItem['quantity'] ?? 0) : (int) $cartItem;
}
$wishlistCount = count($_SESSION['wishlist'] ?? []);

// Missatge flash opcional deixat per les accions del panell
$clientFlash = $_SESSION['client_flash'] ?? null;
unset($_SESSION['client_flash']);

$isOrdersActive = in_array($currentPage, ['orders', 'order_detail'], true);
$isFavoritesActive = $currentPage === 'favorites';
$isAddressesActive = $currentPage === 'addresses';
$isPaymentsActive = $currentPage === 'payments';
$isPreferencesActive = $currentPage === 'settings' && in_array($settingsAction, ['notifications', 'privacy'], true);
$isSettingsActive = $currentPage === 'settings' && !$isPreferencesActive;

$navBase = 'flex items-center gap-3 rounded-lg px-4 py-3 text-[13px] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2';
$navActive = $navBase . ' bg-colorPrimary font-medium text-white shadow-sm';
$navIdle = $navBase . ' text-muted hover:bg-thead hover:text-colorPrimary';
?>
<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> | Ciro</title>

    <link href="./public/src/output.css?v=<?= filemtime(__DIR__ . '/../../public/src/output.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap"
        rel="stylesheet">
</head>

<body class="min-h-screen bg-colorFons font-inter text-ink antialiased">
    <a href="#contingut-principal" class="skip-link">Saltar al contingut principal</a>

    <div class="flex min-h-screen flex-col">
        <header class="border-b border-sand">
            <div class="mx-auto flex w-full max-w-[1440px] items-center justify-between gap-4 px-5 py-3 md:px-10">
                <a href="index.php?action=home" aria-label="Ciro, inici"
                    class="shrink-0 rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary">
                    <img src="./public/logo/logoNegre.png" alt="Ciro" class="h-9 w-auto object-contain md:h-10">
                </a>

                <nav class="flex items-center gap-2 sm:gap-4" aria-label="Principal">
                    <span class="hidden items-center gap-5 text-[13px] md:flex">
                        <a href="index.php?action=shop"
                            class="text-ink transition-colors hover:text-colorPrimary">Botiga</a>
                        <a href="index.php?action=home#qui-som"
                            class="text-ink transition-colors hover:text-colorPrimary">Qui som?</a>
                        <a href="index.php?action=contacto"
                            class="text-ink transition-colors hover:text-colorPrimary">Contacte</a>
                    </span>

                    <a href="index.php?action=client&client_page=orders"
                        class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-2.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-colorPrimary-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        <span
                            class="flex size-6 shrink-0 items-center justify-center rounded-full bg-colorFons text-[9px] font-bold text-colorPrimary"><?= htmlspecialchars($userInitials) ?></span>
                        <span class="hidden max-w-[120px] truncate sm:inline"><?= htmlspecialchars($userName) ?></span>
                        <i class="fa-solid fa-chevron-down text-[8px]" aria-hidden="true"></i>
                    </a>

                    <a href="index.php?action=client&client_page=favorites"
                        class="relative rounded-sm p-1 text-ink transition-colors hover:text-colorPrimary focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary"
                        aria-label="Els meus preferits">
                        <i class="fa-regular fa-heart text-lg" aria-hidden="true"></i>
                        <span
                            class="absolute -right-1 -top-0.5 flex size-3.5 items-center justify-center rounded-full bg-colorPrimary text-[8px] font-semibold text-white"><?= $wishlistCount ?></span>
                    </a>

                    <a href="index.php?action=client&client_page=cart"
                        class="relative rounded-sm p-1 text-ink transition-colors hover:text-colorPrimary focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary"
                        aria-label="La meva cistella">
                        <i class="fa-regular fa-cart-shopping text-lg" aria-hidden="true"></i>
                        <span
                            class="absolute -right-1 -top-0.5 flex size-3.5 items-center justify-center rounded-full bg-colorPrimary text-[8px] font-semibold text-white"><?= $cartCount ?></span>
                    </a>
                </nav>
            </div>
        </header>

        <div
            class="mx-auto grid w-full max-w-[1440px] flex-1 items-start gap-6 px-5 py-6 md:px-10 lg:grid-cols-[280px_minmax(0,1fr)] lg:gap-8 lg:py-10">
            <aside class="rounded-xl border border-line bg-white p-5 shadow-card lg:sticky lg:top-6">
                <div class="flex items-center gap-3">
                    <span
                        class="flex size-11 shrink-0 items-center justify-center rounded-full bg-colorPrimary text-sm font-bold text-white"><?= htmlspecialchars($userInitials) ?></span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold"><?= htmlspecialchars($userName) ?></p>
                        <p class="truncate text-xs text-label"><?= htmlspecialchars($userEmail) ?></p>
                    </div>
                </div>

                <hr class="my-4 border-line">

                <nav aria-label="El meu compte">
                    <ul class="grid gap-1 text-[13px] sm:grid-cols-2 lg:grid-cols-1">
                        <li>
                            <a href="index.php?action=client&client_page=orders"
                                class="<?= $isOrdersActive ? $navActive : $navIdle ?>"
                                <?= $isOrdersActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-solid fa-box w-4 text-center" aria-hidden="true"></i>
                                Les meves comandes
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=client&client_page=favorites"
                                class="<?= $isFavoritesActive ? $navActive : $navIdle ?>"
                                <?= $isFavoritesActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-regular fa-heart w-4 text-center" aria-hidden="true"></i>
                                Llista de preferits
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=client&client_page=addresses"
                                class="<?= $isAddressesActive ? $navActive : $navIdle ?>"
                                <?= $isAddressesActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-solid fa-location-dot w-4 text-center" aria-hidden="true"></i>
                                Adreces
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=client&client_page=payments"
                                class="<?= $isPaymentsActive ? $navActive : $navIdle ?>"
                                <?= $isPaymentsActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-regular fa-credit-card w-4 text-center" aria-hidden="true"></i>
                                Mètodes de pagament
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=client&client_page=settings&settings_action=notifications"
                                class="<?= $isPreferencesActive ? $navActive : $navIdle ?>"
                                <?= $isPreferencesActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-solid fa-sliders w-4 text-center" aria-hidden="true"></i>
                                Preferències
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=client&client_page=settings"
                                class="<?= $isSettingsActive ? $navActive : $navIdle ?>"
                                <?= $isSettingsActive ? 'aria-current="page"' : '' ?>>
                                <i class="fa-solid fa-gear w-4 text-center" aria-hidden="true"></i>
                                Configuració
                            </a>
                        </li>
                        <li>
                            <a href="index.php?action=logout" class="<?= $navIdle ?>">
                                <i class="fa-solid fa-arrow-right-from-bracket w-4 text-center" aria-hidden="true"></i>
                                Tanca la sessió
                            </a>
                        </li>
                    </ul>
                </nav>
            </aside>

            <main id="contingut-principal" class="min-w-0 focus:outline-none">
                <?php if (is_array($clientFlash) && !empty($clientFlash['message'])): ?>
                    <div role="status"
                        class="mb-5 flex items-start gap-3 rounded-xl border border-line bg-white px-4 py-3 text-sm shadow-card">
                        <i class="fa-solid <?= ($clientFlash['type'] ?? 'success') === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> mt-0.5 text-colorPrimary"
                            aria-hidden="true"></i>
                        <p class="text-ink"><?= htmlspecialchars((string) $clientFlash['message']) ?></p>
                    </div>
                <?php endif; ?>

                <?= $clientContent ?>
            </main>
        </div>

        <footer class="mt-auto border-t border-sand">
            <div class="mx-auto w-full max-w-[1440px] px-5 pb-8 pt-10 md:px-10">
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <h2 class="text-[17px] font-medium">Atenció al Client</h2>
                        <ul class="mt-4 flex flex-col gap-2.5">
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Preguntes
                                    Freqüents (FAQ)</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Política
                                    de devolucions i reemborsaments</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Informació
                                    d'enviaments i terminis de lliurament</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Contacte:
                                    Correu de suport, telèfon o accés directe a WhatsApp/Xat.</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-[17px] font-medium">Confiança i Seguretat</h2>
                        <ul class="mt-4 flex flex-col gap-2.5">
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Mètodes
                                    de pagament acceptats</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Empreses
                                    de transport</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-[17px] font-medium">Informació Legal i Corporativa</h2>
                        <ul class="mt-4 flex flex-col gap-2.5">
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Termes
                                    i condicions</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Política
                                    de privacitat i Avís legal</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Configuració
                                    / Política de cookies</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Sobre
                                    nosaltres / La nostra història</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="text-[17px] font-medium">Navegació i Localització</h2>
                        <ul class="mt-4 flex flex-col gap-2.5">
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Selector
                                    d'idioma i moneda</a></li>
                            <li><a href="#"
                                    class="text-sm leading-snug text-ink transition-colors hover:text-colorPrimary">Cercador
                                    de botigues físiques</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-10 border-t border-colorPrimary/60 pt-5">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <p class="text-xs text-muted">© 2026 Ciro. Tots els drets reservats.</p>
                        <div class="flex gap-4"><a href="#" aria-label="X"
                                class="text-xl text-ink transition-colors hover:text-colorPrimary"><i
                                    class="fa-brands fa-x-twitter"></i></a><a href="#" aria-label="Instagram"
                                class="text-xl text-ink transition-colors hover:text-colorPrimary"><i
                                    class="fa-brands fa-instagram"></i></a><a href="#" aria-label="YouTube"
                                class="text-xl text-ink transition-colors hover:text-colorPrimary"><i
                                    class="fa-brands fa-youtube"></i></a><a href="#" aria-label="LinkedIn"
                                class="text-xl text-ink transition-colors hover:text-colorPrimary"><i
                                    class="fa-brands fa-linkedin"></i></a></div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="./public/js/pages.js?v=<?= filemtime(__DIR__ . '/../../public/js/pages.js') ?>" defer></script>
</body>

</html>
