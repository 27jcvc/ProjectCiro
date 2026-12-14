<?php
/**
 * Contacto - Página de contacto
 */
?>
<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciro - Contacte</title>

    <!-- FIX: ruta relativa incorrecta al servirse mediante index.php (../../public salía del proyecto). -->
    <link href="./public/src/output.css" rel="stylesheet">
    <script src="./public/js/shop.js?v=<?= filemtime(__DIR__ . '/../../public/js/shop.js') ?>" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap"
        rel="stylesheet">

    <style>
        .visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .skip-link { position: absolute; top: -100px; left: 0.5rem; z-index: 50; padding: 0.5rem 1rem; background: #fff; color: #000; text-decoration: underline; border-radius: 0.25rem; outline: 2px solid currentColor; outline-offset: 2px; }
        .skip-link:focus { top: 0.5rem; }
        .form-message { margin-top: .75rem; padding: .5rem .75rem; border: 1px solid #1d5c2a; border-radius: .5rem; font-size: .8125rem; color: #1d5c2a; background: #edf7ef; }
        .form-message[hidden] { display: none; }
    </style>
</head>

<body class="bg-colorFons min-h-screen flex flex-col justify-between overflow-x-hidden">
    <a href="#contingut-principal" class="skip-link">Saltar al contingut principal</a>

    <!-- HEADER / NAVIGATION -->
    <header class="w-full px-6 py-3 md:px-12 flex items-center justify-between gap-4 border-b border-colorLine">
        <a href="index.php?action=home" aria-label="Ciro, joieria: inici" class="shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary rounded-sm">
            <img src="./public/logo/logoNegre.png" alt="Ciro, joieria" class="h-12 md:h-14 w-auto object-contain" />
        </a>

        <div class="flex items-center gap-3 md:gap-6 text-xs md:text-sm font-medium">
            <nav aria-label="Navegació principal" class="flex items-center gap-3 md:gap-6">
                <a href="index.php?action=shop"
                    class="text-colorTitol hover:text-colorPrimary transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Botiga</a>
                <a href="index.php?action=home#qui-som" id="nav-qui-som"
                    class="text-colorTitol hover:text-colorPrimary transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Qui som?</a>
                <a href="index.php?action=contacto" aria-current="page"
                    class="text-colorTitol underline underline-offset-8 decoration-colorPrimary decoration-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Contacte</a>
                <a href="index.php?action=login"
                    class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-2 rounded-md transition-colors text-xs md:text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Iniciar sessió</a>
                <a href="index.php?action=register"
                    class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-2 rounded-md transition-colors text-xs md:text-sm font-medium focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Crear compte</a>
            </nav>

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

    <main id="contingut-principal" class="flex-grow w-full px-4 py-10 md:py-12">
        <div class="max-w-2xl mx-auto text-center mb-8">
            <h1 class="text-2xl md:text-3xl font-medium text-colorTitol">Parlem de la teva joia</h1>
            <p class="text-sm text-colorSubtitol mt-2">Envia'ns un dubte o demana una joia feta a mida.</p>
        </div>

        <div class="max-w-2xl mx-auto bg-white rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex gap-3 mb-6" role="group" aria-label="Tipus de sol·licitud">
                <button type="button" id="tab-dubte" aria-pressed="false"
                    class="flex-1 px-4 py-2 rounded-lg border text-sm font-medium transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Tinc un dubte</button>
                <button type="button" id="tab-custom" aria-pressed="true"
                    class="flex-1 px-4 py-2 rounded-lg border text-sm font-medium transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 bg-colorPrimary text-colorBtnText border-colorPrimary">Joia personalitzada</button>
            </div>

            <form id="contact-form" class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                <div>
                    <label for="nom" class="block text-xs text-colorTitol mb-1 font-medium">Nom</label>
                    <input type="text" id="nom" name="nom" required autocomplete="name" placeholder="El teu nom"
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder">
                </div>
                <div>
                    <label for="email" class="block text-xs text-colorTitol mb-1 font-medium">Correu electrònic</label>
                    <input type="email" id="email" name="email" required autocomplete="email" placeholder="nom@correu.com"
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder">
                </div>

                <div data-custom>
                    <label for="tipus" class="block text-xs text-colorTitol mb-1 font-medium">Tipus de joia</label>
                    <select id="tipus" name="tipus"
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder">
                        <option value="">Selecciona el tipus de joia</option>
                        <option>Anell</option><option>Collaret</option><option>Braçalet</option><option>Arracades</option><option>Penjoll</option>
                    </select>
                </div>
                <div data-custom>
                    <label for="material" class="block text-xs text-colorTitol mb-1 font-medium">Material</label>
                    <input type="text" id="material" name="material" placeholder="Or, plata, or rosa..."
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder">
                </div>
                <div data-custom class="sm:col-span-2">
                    <label for="pressupost" class="block text-xs text-colorTitol mb-1 font-medium">Pressupost aproximat</label>
                    <input type="number" min="0" id="pressupost" name="pressupost" placeholder="€"
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder">
                </div>

                <div class="sm:col-span-2">
                    <label for="missatge" id="missatge-label" class="block text-xs text-colorTitol mb-1 font-medium">Explica'ns la teva idea</label>
                    <textarea id="missatge" name="missatge" rows="4" required placeholder="Mida, pedres, gravat, data en què la necessites..."
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder"></textarea>
                </div>

                <div data-custom class="sm:col-span-2">
                    <label for="referencia" class="text-xs text-colorPrimary cursor-pointer hover:underline">+ Adjunta una imatge de referència (opcional)</label>
                    <input type="file" id="referencia" name="referencia" accept="image/*"
                        class="block mt-1 text-xs text-colorSubtitol">
                </div>

                <div class="sm:col-span-2">
                    <button type="submit"
                        class="w-full bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-sm font-medium px-6 py-3 rounded-lg transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        Enviar sol·licitud
                    </button>
                    <p id="form-ok" class="form-message" role="status" hidden>Gràcies! Hem rebut la teva sol·licitud i et respondrem aviat.</p>
                </div>
            </form>
        </div>
    </main>

    <!-- PEU DE PÀGINA -->
    <footer class="w-full border-t border-colorBorder mt-12 pt-12 pb-8 px-6 md:px-12">
        <div class="max-w-6xl mx-auto">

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

            <!-- Mapa del lloc -->
            <nav aria-label="Mapa del lloc" class="pt-6 border-t border-colorBorder/60">
                <h3 class="font-normal text-base md:text-lg text-colorTitol mb-3">Mapa del lloc</h3>
                <ul class="flex flex-wrap gap-4 text-sm text-colorSubtitol">
                    <li><a href="index.php?action=home" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici</a></li>
                    <li><a href="index.php?action=shop" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Botiga</a></li>
                    <li><a href="index.php?action=login" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici de sessió</a></li>
                    <li><a href="index.php?action=register" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Crear compte</a></li>
                </ul>
            </nav>

            <!-- Línia inferior del peu -->
            <div class="mt-12 pt-6 border-t border-colorBorder/60 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-brand-muted">
                <p class="text-colorTitol">© 2026 Ciro. Tots els drets reservats.</p>

                <ul class="flex items-center space-x-4 text-base text-colorTitol">
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter" aria-hidden="true"></i></a></li>
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="Instagram"><i class="fa-brands fa-instagram" aria-hidden="true"></i></a></li>
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="YouTube"><i class="fa-brands fa-youtube" aria-hidden="true"></i></a></li>
                    <li><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="LinkedIn"><i class="fa-brands fa-linkedin" aria-hidden="true"></i></a></li>
                </ul>
            </div>

        </div>
    </footer>

    <script>
        (function () {
            var tabs = { dubte: document.getElementById('tab-dubte'), custom: document.getElementById('tab-custom') };
            var customFields = document.querySelectorAll('[data-custom]');
            var label = document.getElementById('missatge-label');
            var on = ['bg-colorPrimary', 'text-colorBtnText', 'border-colorPrimary'];
            var off = ['bg-white', 'text-colorTitol', 'border-colorBorderDark'];
            function setMode(mode) {
                var custom = mode === 'custom';
                Object.keys(tabs).forEach(function (k) {
                    var active = k === mode;
                    tabs[k].setAttribute('aria-pressed', String(active));
                    on.forEach(function (c) { tabs[k].classList.toggle(c, active); });
                    off.forEach(function (c) { tabs[k].classList.toggle(c, !active); });
                });
                customFields.forEach(function (el) { el.hidden = !custom; });
                label.textContent = custom ? "Explica'ns la teva idea" : "Explica'ns el teu dubte";
            }
            tabs.dubte.addEventListener('click', function () { setMode('dubte'); });
            tabs.custom.addEventListener('click', function () { setMode('custom'); });
        })();
    </script>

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

</body>

</html>
