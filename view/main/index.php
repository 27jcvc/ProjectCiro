<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciro - Joieria</title>
    
    <link href="./public/src/output.css" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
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
    </style>
</head>

<!-- border-t border-brand-border/50 -->

<body class="bg-colorFons min-h-screen flex flex-col justify-between overflow-x-hidden">
    <!-- Enllaç per saltar al contingut (primer element en tabular) -->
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

            <!-- Con clases nativas de Tailwind -->
            <a href="index.php?action=login"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Iniciar sessió
            </a>

            <a href="index.php?action=register"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Crear compte
            </a>

            <!-- Cart Icon with badge -->
            <section class="relative cursor-pointer ml-1 p-1 group" aria-label="Carret de la compra">
                <i class="fa-solid fa-cart-shopping group-hover:text-colorPrimary transition-colors text-lg md:text-xl"
                    aria-hidden="true"></i>
                <!-- Text visible també sense CSS: identifica el número com els articles del carret -->
                <span class="sr-only">Articles al carret:</span>
                <span id="cart-badge"
                    class="absolute -top-1 -right-2 bg-colorPrimary text-colorBtnText font-bold w-4 h-4 rounded-full flex items-center justify-center border border-colorBorder">
                    0
                </span>
                <!-- Regió viva: anuncia els canvis al carret -->
                <p id="cart-status" class="sr-only" role="status" aria-live="polite"></p>
            </section>
        </nav>
    </header>

    <!-- MAIN CONTAINER -->
    <main id="contingut-principal" tabindex="-1"
        class="flex-grow flex flex-col items-center justify-center w-full focus:outline-none">

        <!-- HERO SECTION -->
    <section
            class="relative w-full text-center py-10 md:py-16 flex flex-col items-center justify-center min-h-[calc(100vh-80px)] border-b border-colorBorderDark/50">

            <!-- CIRO LOGO ARTWORK -->
            <!-- Poner un svg -->
            <div class="mb-6 flex flex-col items-center justify-center">
                <img src="./public/logo/logoNegre.png" alt="Logo de Ciro Jewelry"
                    class="w-48 h-auto md:w-64 object-contain text-colorTitol" />
            </div>
            </div>

            <!-- Tagline -->
            <p class="text-sm md:text-base text-colorTitol tracking-wide max-w-md mb-8">
                <!-- Tu esencia brilla en los pequeños detalles. -->
                La teva essència brilla en els petits detalls.
            </p>

            <!-- Tienda Button -->
            <a href="index.php?action=shop"
                class="inline-block bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-8 py-2 md:py-2.5 rounded-md transition-all shadow-sm text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Botiga
            </a>

                <!-- Scroll Down Chevron situado abajo del todo y centrado -->
                <div class="absolute bottom-6 left-1/2 -translate-x-1/2 cursor-pointer">
                    <a href="#qui-som" aria-label="Vés a la secció Qui Som"
                        class="inline-block text-colorPrimary opacity-80 hover:opacity-100 transition-opacity focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        <i class="fa-sharp fa-solid fa-chevron-down text-2xl animate-bounce" aria-hidden="true"></i>
                    </a>
                </div>

        </section>

        <!-- CHI SIAMO SECTION -->
        <section id="qui-som" class="rounded-xl w-full my-10 md:my-16 max-w-4xl px-4 md:px-0">
            <div
                class="border border-colorBorder md:border-2 rounded-xl overflow-hidden bg-brand-card/30 grid grid-cols-1 md:grid-cols-2 shadow-sm">

                <!-- Left Column: Content -->
                <div class="p-8 md:p-12 lg:p-14 flex flex-col justify-center space-y-5 
                    text-colorSubtitol
                    text-xs 
                    md:text-sm 
                    leading-relaxed">
                    <h2
                        class="font-serif italic text-2xl md:text-3xl lg:text-4xl text-colorTitol font-semibold tracking-tight">
                        Qui Som?
                    </h2>

                    <p>
                        Creiem que cada joia és molt més que un accessori: és una emoció que cal guardar, un
                        record que es porta a sobre, un vincle que travessa el temps.
                    </p>

                    <p>
                        La passió per la bellesa i l'atenció als detalls guien la nostra manera de viure la
                        joieria. Estimem l'elegància que parla de qui la porta i fa preciosos fins i tot els
                        petits moments.
                    </p>

                    <p>
                        Desitgem acompanyar-te en l'elecció d'una joia que et representi, per regalar a una
                        persona especial o per dedicar-te-la a tu mateix. Perquè el seu valor més autèntic és
                        la història que explicarà.
                    </p>
                </div>

                <!-- Right Column: Image -->
                <!-- TODO: añadir mas imagenes -->
                <div class="relative min-h-[300px] md:min-h-[440px] w-full overflow-hidden">
                    <img src="./public/images/imageIndex.jpg" alt="Elegant collaret de joies Ciro"
                        class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-700 motion-reduce:transition-none motion-reduce:transform-none" />
                </div>
            </div>
        </section>

    </main>


    <!-- FOOTER -->
    <footer class="w-full border-t border-colorBorderDark/50 mt-12 pt-12 pb-8 px-6 md:px-12">
        <div class="max-w-6xl mx-auto">

            <!-- 4 Column Footer Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 mb-12 text-xs md:text-sm">

                <!-- Column 1: Atención al Cliente -->
                <section class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Atención al Cliente</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Preguntes Freqüents (FAQ)</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Seguiment de comandes</a>
                        </li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Política de devolucions i
                                reemborsaments</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Informació d'enviaments i
                                terminis de lliurament</a></li>
                        <li class="pt-1"><a href="#"
                                class="hover:text-colorPrimary-hover transition-colors leading-relaxed block">Contacte:
                                Correu de suport, telèfon o accés directe a WhatsApp/Xat.</a></li>
                    </ul>
                </section>

                <!-- Column 2: Confianza y Seguridad -->
                <section class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Confiança i Seguretat</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Mètodes de pagament acceptats</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Empreses de transport</a>
                        </li>
                    </ul>
                </section>

                <!-- Column 3: Información Legal y Corporativa -->
                <section class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Informació Legal i Corporativa
                    </h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Termes i condicions</a>
                        </li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Política de privacitat i
                                Avís legal</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Configuració / Política de
                                cookies</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Sobre nosaltres / La nostra
                                història</a></li>
                    </ul>
                </section>

                <!-- Column 4: Navegación y Localización -->
                <section class="space-y-3">
                    <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Navegació i Localització</h3>
                    <ul class="space-y-2 text-colorSubtitol text-xs">
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Selector d'idioma i moneda</a></li>
                        <li><a href="#" class="hover:text-colorPrimary-hover transition-colors">Cercador de botigues físiques</a></li>
                    </ul>
                </section>

            </div>

            <!-- Mapa del lloc: segona via de navegació cap a les pàgines del lloc -->
            <nav aria-label="Mapa del lloc" class="pt-6 border-t border-colorBorderDark/40">
                <h3 class="font-medium text-sm md:text-base text-colorTitol mb-3">Mapa del lloc</h3>
                <ul class="flex flex-wrap gap-4 text-xs text-colorSubtitol">
                    <li><a href="index.php?action=home" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici</a></li>
                    <li><a href="index.php?action=shop" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Botiga</a></li>
                    <li><a href="index.php?action=login" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici de sessió</a></li>
                    <li><a href="index.php?action=register" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Crear compte</a></li>
                </ul>
            </nav>

            <!-- Línia inferior del peu -->
            <div
                class="mt-12 pt-6 border-t border-colorBorderDark/40 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-brand-muted">
                <p class="text-colorTitol">
                    © 2024 Ciro. Tots els drets reservats.
                </p>

                <!-- Icones de xarxes socials -->
                <ul class="flex items-center space-x-4 text-base text-colorTitol">
                    <li>
                        <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="X / Twitter">
                            <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="Instagram">
                            <i class="fa-brands fa-instagram" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="YouTube">
                            <i class="fa-brands fa-youtube" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="hover:text-colorPrimary-hover transition-colors" aria-label="LinkedIn">
                            <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </footer>

</body>

</html>