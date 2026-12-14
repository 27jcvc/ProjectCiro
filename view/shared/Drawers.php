    <!-- MODAL: CAL INICIAR SESSIÓ PER ALS PREFERITS -->
    <div id="auth-modal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4"
        role="dialog" aria-modal="true" aria-labelledby="auth-modal-title">
        <div id="auth-modal-overlay" class="absolute inset-0 bg-black/50"></div>
        <div class="relative w-full max-w-sm max-h-[90vh] overflow-y-auto bg-white rounded-2xl shadow-2xl px-6 py-8 md:px-8 text-center">
            <button type="button" id="auth-modal-close" aria-label="Tancar el missatge"
                class="absolute top-3 right-3 w-9 h-9 flex items-center justify-center rounded-full text-colorSubtitol hover:text-colorPrimary hover:bg-colorFons transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>

            <div class="mx-auto w-14 h-14 rounded-full bg-colorFons flex items-center justify-center mb-4">
                <span class="commerce-icon commerce-heart text-colorPrimary text-xl" aria-hidden="true"></span>
            </div>

            <h2 id="auth-modal-title" class="text-xl md:text-2xl font-medium text-colorTitol leading-snug">
                Guarda els teus preferits
            </h2>
            <p class="text-sm text-colorSubtitol mt-2 mb-6 leading-relaxed">
                Inicia sessió o crea un compte per desar els teus articles preferits i no perdre'ls de vista.
            </p>

            <a href="index.php?action=login&redirect=shop"
                class="block w-full bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText uppercase tracking-wide text-xs font-semibold px-4 py-3 rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Inicia sessió
            </a>
            <a href="index.php?action=register&redirect=shop"
                class="block w-full mt-3 border border-colorPrimary text-colorPrimary hover:bg-colorFons uppercase tracking-wide text-xs font-semibold px-4 py-3 rounded-lg transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                Crear compte
            </a>

            <button type="button" data-auth-close
                class="mt-5 text-xs text-colorSubtitol underline underline-offset-2 hover:text-colorPrimary transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2 rounded-sm">
                Continuar sense iniciar sessió
            </button>
        </div>
    </div>

    <!-- CALAIX DEL CARRET -->
    <div id="cart-overlay" class="hidden fixed inset-0 bg-black/50 z-40"></div>
    <aside id="cart-drawer" role="dialog" aria-modal="true" aria-labelledby="cart-drawer-title"
        class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 flex flex-col shadow-xl translate-x-full invisible transition-[transform,visibility] duration-300 motion-reduce:transition-none">
        <div class="flex items-start justify-between px-6 pt-6 pb-4 border-b border-colorLine">
            <div>
                <h2 id="cart-drawer-title" class="text-2xl italic font-medium text-colorTitol"><span class="commerce-icon commerce-cart text-colorPrimary text-lg mr-2" aria-hidden="true"></span>La meva cistella</h2>
                <p id="cart-drawer-count" class="text-sm text-colorSubtitol mt-1 ml-7">0 articles</p>
            </div>
            <button type="button" id="cart-close" aria-label="Tancar la cistella" class="w-9 h-9 text-xl cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div id="cart-drawer-body" class="flex-1 overflow-y-auto px-6"></div>
        <div id="cart-drawer-foot" class="px-6 py-6 border-t border-colorLine"></div>
    </aside>

    <!-- CALAIX DELS PREFERITS -->
    <div id="wishlist-overlay" class="hidden fixed inset-0 bg-black/50 z-40"></div>
    <aside id="wishlist-drawer" role="dialog" aria-modal="true" aria-labelledby="wishlist-drawer-title"
        class="fixed top-0 right-0 h-full w-full max-w-md bg-white z-50 flex flex-col shadow-xl translate-x-full invisible transition-[transform,visibility] duration-300 motion-reduce:transition-none">
        <div class="flex items-start justify-between px-6 pt-6 pb-4 border-b border-colorLine">
            <div>
                <h2 id="wishlist-drawer-title" class="text-2xl italic font-medium text-colorTitol"><span class="commerce-icon commerce-heart text-colorPrimary text-lg mr-2" aria-hidden="true"></span>Els meus preferits</h2>
                <p id="wishlist-drawer-count" class="text-sm text-colorSubtitol mt-1 ml-7">0 articles</p>
            </div>
            <button type="button" id="wishlist-close" aria-label="Tancar els preferits" class="w-9 h-9 text-xl cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
        </div>
        <div id="wishlist-drawer-body" class="flex-1 overflow-y-auto px-6"></div>
        <div id="wishlist-drawer-foot" class="px-6 py-6 border-t border-colorLine"></div>
    </aside>
