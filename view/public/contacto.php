<?php /* Contenido de contacto. El comportamiento de los controles de esta página se encuentra en contact.js. */ ?>
<?php
$sitePage = 'contacto';
$pageTitle = 'Contacte';
// Abre el documento HTML y carga los estilos, los scripts y la cabecera compartida.
require __DIR__ . '/../shared/Start.php';
?>
    <main id="contingut-principal" class="contact-page">
        <div class="max-w-2xl mx-auto text-center mb-8">
            <h1 class="text-2xl md:text-3xl font-medium text-colorTitol">Parlem de la teva joia</h1>
            <p class="text-sm text-colorSubtitol mt-2">Envia'ns un dubte o demana una joia feta a mida.</p>
        </div>

        <div class="contact-card">
            <div class="flex gap-3 mb-6" role="group" aria-label="Tipus de sol·licitud">
                <button type="button" id="tab-dubte" aria-pressed="false"
                    class="flex-1 px-4 py-2 rounded-lg border text-sm font-medium transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Tinc un dubte</button>
                <button type="button" id="tab-custom" aria-pressed="true"
                    class="flex-1 px-4 py-2 rounded-lg border text-sm font-medium transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 bg-colorPrimary text-colorBtnText border-colorPrimary">Joia personalitzada</button>
            </div>

            <p class="contact-notice" id="contact-notice" role="status">L’enviament de sol·licituds encara no està disponible.</p>
            <form aria-describedby="contact-notice" id="contact-form" method="post" enctype="multipart/form-data" action="index.php?action=contacto" class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-4">
                <div>
                    <label for="nom" class="block text-xs text-colorTitol mb-1 font-medium">Nom</label>
                    <input type="text" id="nom" value="<?= htmlspecialchars($viewer['name'] ?? '') ?>" name="nom" required autocomplete="name" placeholder="El teu nom"
                        class="w-full bg-white border border-colorBorderDark rounded-lg px-3 py-2 text-sm text-colorTitol placeholder:text-colorBorderDark focus:outline-none focus:ring-2 focus:ring-colorBorder">
                </div>
                <div>
                    <label for="email" class="block text-xs text-colorTitol mb-1 font-medium">Correu electrònic</label>
                    <input type="email" id="email" value="<?= htmlspecialchars($viewer['email'] ?? '') ?>" name="email" required autocomplete="email" placeholder="nom@correu.com"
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
                        class="sr-only"><span id="file-name" aria-live="polite"></span>
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" disabled aria-describedby="contact-notice"
                        class="w-full bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-sm font-medium px-6 py-3 rounded-lg transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        Enviar sol·licitud
                    </button>
                </div>
            </form>
        </div>
    </main>
<?php /* filemtime lee la última modificación del archivo en el servidor. Al cambiar el valor de ?v=,
   el navegador solicita la versión nueva. */ ?>
    <script src="./public/js/contact.js?v=<?= filemtime(__DIR__ . '/../../public/js/contact.js') ?>" defer></script>
<?php /* Añade el pie y los paneles compartidos y cierra el documento HTML. */ ?>
<?php require __DIR__ . '/../shared/End.php'; ?>
