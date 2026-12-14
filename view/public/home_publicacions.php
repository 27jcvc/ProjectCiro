<?php
/**
 * Home Publicacions - Página de inicio pública
 */
?>
<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciro - Joieria</title>

    <!-- FIX: ruta relativa incorrecta al servirse mediante index.php (../../public salía del proyecto). -->
    <link href="./public/src/output.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <style>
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

        .sort-option input:focus + span {
            outline: 2px solid #5C1D24;
            outline-offset: 2px;
        }
    </style>
    <link rel="stylesheet" href="./public/css/commerce.css">
</head>

<body class="bg-colorFons min-h-screen flex flex-col justify-between overflow-x-hidden">
    <a href="#contingut-principal" class="skip-link">
        Saltar al contingut principal
    </a>

    <!-- HEADER / NAVIGATION -->
    <header
        class="w-full px-6 py-6 md:px-12 flex justify-end items-center gap-4 md:gap-6 text-xs md:text-sm font-medium">
        <nav aria-label="Navegació principal" class="flex items-center gap-4 md:gap-6">
            <a href="#qui-som"
                class="text-colorTitol hover:text-colorPrimary-hover transition-colors mr-2 rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Qui som?</a>

            <a href="index.php?action=login"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Iniciar sessió
            </a>

            <a href="index.php?action=register"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Crear compte
            </a>

            <div class="relative cursor-pointer ml-1 p-1 group" title="Carrito de compras">
                <span class="commerce-icon commerce-cart group-hover:text-colorPrimary transition-colors text-lg md:text-xl" aria-hidden="true"></span>
                <span id="cart-badge"
                    class="absolute -top-1 -right-2 bg-colorPrimary text-white text-[10px] font-bold w-4 h-4 rounded-full flex items-center justify-center border border-colorBorder">
                    0
                </span>
            </div>
        </nav>
    </header>

    <main id="contingut-principal" class="flex-grow flex flex-col items-center justify-center w-full">

        <!-- HERO SECTION -->
        <section
            class="relative w-full text-center py-10 md:py-16 flex flex-col items-center justify-center min-h-[calc(100vh-80px)] border-b border-colorBorderDark/50">

            <div class="mb-6 flex flex-col items-center justify-center">
                <img src="./public/logo/logoNegre.png" alt="Logo de Ciro Jewelry"
                    class="w-48 h-auto md:w-64 object-contain text-colorTitol" />
            </div>

            <p class="text-sm md:text-base text-colorTitol tracking-wide max-w-md mb-8">
                La teva essència brilla en els petits detalls.
            </p>

            <a href="index.php?action=shop"
                class="inline-block bg-colorPrimary hover:bg-colorPrimary-hover text-white px-8 py-2 md:py-2.5 rounded-md transition-all shadow-sm text-sm">
                Botiga
            </a>

            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 cursor-pointer">
                <a href="#qui-som" aria-label="Ir a sección Qui som"
                    class="inline-block text-colorPrimary opacity-80 hover:opacity-100 transition-opacity">
                    <i class="fa-sharp fa-solid fa-chevron-down text-2xl animate-bounce"></i>
                </a>
            </div>
        </section>

        <!-- QUI SOM SECTION -->
        <section id="qui-som" class="rounded-xl w-full my-10 md:my-16 max-w-4xl px-4 md:px-0">
            <div
                class="border border-colorBorder md:border-2 rounded-xl overflow-hidden bg-brand-card/30 grid grid-cols-1 md:grid-cols-2 shadow-sm">

                <div class="p-8 md:p-12 lg:p-14 flex flex-col justify-center space-y-5 text-colorSubtitol text-xs md:text-sm leading-relaxed">
                    <h2 class="font-serif italic text-2xl md:text-3xl lg:text-4xl text-colorTitol font-semibold tracking-tight">
                        Qui som
                    </h2>

                    <p>
                        Creiem que cada joia és molt més que un accessori: és una emoció per guardar, un record per portar amb tu, un vincle que travessa el temps.
                    </p>

                    <p>
                        La passió per la bellesa i l'atenció als detalls guien la nostra manera de viure la joieria. Estimem l'elegància que parla de qui la porta i fa preciosos els petits moments.
                    </p>

                    <p>
                        Volem acompanyar-te a triar una joia que et representi, per regalar a algú especial o per dedicar-te-la. Perquè el seu valor més autèntic és la història que explicarà.
                    </p>
                </div>

                <div class="relative min-h-[300px] md:min-h-[440px] w-full overflow-hidden">
                    <img src="./public/images/imageIndex.jpg" alt="Elegante gargantilla de joyas Ciro"
                        class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-700" />
                </div>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
    <footer class="w-full border-t border-colorBorderDark/50 mt-12 pt-12 pb-8 px-6 md:px-12">
        <div class="max-w-6xl mx-auto">

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-12 text-xs md:text-sm">

                <div class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Atención al Cliente</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Preguntas Frecuentes (FAQ)</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Seguimiento de pedidos</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Política de devoluciones y reembolsos</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Información de envíos y tiempos de entrega</a></li>
                        <li class="pt-1"><a href="#" class="hover:text-colorPrimary-hover transition-colors leading-relaxed block">Contacto: Correo de soporte, teléfono o acceso directo a WhatsApp/Chat.</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Confianza y Seguridad</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Métodos de pago aceptados</a></li>
                        <li><a href="#" class="hover:text-brand-burgundy transition-colors">Empresas de transporte</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Información Legal y Corporativa</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-brand-burgundy transition-colors">Términos y condiciones</a></li>
                        <li><a href="#" class="hover:text-brand-burgundy transition-colors">Política de privacidad y Aviso legal</a></li>
                        <li><a href="#" class="hover:text-brand-burgundy transition-colors">Configuración / Política de cookies</a></li>
                        <li><a href="#" class="hover:text-brand-burgundy transition-colors">Sobre nosotros / Nuestra historia</a></li>
                    </ul>
                </div>

                <div class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Navegación y Localización</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Selector de idioma y moneda</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Buscador de tiendas físicas</a></li>
                    </ul>
                </div>

            </div>

            <div class="pt-6 border-t border-colorBorderDark/40 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-brand-muted">
                <div class="text-colorTitol">© 2024 Ciro. Todos los derechos reservados.</div>

                <div class="flex items-center space-x-4 text-base text-colorTitol">
                    <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
                    <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
                </div>
            </div>

        </div>
    </footer>

</body>

</html>
