<?php /* Formulario de alta. Las comprobaciones del navegador ayudan a corregir errores y el servidor valida la solicitud. */ ?>
<!DOCTYPE html>
<html lang="ca" class="h-full">

<head>
<?php /* Incluye el enlace al icono de la pestaña. Cambiarlo en Favicon.php actualiza todas las páginas. */ ?>
    <?php require __DIR__ . '/../shared/Favicon.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar-me - Ciro</title>

    <link href="./public/src/output.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&display=swap"
        rel="stylesheet">
<?php /* filemtime lee la última modificación del archivo en el servidor. Al cambiar el valor de ?v=,
   el navegador solicita la versión nueva. */ ?>
    <script src="./public/js/forms.js?v=<?= filemtime(__DIR__ . '/../../public/js/forms.js') ?>" defer></script>

    <!-- Estils dels missatges de validació (no depenen de recompilar Tailwind) -->
    <link rel="stylesheet" href="./public/css/auth.css?v=<?= filemtime(__DIR__ . '/../../public/css/auth.css') ?>">
<?php /* Carga los estilos y el script del menú de cuenta que se mostrará en la cabecera. */ ?>
    <?php require __DIR__ . '/../shared/AccountAssets.php'; ?>
</head>

<body class="min-h-screen flex flex-col justify-between bg-colorFons text-colorTitol">

    <!-- Enllaç per saltar al contingut (primer element en tabular) -->
    <a href="#formulari"
        class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-white focus:text-colorTitol focus:px-4 focus:py-2 focus:rounded focus:underline focus:outline-none focus:ring-2 focus:ring-colorPrimary">
        Saltar al contingut principal
    </a>

    <!-- HEADER / NAVIGATION -->
    <header class="w-full px-6 py-3 md:px-12 flex items-center justify-between gap-4 border-b border-colorLine">
        <a href="index.php?action=home" aria-label="Ciro, joieria: inici" class="shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary rounded-sm">
            <img src="./public/logo/logoNegre.png" alt="Ciro, joieria" class="h-12 md:h-14 w-auto object-contain" />
        </a>
        <nav aria-label="Navegació principal" class="flex items-center gap-4 md:gap-6 text-xs md:text-sm font-medium">
            <a href="index.php?action=contacto" class="text-colorTitol hover:text-colorPrimary transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Contacte</a>
            <a href="index.php?action=home" class="text-colorTitol hover:text-colorPrimary underline underline-offset-4 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">Tornar al inici</a>
<?php /* Inserta el menú de la cuenta en la cabecera que está usando el visitante. */ ?>
        <?php if (!empty($viewer['id'])) require __DIR__ . '/../shared/AccountMenu.php'; ?>
        </nav>
    </header>

    <!-- MAIN CONTENT / REGISTRATION SECTION -->
    <main class="flex-grow flex items-center justify-center px-4 py-8 md:py-12">
        <section class="max-w-4xl w-full grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12 items-stretch">

            <!-- LEFT COLUMN: FORM CARD -->
            <section
                class="border border-colorBorder rounded-xl p-8 md:p-12 flex flex-col justify-center min-h-[420px]">
                <h1 class="text-2xl md:text-3xl font-sans italic font-semibold text-colorTitol mb-6">
                    Registrar-me
                </h1>

                <!-- MOSTRAR ERRORES SI LOS HAY -->
                <?php if (!empty($registerErrors)): ?>
                    <div class="form-message" data-state="error" role="alert">
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach ($registerErrors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="index.php?action=register" method="post" class="space-y-3.5" id="formulari" novalidate>
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">

                    <!-- Nom -->
                    <div>
                        <label for="nom" class="block text-xs text-colorTitol mb-1 font-medium">
                            Nom
                        </label>
                        <input type="text" id="nom" name="nom" required autocomplete="name"
                            value="<?= htmlspecialchars($registerData['nom'] ?? '') ?>"
                            class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol focus:outline-none focus:ring-1 focus:ring-colorBorder">
                    </div>

                    <!-- Correu electrònic -->
                    <div>
                        <label for="email" class="block text-xs text-colorTitol mb-1 font-medium">
                            Correu electrònic
                        </label>
                        <input type="email" id="email" name="email" required autocomplete="email"
                            value="<?= htmlspecialchars($registerData['email'] ?? '') ?>"
                            class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol focus:outline-none focus:ring-1 focus:ring-colorBorder">
                    </div>

                    <!-- Contrasenya -->
                    <div>
                        <label for="password" class="block text-xs text-colorTitol mb-1 font-medium">
                            Contrasenya
                        </label>
                        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password"
                            aria-describedby="password-help password-error"
                            class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol focus:outline-none focus:ring-1 focus:ring-colorBorder">
                        <p id="password-help" class="form-help">Mínim 8 caràcters, majúscula, minúscula i número.</p>
                        <p id="password-error" class="form-error" hidden></p>
                    </div>

                    <!-- Confirma la contrasenya -->
                    <div>
                        <label for="confirm_password" class="block text-xs text-colorTitol mb-1 font-medium">
                            Confirma la contrasenya
                        </label>
                        <input type="password" id="confirm_password" name="confirm_password" required minlength="8" autocomplete="new-password"
                            aria-describedby="confirm_password-error"
                            class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol focus:outline-none focus:ring-1 focus:ring-colorBorder">
                        <p id="confirm_password-error" class="form-error" hidden></p>
                    </div>

                    <!-- Botó Enviar -->
                    <div class="pt-2">
                        <button type="submit" aria-label="Enviar"
                            class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-sm font-medium px-6 py-2 rounded-md transition-colors cursor-pointer w-full">
                            Enviar
                        </button>
                    </div>

                    <p id="form-status" class="form-message" role="alert" hidden></p>

                    <!-- Ja tinc compte link -->
                    <section class="pt-1">
                        <a href="index.php?action=login" aria-label="Ja tinc compte"
                            class="text-xs text-colorTitol hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">
                            Ja tinc compte
                        </a>
                    </section>
                </form>
            </section>

            <!-- RIGHT COLUMN: IMAGE CARD -->
            <section class="w-full h-full min-h-[460px] rounded-xl overflow-hidden shadow-sm">
                <img src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?q=80&w=1000&auto=format&fit=crop"
                    alt="Taller de joieria i poliment d'un anell de diamants"
                    class="w-full h-full object-cover object-center" />
            </section>

        </section>
    </main>

    <footer class="w-full border-t border-colorBorder mt-12 pt-12 pb-8 px-6 md:px-12">
        <nav aria-label="Mapa del lloc" class="max-w-4xl mx-auto">
            <h2 class="font-normal text-base md:text-lg text-colorTitol mb-3">Mapa del lloc</h2>
            <ul class="flex flex-wrap gap-4 text-sm text-colorSubtitol">
                <li><a href="index.php?action=home" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici</a></li>
                <li><a href="index.php?action=shop" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Botiga</a></li>
                <li><a href="index.php?action=login" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Inici de sessió</a></li>
                <li><a href="index.php?action=register" class="hover:text-colorPrimary-hover underline underline-offset-2 transition-colors">Crear compte</a></li>
            </ul>
        </nav>
    </footer>

</body>

</html>
