

<!DOCTYPE html>
<html lang="ca" class="scroll-smooth motion-reduce:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ciro - Joieria</title>

    <script src="./public/js/shop.js"></script>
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

<body class="bg-colorFons min-h-screen flex flex-col justify-between overflow-x-hidden">
    <!-- Enllaç per saltar al contingut (primer element en tabular) -->
    <a href="#contingut-principal" class="skip-link">
        Saltar al contingut principal
    </a>

    <!-- HEADER / NAVIGATION -->
    <header
        class="w-full px-6 py-6 md:px-12 flex justify-end items-center gap-4 md:gap-6 text-xs md:text-sm font-medium">
        <nav aria-label="Navegació principal" class="flex items-center gap-4 md:gap-6">
            <a href="index.php?action=home#qui-som"
                class="text-colorTitol hover:text-colorPrimary-hover transition-colors mr-2 rounded-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Qui som?</a>

            <!-- Con clases nativas de Tailwind -->
            <a href="index.php?action=login"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Iniciar sessió
            </a>

            <a href="index.php?action=register"
                class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-4 py-2 rounded-md transition-all shadow-sm text-xs md:text-sm font-normal focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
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

    <!-- MAIN CONTENT (CONTROLS I BOTIGA) -->
    <main id="contingut-principal" tabindex="-1"
        class="flex-grow p-4 md:p-8 lg:p-10 max-w-6xl mx-auto w-full focus:outline-none">

        <h1 class="visually-hidden">Ciro - Catàleg de joieria</h1>

        <!-- BARRA DE FILTRES I CERCA -->
        <div class="flex flex-col md:flex-row gap-4 justify-between items-stretch md:items-center mb-8">

            <!-- Esquerra: menú de filtres + cercador -->
            <div class="flex items-center gap-3">
                <button type="button"
                    class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText w-9 h-9 rounded-full flex items-center justify-center transition-colors text-sm cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                    aria-label="Filtres">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>

                <div class="relative flex-grow sm:flex-grow-0">
                    <input type="search" placeholder="Cerca" id="search-input" aria-label="Cercar productes" autocomplete="off"
                        class="bg-colorPrimary text-colorBtnText placeholder-colorBtnText/70 text-xs rounded-full px-4 py-2 pr-8 w-full sm:w-44 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                    <i class="fa-solid fa-magnifying-glass absolute right-3 top-2.5 text-colorBtnText/70 text-xs"
                        aria-hidden="true"></i>
                </div>
            </div>

            <!-- Dreta: botons d'ordenació (checkboxes) -->
            <fieldset class="flex flex-wrap items-center gap-2 text-xs">
                <legend class="visually-hidden">Ordenar per</legend>

                <!-- Opció: Novetats -->
                <label class="cursor-pointer sort-option">
                    <input type="checkbox" name="sort" value="id" class="peer visually-hidden" checked data-order="DESC">

                    <span class="bg-colorPrimary/10 
                text-colorPrimary 
                hover:bg-colorPrimary-hover 
                hover:text-colorBtnText 
                peer-checked:bg-colorPrimary 
                peer-checked:text-colorBtnText 
                peer-focus-visible:ring-2
                peer-focus-visible:ring-colorPrimary
                peer-focus-visible:ring-offset-2
                px-3 py-1.5 
                rounded-md font-medium 
                transition-colors 
                inline-flex 
                items-center gap-1.5">
                        Novetats
                    </span>
                </label>

                <!-- Opció: Preu ascendent -->
                <label class="cursor-pointer sort-option">
                    <input type="checkbox" name="sort" value="preu" class="peer visually-hidden" data-order="ASC">
                    <span class=" bg-colorPrimary/10
                                    text-colorPrimary
                                    hover:bg-colorPrimary-hover
                                    hover:text-colorBtnText
                                    peer-checked:bg-colorPrimary 
                                    peer-checked:text-colorBtnText 
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-colorPrimary
                                    peer-focus-visible:ring-offset-2
                                    px-3 
                                    py-1.5 
                                    rounded-md 
                                    font-medium 
                                    transition-colors
                                    inline-block">
                        Preu ascendent
                    </span>
                </label>

                <!-- Opció: Preu descendent -->
                <label class="cursor-pointer sort-option">
                    <input type="checkbox" name="sort" value="preu" class="peer visually-hidden" data-order="DESC">
                    <span class=" bg-colorPrimary/10
                                    text-colorPrimary   
                                    hover:bg-colorPrimary-hover
                                    hover:text-colorBtnText
                                    peer-checked:bg-colorPrimary 
                                    peer-checked:text-colorBtnText 
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-colorPrimary
                                    peer-focus-visible:ring-offset-2
                                    px-3 
                                    py-1.5 
                                    rounded-md 
                                    font-medium 
                                    transition-colors
                                    inline-block">
                        Preu descendent
                    </span>
                </label>

                <!-- Opció: Puntuació -->
                <label class="cursor-pointer sort-option">
                    <input type="checkbox" name="sort" value="titol" class="peer visually-hidden" checked data-order="ASC">
                    <span class="bg-colorPrimary/10
                                    text-colorPrimary
                                    hover:bg-colorPrimary-hover
                                    hover:text-colorBtnText
                                    peer-checked:bg-colorPrimary 
                                    peer-checked:text-colorBtnText 
                                    peer-focus-visible:ring-2
                                    peer-focus-visible:ring-colorPrimary
                                    peer-focus-visible:ring-offset-2
                                    px-3 
                                    py-1.5 
                                    rounded-md 
                                    font-medium 
                                    transition-colors
                                    inline-block">
                        Puntuació
                    </span>
                </label>
            </fieldset>
        </div>

        <h2 class="visually-hidden">Productes</h2>

        <!-- GRID DE PRODUCTES (3 COLUMNES A ESCRIPTORI) -->
        <div id="articles-container">
            <!-- Loader -->
            <div id="articles-loader" class="flex justify-center py-12" style="display: none;">
                <div class="flex items-center gap-3 text-colorPrimary">
                    <i class="fa-solid fa-spinner fa-spin text-2xl" aria-hidden="true"></i>
                    <span>Carregant articles...</span>
                </div>
            </div>

            <!-- Grid de articles -->
            <div id="articles-grid" role="list" aria-label="Catàleg de joies">
                <?= carregarArticles(); ?>
            </div>
        </div>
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
            <div class="mt-12 pt-6 border-t border-colorBorderDark/40 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-brand-muted">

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