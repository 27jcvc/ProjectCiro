<?php
/**
 * ClientLayout.php - Layout base per a les vistes de client
 * 
 * @package ProjectCiro\View\Client
 */

// Verificar que l'usuari ha iniciat sessió
if (empty($_SESSION['user_id'])) {
    header('Location: index.php?action=login');
    exit;
}

$currentPage = $_GET['client_page'] ?? 'dashboard';
$userName = htmlspecialchars($_SESSION['user_nom'] ?? 'Usuari');
$userInitials = strtoupper(substr($_SESSION['user_nom'] ?? 'U', 0, 2));
?>
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Client - <?= ucfirst($currentPage) ?> | Ciro</title>
    <link href="../../public/src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap"
        rel="stylesheet">
</head>

<body class="min-h-screen bg-colorFons font-inter text-ink antialiased">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-sand">
            <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-4 px-5 py-3 md:px-8">
                <a href="index.php?action=home" aria-label="Ciro, inici"><img
                        src="../../public/images/logo-negre-crop.png" alt="Ciro" class="h-9 w-auto"></a>
                <nav class="flex items-center gap-3 sm:gap-5" aria-label="Principal">
                    <span class="hidden items-center gap-5 sm:flex">
                        <a href="index.php?action=shop"
                            class="pb-0.5 text-[13px] transition-colors text-ink hover:text-colorPrimary">Botiga</a>
                        <a href="index.php?action=home#qui-som"
                            class="pb-0.5 text-[13px] transition-colors text-ink hover:text-colorPrimary">Qui som?</a>
                        <a href="index.php?action=contact"
                            class="pb-0.5 text-[13px] transition-colors text-ink hover:text-colorPrimary">Contacte</a>
                    </span>
                    <div class="flex items-center gap-3">
                        <a href="index.php?action=client&client_page=orders"
                            class="relative p-1 text-ink transition-colors hover:text-colorPrimary"
                            aria-label="Preferits">
                            <i class="fa-regular fa-heart text-lg" aria-hidden="true"></i>
                            <span
                                class="absolute -right-1 -top-0.5 flex size-3.5 items-center justify-center rounded-full bg-colorPrimary text-[8px] font-semibold text-white">0</span>
                        </a>
                        <a href="index.php?action=client&client_page=cart"
                            class="relative p-1 text-ink transition-colors hover:text-colorPrimary"
                            aria-label="Cistella">
                            <i class="fa-regular fa-cart-shopping text-lg" aria-hidden="true"></i>
                            <span
                                class="absolute -right-1 -top-0.5 flex size-3.5 items-center justify-center rounded-full bg-colorPrimary text-[8px] font-semibold text-white"
                                id="header-cart-badge">0</span>
                        </a>
                        <div class="flex items-center gap-3">
                            <a href="index.php?action=client&client_page=orders"
                                class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-4 py-2 text-[13px] text-white transition-colors hover:bg-colorPrimary-hover">
                                <?= $userName ?> <i class="fa-solid fa-chevron-down text-[9px]" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </header>

        <main class="mx-auto w-full max-w-[1440px] flex-1 px-5 py-8 md:px-10">
            <!-- CONTENT WILL BE INJECTED HERE -->
            <?php if (isset($clientContent)): ?>
                <?= $clientContent ?>
            <?php endif; ?>
        </main>

        <footer class="mt-auto border-t border-colorPrimary">
            <div class="mx-auto max-w-[1440px] px-5 pb-10 pt-8 md:px-[82px]">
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

    <script src="../../public/js/pages.js"></script>
</body>

</html>