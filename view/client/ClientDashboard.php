<?php /* El resumen recibe los totales calculados por el modelo para que los pedidos de otras páginas
   también cuenten. */
/* Resumen de la cuenta dentro del panel. ClientLayout mantiene la navegación al cambiar de sección. */ ?>

<!-- WELCOME SECTION -->
<section
    class="mb-8 flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-colorPrimary px-6 py-4 text-colorFons"
    aria-label="Benvinguda">
    <div class="flex items-center gap-4">
        <span
<?php /* substr toma los dos primeros bytes y strtoupper convierte las letras ASCII a mayúsculas. Por
   ejemplo, Julia da JU. */ ?>
            class="flex size-11 items-center justify-center rounded-full bg-colorFons text-sm font-bold text-colorPrimary"><?= strtoupper(substr($userName, 0, 2)) ?></span>
        <div>
            <p class="text-2xl font-medium italic">Hola, <?= htmlspecialchars($userName) ?></p>
            <p class="text-[11px] text-colorFons/80">Tens <?= $ordersCount ?> comandes en curs</p>
        </div>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="index.php?action=client&client_page=orders"
            class="rounded-md bg-colorFons px-5 py-2.5 text-xs font-medium text-colorPrimary">Les meves comandes</a>
        <a href="index.php?action=client&client_page=favorites"
            class="rounded-md border border-colorFons/80 px-8 py-2.5 text-xs">Preferits</a>
        <a href="index.php?action=client&client_page=addresses"
            class="rounded-md border border-colorFons/80 px-8 py-2.5 text-xs">Adreces</a>
    </div>
</section>

<!-- STATS CARDS -->
<div class="grid gap-6 md:grid-cols-3 mb-8">
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Comandes totals</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= $ordersCount ?></p>
    </div>
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Preferits</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= $favoritesCount ?></p>
    </div>
    <div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
        <h3 class="text-sm text-colorSubtitol mb-1">Total gastat</h3>
        <p class="text-3xl font-bold text-colorTitol"><?= \App\Helpers\Format::price($totalSpent) ?></p>
    </div>
</div>

<!-- QUICK ACTIONS -->
<div class="bg-white border border-colorBorderDark rounded-xl p-6 shadow-sm">
    <h2 class="text-lg font-medium text-colorTitol mb-4">Accions ràpides</h2>
    <div class="flex flex-wrap gap-4">
        <a href="index.php?action=shop"
            class="bg-colorPrimary hover:bg-colorPrimary-hover text-white px-4 py-2 rounded-md text-sm transition-colors">
            <i class="fa-solid fa-store mr-1"></i> Continuar comprant
        </a>
        <a href="index.php?action=client&client_page=favorites"
            class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors">
            <span class="commerce-icon commerce-heart mr-1" aria-hidden="true"></span> Els meus preferits
        </a>
        <a href="index.php?action=client&client_page=addresses"
            class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors">
            <i class="fa-solid fa-location-dot mr-1" aria-hidden="true"></i> Les meves adreces
        </a>
        <a href="index.php?action=client&client_page=settings"
            class="bg-gray-100 hover:bg-gray-200 text-colorTitol px-4 py-2 rounded-md text-sm transition-colors">
            <i class="fa-regular fa-gear mr-1"></i> Configuració
        </a>
    </div>
</div>

<!-- RECENT ORDERS -->
<div class="mt-8">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <div class="flex flex-col gap-1">
            <h2 class="text-[26px] font-medium italic leading-tight">Les meves comandes recents</h2>
            <p class="text-sm text-muted">Historial de compres</p>
        </div>
        <a href="index.php?action=client&client_page=orders" class="text-sm text-colorPrimary hover:underline">Veure
            totes</a>
    </div>

    <div class="bg-white border border-colorBorderDark rounded-xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">ID
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">Data
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                        Estat</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                        Total</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-colorSubtitol uppercase tracking-wider">
                        Accions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-colorBorderDark">
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-colorSubtitol">No tens cap comanda recent</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
