<?php
/**
 * Tienda Favoritos Login - Página para guardar favoritos sin sesión
 */
?>
<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciro - Preferits</title>

    <!-- FIX: ruta relativa incorrecta al servirse mediante index.php (../../public salía del proyecto). -->
    <link href="./public/src/output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        .visually-hidden { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .skip-link { position: absolute; top: -100px; left: 0.5rem; z-index: 50; padding: 0.5rem 1rem; background: #fff; color: #000; text-decoration: underline; border-radius: 0.25rem; outline: 2px solid currentColor; outline-offset: 2px; }
        .skip-link:focus { top: 0.5rem; }
        .sort-option input:focus + span { outline: 2px solid #5C1D24; outline-offset: 2px; }
    </style>
    <link rel="stylesheet" href="./public/css/commerce.css">
</head>

<body class="bg-colorFons min-h-screen flex flex-col justify-between overflow-x-hidden">
    <a href="#contingut-principal" class="skip-link">Saltar al contingut principal</a>

    <header class="w-full px-6 py-6 md:px-12 flex justify-end items-center gap-4 md:gap-6 text-xs md:text-sm font-medium">
        <nav aria-label="Navegació principal" class="flex items-center gap-4 md:gap-6">
            <a href="#qui-som" class="text-colorTitol hover:text-colorPrimary-hover transition-colors mr-2 rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Qui som?</a>
            <a href="index.php?action=login" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Iniciar sessió</a>
            <a href="index.php?action=register" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Crear compte</a>
            <div class="relative cursor-pointer ml-1 p-1 group" title="Carrito">
                <span class="commerce-icon commerce-cart group-hover:text-colorPrimary transition-colors text-lg md:text-xl" aria-hidden="true"></span>
                <span id="cart-badge" class="absolute -top-1 -right-2 bg-colorPrimary text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border border-colorBorder">0</span>
            </div>
        </nav>
    </header>

    <main id="contingut-principal" class="flex-grow">
        <section class="w-full max-w-6xl mx-auto px-4 py-12 md:px-8">
            <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button type="button" aria-label="Filtres" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white w-9 h-9 rounded-full flex items-center justify-center transition-colors"><i class="fa-solid fa-bars"></i></button>
                    <div class="relative flex-grow sm:flex-grow-0">
                        <input type="text" placeholder="Search" class="bg-colorPrimary text-white placeholder-white/70 text-xs rounded-full px-4 py-2 pr-8 w-full sm:w-44 focus:outline-none focus:ring-1 focus:ring-colorPrimary">
                        <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-white/70 text-xs"></i>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="cursor-pointer"><input type="checkbox" name="sort" value="new" class="peer hidden" checked><span class="bg-colorPrimary/10 text-colorPrimary hover:bg-colorPrimary-hover hover:text-white peer-checked:bg-colorPrimary peer-checked:text-white px-3 py-1.5 rounded-md font-medium transition-colors inline-flex items-center gap-1.5"><i class="fa-solid fa-check text-[10px]"></i> New</span></label>
                    <label class="cursor-pointer"><input type="checkbox" name="sort" value="price-asc" class="peer hidden"><span class="bg-colorPrimary/10 text-colorPrimary hover:bg-colorPrimary-hover hover:text-white peer-checked:bg-colorPrimary peer-checked:text-white px-3 py-1.5 rounded-md font-medium transition-colors">Preu ascendent</span></label>
                    <label class="cursor-pointer"><input type="checkbox" name="sort" value="price-desc" class="peer hidden"><span class="bg-colorPrimary/10 text-colorPrimary hover:bg-colorPrimary-hover hover:text-white peer-checked:bg-colorPrimary peer-checked:text-white px-3 py-1.5 rounded-md font-medium transition-colors">Preu descendent</span></label>
                    <label class="cursor-pointer"><input type="checkbox" name="sort" value="rating" class="peer hidden" checked><span class="bg-colorPrimary/10 text-colorPrimary hover:bg-colorPrimary-hover hover:text-white peer-checked:bg-colorPrimary peer-checked:text-white px-3 py-1.5 rounded-md font-medium transition-colors">Puntuació</span></label>
                </div>
            </div>

            <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-10" aria-label="Productes">
                <article class="flex flex-col items-start group">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <div class="w-full h-full flex items-center justify-center text-white">Imatge producte</div>
                        <button type="button" class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105" aria-label="Afegir a preferits"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button>
                    </div>
                    <button type="button" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">Afegir a la cesta</button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">Anillo Solitario Diamond Sparkle</h3>
                    <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1">450,00 €</p>
                </article>

                <article class="flex flex-col items-start group">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <div class="w-full h-full flex items-center justify-center text-white">Imatge producte</div>
                        <button type="button" class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105" aria-label="Afegir a preferits"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button>
                    </div>
                    <button type="button" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">Afegir a la cesta</button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">Pulsera Rígida Titanio Black</h3>
                    <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1">290,00 €</p>
                </article>

                <article class="flex flex-col items-start group">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <div class="w-full h-full flex items-center justify-center text-white">Imatge producte</div>
                        <button type="button" class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105" aria-label="Afegir a preferits"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button>
                    </div>
                    <button type="button" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">Afegir a la cesta</button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">Anillo Compromiso Gold Royale</h3>
                    <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1">1.250,00 €</p>
                </article>

                <article class="flex flex-col items-start group">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <div class="w-full h-full flex items-center justify-center text-white">Imatge producte</div>
                        <button type="button" class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105" aria-label="Afegir a preferits"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button>
                    </div>
                    <button type="button" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">Afegir a la cesta</button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">Pendientes Hoop Silver Classic</h3>
                    <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1">120,00 €</p>
                </article>

                <article class="flex flex-col items-start group">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <div class="w-full h-full flex items-center justify-center text-white">Imatge producte</div>
                        <button type="button" class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105" aria-label="Afegir a preferits"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button>
                    </div>
                    <button type="button" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">Afegir a la cesta</button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">Colgante Medalla Rose Gold</h3>
                    <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1"><s class="text-muted/80">380,00 €</s> <b class="font-medium text-colorPrimary">323,00 €</b></p>
                </article>

                <article class="flex flex-col items-start group">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <div class="w-full h-full flex items-center justify-center text-white">Imatge producte</div>
                        <button type="button" class="absolute right-3 top-3 flex size-9 items-center justify-center rounded-full bg-white text-colorPrimary transition-transform hover:scale-105" aria-label="Afegir a preferits"><span class="commerce-icon commerce-heart" aria-hidden="true"></span></button>
                    </div>
                    <button type="button" class="bg-colorPrimary hover:bg-colorPrimary-hover text-white text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer">Afegir a la cesta</button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">Gargantilla Perlas Cultivadas</h3>
                    <p class="text-colorSubtitul text-xs md:text-sm font-medium mt-1">580,00 €</p>
                </article>
            </section>

            <nav class="mt-12 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs" aria-label="Paginació">
                <div><label class="relative inline-flex"><span class="sr-only">Articles per pàgina</span><select class="appearance-none bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-1.5 pr-8 rounded-md font-medium cursor-pointer focus:outline-none"><option>6</option><option>12</option><option>24</option></select><i class="fa-solid fa-chevron-down absolute right-2.5 top-2.5 text-white text-[10px] pointer-events-none"></i></label></div>
                <div class="flex items-center gap-2">
                    <a href="#" class="inline-flex items-center gap-2 rounded-md border border-colorPrimary px-4 py-1.5 text-sm text-colorPrimary transition-colors hover:bg-colorPrimary hover:text-white"><i class="fa-solid fa-arrow-left text-xs"></i> Anterior</a>
                    <a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover" aria-current="page">1</a>
                    <a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">2</a>
                    <a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">3</a>
                    <a href="#" class="flex size-8 items-center justify-center rounded-md bg-colorPrimary text-sm text-white transition-colors hover:bg-colorPrimary-hover">…</a>
                    <a href="#" class="inline-flex items-center gap-2 rounded-md bg-colorPrimary px-4 py-1.5 text-sm text-white transition-colors hover:bg-colorPrimary-hover">Següent <i class="fa-solid fa-arrow-right text-xs"></i></a>
                </div>
            </nav>
        </section>
    </main>

    <footer class="w-full border-t border-colorBorderDark/50 mt-12 pt-12 pb-8 px-6 md:px-12">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-12 text-xs md:text-sm">
                <div class="space-y-3"><h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Atención al Cliente</h3><ul class="space-y-2 text-colorSubtitol text-xs"><li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Preguntas Frecuentes (FAQ)</a></li><li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Política de devoluciones y reembolsos</a></li><li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Información de envíos y tiempos de entrega</a></li><li class="pt-1"><a href="#" class="hover:text-colorPrimary-hover transition-colors leading-relaxed block">Contacto: Correo de soporte, teléfono o acceso directo a WhatsApp/Chat.</a></li></ul></div>
                <div class="space-y-3"><h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Confianza y Seguridad</h3><ul class="space-y-2 text-colorSubtitol text-xs"><li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Métodos de pago aceptados</a></li><li><a href="#" class="hover:text-brand-burgundy transition-colors">Empresas de transporte</a></li></ul></div>
                <div class="space-y-3"><h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Información Legal y Corporativa</h3><ul class="space-y-2 text-colorSubtitol text-xs"><li><a href="#" class="hover:text-brand-burgundy transition-colors">Términos y condiciones</a></li><li><a href="#" class="hover:text-brand-burgundy transition-colors">Política de privacidad y Aviso legal</a></li><li><a href="#" class="hover:text-brand-burgundy transition-colors">Configuración / Política de cookies</a></li><li><a href="#" class="hover:text-brand-burgundy transition-colors">Sobre nosotros / Nuestra historia</a></li></ul></div>
                <div class="space-y-3"><h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Navegación y Localización</h3><ul class="space-y-2 text-colorSubtitol text-xs"><li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Selector de idioma y moneda</a></li><li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Buscador de tiendas físicas</a></li></ul></div>
            </div>
            <div class="pt-6 border-t border-colorBorderDark/40 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-brand-muted"><div class="text-colorTitol">© 2024 Ciro. Todos los derechos reservados.</div><div class="flex items-center space-x-4 text-base text-colorTitol"><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a><a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a></div></div>
        </div>
    </footer>

    <!-- Modal Login Prompt -->
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="fav-modal-title">
        <div class="w-full max-w-md rounded-2xl bg-white p-8 text-center shadow-xl">
            <h2 id="fav-modal-title" class="text-2xl font-medium italic text-colorTitol mb-4">Guarda els teus preferits</h2>
            <p class="text-colorSubtitul mb-6">Inicia sessió o crea un compte per desar les joies que t'agraden i trobar-les quan vulguis.</p>
            <a href="index.php?action=login" class="block w-full bg-colorPrimary hover:bg-colorPrimary-hover text-white py-3 rounded-lg font-medium mb-3">Iniciar sessió</a>
            <a href="index.php?action=register" class="block w-full border border-colorBorder bg-white hover:bg-brand-card/30 text-colorTitol py-3 rounded-lg font-medium mb-3">Crear compte</a>
            <a href="index.php?action=home_productes" class="text-sm text-colorPrimary hover:underline">Continuar sense compte</a>
        </div>
    </div>
</body>
</html>
