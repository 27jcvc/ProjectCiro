/**
 * shop.js - Funcionalitat AJAX per a la botiga (versió accessible)
 * 
 * Maneja:
 * - Carret de compres (add, update, remove, get)
 * - Wishlist/Favorits (toggle, get)
 * - Filtrat i cerca d'articles
 * - Paginació AJAX
 * - Notificacions toast accessibles
 * - Anunci de canvis via regió viva (aria-live)
 * 
 * @package ProjectCiro\Public\JS
 * @author Ciro Team
 * @version 3.1
 */

(function() {
    'use strict';

    // ============================================================
    // CONFIGURACIÓ
    // ============================================================
    // Si el servidor de imágenes no responde, queda visible el nombre de la joya.
    const hideBrokenPhoto = image => {
        if (image.matches?.('.jewel-photo img') && image.complete && !image.naturalWidth) image.remove();
    };
    document.addEventListener('error', event => hideBrokenPhoto(event.target), true);
    document.querySelectorAll('.jewel-photo img').forEach(hideBrokenPhoto);

    const AJAX_URL = 'index.php?action=ajax'; // Endpoint AJAX

    // Estado de la página en el navegador. La sesión de PHP conserva el carrito entre visitas.
    let state = {
        cart: [],
        wishlist: [],
        loggedIn: document.body.dataset.loggedIn === '1',
        currentPage: 1,
        currentFilters: {
            search: '',
            sort: 'id',
            order: 'DESC',
            priceMin: 0,
            priceMax: 0,
            limit: 6,
            category: 'all'
        }
    };

    // ============================================================
    // UTILITATS GENERALS I D'ACCESSIBILITAT
    // ============================================================

    /**
     * Escape HTML per prevenir XSS
     * @param {string} text 
     * @returns {string}
     */
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        const div = document.createElement('div');
        div.textContent = String(text);
        return div.innerHTML;
    }

    /**
     * Format preu en euros
     * @param {number} price 
     * @returns {string}
     */
    function formatPrice(price) {
        return new Intl.NumberFormat('ca-ES', {
            style: 'currency',
            currency: 'EUR',
            minimumFractionDigits: 2
        }).format(Number(price) || 0);
    }

    /**
     * Anuncia missatge a lectors de pantalla via regió viva
     * @param {string} message - Missatge a anunciar
     * @param {'polite'|'assertive'} priority - Prioritat
     */
    function announce(message, priority = 'polite') {
        const status = document.getElementById('cart-status') || createLiveRegion();
        status.setAttribute('aria-live', priority);
        // Forçar actualització
        status.textContent = '';
        setTimeout(() => {
            status.textContent = message;
        }, 100);
    }

    /**
     * Crea regió viva si no existeix
     * @returns {HTMLElement}
     */
    function createLiveRegion() {
        const region = document.createElement('div');
        region.id = 'cart-status';
        region.className = 'sr-only';
        region.setAttribute('role', 'status');
        region.setAttribute('aria-live', 'polite');
        region.setAttribute('aria-atomic', 'true');
        document.body.appendChild(region);
        return region;
    }

    /**
     * Mostra notificació toast accessible (amb protecció XSS)
     * @param {string} message 
     * @param {string} type - 'success', 'error', 'info', 'warning'
     */
    function showToast(message, type = 'info', destination = '') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed bottom-4 right-4 z-50 flex flex-col gap-2';
            container.setAttribute('role', 'region');
            container.setAttribute('aria-label', 'Notificacions');
            document.body.appendChild(container);
        }

        container.classList.add('product-notices');
        container.replaceChildren();
        container.style.pointerEvents = 'none';
        const toast = document.createElement('div');
        const colors = {
            success: 'bg-green-600',
            error: 'bg-red-600',
            info: 'bg-blue-600',
            warning: 'bg-yellow-600'
        };
        toast.className = `${colors[type] || colors.info} text-white px-4 py-2 rounded-lg shadow-lg animate-slide-in flex items-center gap-2 min-w-[250px] max-w-[350px]`;
        toast.style.pointerEvents = 'auto';
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.innerHTML = `
            <span class="flex-1 text-sm">${escapeHtml(message)}</span>
            <button type="button"
                    class="text-white/80 hover:text-white text-lg leading-none cursor-pointer" 
                    onclick="this.parentElement.remove()"
                    aria-label="Tancar notificació">&times;</button>
        `;

        if (destination) {
            toast.classList.add('commerce-notice');
            const cart = destination === 'cart';
            const body = toast.querySelector('span');
            body.textContent = cart ? 'Afegit a la cistella' : 'Afegit a preferits';
            const details = document.createElement('small');
            details.textContent = cart ? message : "Pots veure'l a la teva llista de preferits.";
            const view = document.createElement('button');
            view.textContent = cart ? 'Veure cistella' : 'Veure preferits';
            view.onclick = () => {
                toast.remove();
                document.getElementById(destination + '-button')?.click();
            };
            body.append(details, view);
            if (cart) {
                const close = document.createElement('button');
                close.textContent = 'Continuar comprant';
                close.onclick = () => toast.remove();
                body.append(close);
            }
        }
        container.appendChild(toast);

        // Anunciar a lectors de pantalla
        announce(message, 'assertive');

        // Auto-eliminar després de 4 segons
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            toast.style.transition = 'opacity 0.3s, transform 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, destination ? 8000 : 4000);
    }

    /**
     * Actualitza badge del carret al header
     */
    function updateCartBadge(count) {
        const badge = document.getElementById('cart-badge');
        if (badge) {
            const total = Number(count) || 0;
            badge.textContent = total;

            badge.classList.add('animate-bounce');
            setTimeout(() => badge.classList.remove('animate-bounce'), 500);
        }
    }

    /**
     * Actualitza badge de la wishlist al header
     */
    function updateWishlistBadge(count) {
        const badge = document.getElementById('wishlist-badge');
        if (!badge) return;
        const total = Number(count) || 0;
        badge.textContent = total;

        badge.classList.add('animate-bounce');
        setTimeout(() => badge.classList.remove('animate-bounce'), 500);
    }

    /**
     * Modal que demana iniciar sessió per guardar preferits
     */
    let authModalTrigger = null;

    function openAuthModal(trigger = null) {
        if (document.querySelector('#wishlist-drawer:not(.invisible)')) closeWishlist();
        if (document.querySelector('#cart-drawer:not(.invisible)')) closeCart();
        const modal = document.getElementById('auth-modal');
        if (!modal) return;
        authModalTrigger = trigger || document.activeElement;
        modal.classList.remove('hidden');
        if (authModalTrigger?.id === 'wishlist-button') authModalTrigger.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        const loginLink = modal.querySelector('a[href*="action=login"]');
        if (loginLink) loginLink.focus();
    }

    function closeAuthModal() {
        const modal = document.getElementById('auth-modal');
        if (!modal || modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        if (authModalTrigger && document.contains(authModalTrigger)) {
            if (authModalTrigger.id === 'wishlist-button') authModalTrigger.setAttribute('aria-expanded', 'false');
            authModalTrigger.focus();
        }
        authModalTrigger = null;
    }

    function initAuthModal() {
        const modal = document.getElementById('auth-modal');
        if (!modal) return;

        const overlay = document.getElementById('auth-modal-overlay');
        const closeBtn = document.getElementById('auth-modal-close');
        modal.querySelectorAll('[data-auth-close]').forEach(btn => btn.addEventListener('click', closeAuthModal));
        if (overlay) overlay.addEventListener('click', closeAuthModal);
        if (closeBtn) closeBtn.addEventListener('click', closeAuthModal);

        document.addEventListener('keydown', function (e) {
            if (modal.classList.contains('hidden')) return;
            if (e.key === 'Escape') { closeAuthModal(); return; }
            if (e.key === 'Tab') {
                const f = modal.querySelectorAll('button, a[href]');
                if (!f.length) return;
                const first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
    }

    /**
     * Actualitza botons de wishlist (normalitzant IDs a Number)
     */
    function updateWishlistButtons(wishlistIds) {
        const normalizedIds = (wishlistIds || []).map(Number);

        document.querySelectorAll('[data-wishlist-id]').forEach(btn => {
            const id = Number(btn.dataset.wishlistId);
            const isInWishlist = normalizedIds.includes(id);

            btn.setAttribute('aria-pressed', String(isInWishlist));
            const label = isInWishlist ? 'Treure de preferits' : 'Afegir a preferits';
            if (btn.hasAttribute('data-preferits')) btn.textContent = label;
            if (btn.hasAttribute('data-tooltip')) btn.dataset.tooltip = label;
            btn.setAttribute('aria-label', label);


        });
    }

    // ============================================================
    // PETICIONS AJAX
    // ============================================================

    /**
     * AjaxController lee ajax_action para decidir qué operación ejecutar.
     * GET envía los datos en la URL y POST los incluye en un FormData.
     * @param {string} action - Operación del servidor, por ejemplo articles_filter.
     * @param {Object} data - Parámetros de la operación.
     * @param {string} method - Método HTTP.
     * @returns {Promise<Object>}
     */
    async function ajax(action, data = {}, method = 'POST') {
        if (method === 'GET') {
            const params = new URLSearchParams({ ajax_action: action, ...data });
            const response = await fetch(`${AJAX_URL}&${params.toString()}`, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            return response.json();
        }

        const formData = new FormData();
        formData.append('ajax_action', action);

        Object.entries(data).forEach(([key, value]) => {
            formData.append(key, value);
        });

        const response = await fetch(AJAX_URL, {
            method: method,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        });
        return response.json();
    }

    // ============================================================
    // CARRET
    // ============================================================

    window.addToCart = async function(articleId, quantity = 1, button = null) {
        let originalHtml = '';
        if (button) {
            originalHtml = button.innerHTML;
            button.disabled = true;
            button.innerHTML = '<i class="fa-solid fa-spinner fa-spin" aria-hidden="true"></i>';
            button.setAttribute('aria-busy', 'true');
        }

        try {
            const result = await ajax('cart_add', { article_id: articleId, quantity });

            if (result.success) {
                state.cart = result.data.cart || [];
                updateCartBadge(result.data.cart_count);
                showToast(`Afegit al carret: ${result.data.item?.titol || 'Article'}`, 'success', 'cart');
                announce(`Article afegit al carret. Total: ${result.data.cart_count} articles.`);

                window.dispatchEvent(new CustomEvent('cart:updated', { detail: result.data }));
            } else {
                showToast(result.message || 'Error en afegir al carret', 'error');
            }
        } catch (error) {
            console.error('Error addToCart:', error);
            showToast('Error de connexió', 'error');
        } finally {
            if (button) {
                button.disabled = false;
                button.innerHTML = originalHtml || 'Afegir a la cistella';
                button.removeAttribute('aria-busy');
            }
        }
    };

    /**
     * Actualitza quantitat al carret
     */
    window.updateCartQuantity = async function(articleId, quantity) {
        try {
            const result = await ajax('cart_update', { article_id: articleId, quantity });

            if (result.success) {
                state.cart = result.data.cart || [];
                updateCartBadge(result.data.cart_count);
                showToast('Carret actualitzat', 'success');
                window.dispatchEvent(new CustomEvent('cart:updated', { detail: result.data }));
            } else {
                showToast(result.message || 'Error en actualitzar', 'error');
            }
        } catch (error) {
            console.error('Error updateCartQuantity:', error);
            showToast('Error de connexió', 'error');
        }
    };

    /**
     * Elimina del carret
     */
    window.removeFromCart = async function(articleId) {
        try {
            const result = await ajax('cart_remove', { article_id: articleId });

            if (result.success) {
                state.cart = result.data.cart || [];
                updateCartBadge(result.data.cart_count);
                showToast('Eliminat del carret', 'info');
                window.dispatchEvent(new CustomEvent('cart:updated', { detail: result.data }));
            } else {
                showToast(result.message || 'Error en eliminar', 'error');
            }
        } catch (error) {
            console.error('Error removeFromCart:', error);
            showToast('Error de connexió', 'error');
        }
    };

    /**
     * Carrega carret a l'inici
     */
    async function loadCart() {
        try {
            const result = await ajax('cart_get', {}, 'GET');
            if (result.success) {
                state.cart = result.data.cart || [];
                updateCartBadge(result.data.count);
            }
        } catch (error) {
            console.error('Error loadCart:', error);
        }
    }

    // ============================================================
    // WISHLIST / FAVORITS
    // ============================================================

    const pendingFavorites = new Set();
    window.toggleWishlist = async function(articleId, button = null) {
        if (!state.loggedIn) {
            openAuthModal(button);
            return;
        }

        if (pendingFavorites.has(articleId)) return;
        pendingFavorites.add(articleId);
        if (button) {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        }

        try {
            const desired = state.wishlist.includes(articleId) ? 'remove' : 'add';
            const result = await ajax('wishlist_toggle', { article_id: articleId, desired });

            if (result.success) {
                state.wishlist = (result.data.wishlist || []).map(Number);
                updateWishlistButtons(state.wishlist);
                updateWishlistBadge(result.data.count);
                const drawer = document.getElementById('wishlist-drawer');
                if (drawer && !drawer.classList.contains('invisible')) {
                    renderWishlistDrawer();
                }
                showToast(
                    result.data.added ? 'Afegit a preferits' : 'Eliminat de preferits',
                    result.data.added ? 'success' : 'info', result.data.added ? 'wishlist' : ''
                );
                window.dispatchEvent(new CustomEvent('wishlist:updated', { detail: result.data }));
            } else if (result.errors && result.errors.code === 'auth_required') {
                state.loggedIn = false;
                updateWishlistBadge(0);
                openAuthModal(button);
            } else {
                showToast(result.message || 'Error', 'error');
            }
        } catch (error) {
            console.error('Error toggleWishlist:', error);
            showToast('Error de connexió', 'error');
        } finally {
            pendingFavorites.delete(articleId);
            if (button) {
                button.disabled = false;
                button.removeAttribute('aria-busy');
            }
        }
    };

    async function loadWishlist() {
        if (!state.loggedIn) {
            state.wishlist = [];
            updateWishlistButtons([]);
            updateWishlistBadge(0);
            return;
        }

        try {
            const result = await ajax('wishlist_get', {}, 'GET');
            if (result.success) {
                state.wishlist = (result.data.ids || []).map(Number);
                updateWishlistButtons(state.wishlist);
                updateWishlistBadge(result.data.count ?? state.wishlist.length);
            } else if (result.errors && result.errors.code === 'auth_required') {
                state.loggedIn = false;
                updateWishlistBadge(0);
            }
        } catch (error) {
            console.error('Error loadWishlist:', error);
        }
    }

    // ============================================================
    // CALAIX DEL CARRET (DRAWER) - Estil Figma
    // ============================================================

    /**
     * Obri el calaix del carret
     */
    function openCart() {
        if (document.querySelector('#wishlist-drawer:not(.invisible)')) closeWishlist();
        const overlay = document.getElementById('cart-overlay');
        const drawer = document.getElementById('cart-drawer');
        const btn = document.getElementById('cart-button');
        if (!drawer || !overlay) return;
        overlay.classList.remove('hidden');
        drawer.classList.remove('translate-x-full', 'invisible');
        if (btn) btn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        renderCartDrawer();
        const closeBtn = document.getElementById('cart-close');
        if (closeBtn) closeBtn.focus();
    }

    /**
     * Tanca el calaix del carret
     */
    function closeCart() {
        const overlay = document.getElementById('cart-overlay');
        const drawer = document.getElementById('cart-drawer');
        const btn = document.getElementById('cart-button');
        if (!drawer || !overlay) return;
        overlay.classList.add('hidden');
        drawer.classList.add('translate-x-full', 'invisible');
        if (btn) btn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
        if (btn) btn.focus();
    }

    /**
     * Renderitza el contingut del calaix del carret des de la sessió (AJAX)
     */
    async function renderCartDrawer() {
        const body = document.getElementById('cart-drawer-body');
        const foot = document.getElementById('cart-drawer-foot');
        const countEl = document.getElementById('cart-drawer-count');
        if (!body || !foot) return;

        try {
            const result = await ajax('cart_get', {}, 'GET');
            if (!result.success) {
                body.innerHTML = '<p class="text-colorSubtitol text-sm py-10 text-center">No s\'ha pogut carregar el carret.</p>';
                foot.innerHTML = '';
                return;
            }

            const cart = result.data.cart || [];
            const count = result.data.count || 0;
            const total = result.data.total || 0;

            if (countEl) countEl.textContent = count === 1 ? '1 article' : count + ' articles';

            if (!cart.length) {
                body.innerHTML = '<p class="text-colorSubtitol text-sm py-10 text-center">La teva cistella està buida.</p>';
                foot.innerHTML = '<a href="index.php?action=shop" class="block text-center w-full border border-colorBorderDark/60 rounded-xl py-3 text-sm text-colorTitol hover:bg-colorFons transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Continuar comprant</a>';
                return;
            }

            const itemsHtml = cart.map(item => {
                const id = Number(item.id);
                const titol = escapeHtml(item.titol || '');
                const preu = Number(item.preu || 0);
                const qty = Number(item.quantity || 1);
                const imatge = escapeHtml(item.imatge || '');
                const lineTotal = preu * qty;
                return `
                    <li class="flex gap-4 py-5 border-b border-colorLine">
                        <div class="w-20 h-20 rounded-lg bg-colorFons overflow-hidden shrink-0">
                            ${imatge ? '<img src="' + imatge + '" alt="" class="w-full h-full object-cover">' : ''}
                        </div>
                        <div class="flex-1 min-w-0">
                            <a class="text-sm text-colorTitol font-medium" href="?action=shop&amp;id=${id}">${titol}</a>
                            <p class="text-sm text-colorPrimary mt-1">${formatPrice(preu)}</p>
                            <div class="flex items-center justify-between mt-2">
                                <div class="inline-flex items-center border border-colorBorderDark/50 rounded-lg text-sm">
                                    <button type="button" data-action="dec" data-id="${id}" aria-label="Treure una unitat de ${titol}" class="w-8 h-8 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">−</button>
                                    <span class="w-8 text-center" aria-label="Quantitat">${qty}</span>
                                    <button type="button" data-action="inc" data-id="${id}" aria-label="Afegir una unitat de ${titol}" class="w-8 h-8 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">+</button>
                                </div>
                                <button type="button" data-action="remove" data-id="${id}" aria-label="Eliminar ${titol}" class="text-xs text-colorSubtitol hover:text-colorPrimary underline cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Eliminar</button>
                            </div>
                            <p class="text-sm text-colorTitol mt-2 font-semibold">Subtotal: ${formatPrice(lineTotal)}</p>
                        </div>
                    </li>
                `;
            }).join('');

            body.innerHTML = '<ul class="divide-y divide-colorLine">' + itemsHtml + '</ul>';

            const formattedTotal = formatPrice(total);
            foot.innerHTML =
                '<dl class="text-sm space-y-2 mb-4">' +
                '<div class="flex justify-between"><dt class="text-colorSubtitol">Subtotal</dt><dd>' + formattedTotal + '</dd></div>' +
                '<div class="flex justify-between"><dt class="text-colorSubtitol">Enviament</dt><dd class="text-colorPrimary">Gratuït</dd></div>' +
                '<div class="flex justify-between border-t border-colorLine pt-3 text-lg font-semibold"><dt>Total</dt><dd>' + formattedTotal + '</dd></div>' +
                '</dl>' +
                '<button type="button" data-action="checkout" class="w-full bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText rounded-xl py-3 text-sm font-medium cursor-pointer transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"><span class="commerce-icon commerce-cart mr-2" aria-hidden="true"></span>Finalitzar compra</button>' +
                '<button type="button" data-action="close" class="w-full mt-3 border border-colorBorderDark/60 rounded-xl py-3 text-sm text-colorTitol hover:bg-colorFons cursor-pointer transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Continuar comprant</button>' +
                '<p id="cart-note" class="text-xs text-colorSubtitol mt-4">Pagament segur · Devolució en 30 dies</p>';
        } catch (error) {
            console.error('Error renderCartDrawer:', error);
            body.innerHTML = '<p class="text-colorSubtitol text-sm py-10 text-center">Error en carregar el carret.</p>';
            foot.innerHTML = '';
        }
    }

    /**
     * Gestiona clics dins del calaix (inc/dec/remove/checkout/close)
     */
    function initCartDrawerActions() {
        const drawer = document.getElementById('cart-drawer');
        if (!drawer) return;

        // Obrir/tancar
        const btn = document.getElementById('cart-button');
        const overlay = document.getElementById('cart-overlay');
        const closeBtn = document.getElementById('cart-close');
        if (btn) btn.addEventListener('click', openCart);
        if (closeBtn) closeBtn.addEventListener('click', closeCart);
        if (overlay) overlay.addEventListener('click', closeCart);

        // Accions d'articles (delegat)
        drawer.addEventListener('click', async function (e) {
            const t = e.target.closest('[data-action]');
            if (!t) return;
            const action = t.dataset.action;
            const id = t.dataset.id ? Number(t.dataset.id) : null;

            if (action === 'close') { closeCart(); return; }
            if (action === 'checkout') {
                const note = document.getElementById('cart-note');
                if (note) note.textContent = 'El pagament encara no està disponible en aquesta versió.';
                return;
            }

            async function refresh() {
                const res = await ajax('cart_get', {}, 'GET');
                if (res.success) {
                    state.cart = res.data.cart || [];
                    renderCartDrawer();
                    updateCartBadge(res.data.count);
                }
            }

            if (action === 'inc' && id) {
                const qtySpan = t.closest('li')?.querySelector('[aria-label="Quantitat"]');
                const currentQty = qtySpan ? Number(qtySpan.textContent) : 1;
                const result = await ajax('cart_update', { article_id: id, quantity: currentQty + 1 }, 'POST');
                if (!result.success) showToast(result.message || 'Estoc insuficient', 'error');
                await refresh();
                return;
            }
            if (action === 'dec' && id) {
                const qtySpan = t.closest('li')?.querySelector('[aria-label="Quantitat"]');
                const currentQty = qtySpan ? Number(qtySpan.textContent) : 1;
                if (currentQty > 1) {
                    await ajax('cart_update', { article_id: id, quantity: currentQty - 1 }, 'POST');
                } else {
                    await ajax('cart_remove', { article_id: id }, 'POST');
                }
                await refresh();
                return;
            }
            if (action === 'remove' && id) {
                await ajax('cart_remove', { article_id: id }, 'POST');
                await refresh();
                return;
            }
        });

        // Teclat: ESC tanca, Tab atrapa focus
        document.addEventListener('keydown', function (e) {
            if (drawer.classList.contains('invisible')) return;
            if (e.key === 'Escape') { closeCart(); return; }
            if (e.key === 'Tab') {
                const f = drawer.querySelectorAll('button, a[href]');
                if (!f.length) return;
                const first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
    }

    // Inicialització del calaix del carret
    function initCartDrawer() {
        if (document.getElementById('cart-drawer')) {
            initCartDrawerActions();
            // Carrega el carret al iniciar i actualitza el badge
            ajax('cart_get', {}, 'GET').then(result => {
                if (result.success) {
                    state.cart = result.data.cart || [];
                    updateCartBadge(result.data.count);
                }
            });
        }
    }

    // ============================================================
    // CALAIX DELS PREFERITS (DRAWER)
    // ============================================================

    function openWishlist() {
        if (document.querySelector('#cart-drawer:not(.invisible)')) closeCart();
        const overlay = document.getElementById('wishlist-overlay');
        const drawer = document.getElementById('wishlist-drawer');
        const btn = document.getElementById('wishlist-button');
        if (!drawer || !overlay) return;
        overlay.classList.remove('hidden');
        drawer.classList.remove('translate-x-full', 'invisible');
        if (btn) btn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        renderWishlistDrawer();
        const closeBtn = document.getElementById('wishlist-close');
        if (closeBtn) closeBtn.focus();
    }

    function closeWishlist() {
        const overlay = document.getElementById('wishlist-overlay');
        const drawer = document.getElementById('wishlist-drawer');
        const btn = document.getElementById('wishlist-button');
        if (!drawer || !overlay) return;
        overlay.classList.add('hidden');
        drawer.classList.add('translate-x-full', 'invisible');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.focus();
        }
        document.body.classList.remove('overflow-hidden');
    }

    async function renderWishlistDrawer() {
        const body = document.getElementById('wishlist-drawer-body');
        const foot = document.getElementById('wishlist-drawer-foot');
        const countEl = document.getElementById('wishlist-drawer-count');
        if (!body || !foot) return;

        try {
            const result = await ajax('wishlist_get', {}, 'GET');
            if (!result.success) {
                if (result.errors && result.errors.code === 'auth_required') {
                    state.loggedIn = false;
                    updateWishlistBadge(0);
                    closeWishlist();
                    openAuthModal();
                    return;
                }
                body.innerHTML = '<p class="text-colorSubtitol text-sm py-10 text-center">No s\'ha pogut carregar els preferits.</p>';
                foot.innerHTML = '';
                return;
            }

            state.wishlist = result.data.ids.map(Number);
            updateWishlistButtons(state.wishlist);
            updateWishlistBadge(result.data.count);
            const items = result.data.wishlist || [];
            const count = result.data.count || 0;

            if (countEl) countEl.textContent = count === 1 ? '1 article' : count + ' articles';

            if (!items.length) {
                body.innerHTML = '<p class="text-colorSubtitol text-sm py-10 text-center">Encara no tens articles als preferits.</p>';
                foot.innerHTML = '<button type="button" data-action="close" class="w-full border border-colorBorderDark/60 rounded-xl py-3 text-sm text-colorTitol hover:bg-colorFons cursor-pointer transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Continuar comprant</button>';
                return;
            }

            const itemsHtml = items.map(item => {
                const id = Number(item.id);
                const titol = escapeHtml(item.titol || '');
                const preu = Number(item.preu || 0);
                const imatge = escapeHtml(item.imatge || '');
                return `
                    <li class="flex gap-4 py-5 border-b border-colorLine">
                        <div class="w-20 h-20 rounded-lg bg-colorFons overflow-hidden shrink-0">
                            ${imatge ? '<img src="' + imatge + '" alt="" class="w-full h-full object-cover">' : ''}
                        </div>
                        <div class="flex-1 min-w-0">
                            <a class="text-sm text-colorTitol font-medium" href="?action=shop&amp;id=${id}">${titol}</a>
                            <p class="text-sm text-brand-dark mt-1">${formatPrice(preu)}</p>
                            <div class="flex flex-wrap items-center gap-3 mt-3">
                                <button type="button" data-action="add" data-id="${id}" ${Number(item.stock) > 0 ? "" : "disabled"}
                                    aria-label="Afegir a la cistella: ${titol}"
                                    class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-xs px-3 py-1 rounded-md transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                                    ${Number(item.stock) > 0 ? 'Afegir a la cistella' : 'Sense estoc'}
                                </button>
                                <button type="button" data-action="remove" data-id="${id}"
                                    aria-label="Treure de preferits: ${titol}"
                                    class="text-xs text-colorSubtitol hover:text-colorPrimary underline cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                                    Eliminar
                                </button>
                            </div>
                        </div>
                    </li>
                `;
            }).join('');

            body.innerHTML = '<ul class="divide-y divide-colorLine">' + itemsHtml + '</ul>';
            foot.innerHTML =
                '<p class="text-sm text-colorSubtitol mb-4">' + (count === 1 ? '1 article desat' : count + ' articles desats') + '</p>' +
                '<button type="button" data-action="close" class="w-full border border-colorBorderDark/60 rounded-xl py-3 text-sm text-colorTitol hover:bg-colorFons cursor-pointer transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">Continuar comprant</button>';
        } catch (error) {
            console.error('Error renderWishlistDrawer:', error);
            body.innerHTML = '<p class="text-colorSubtitol text-sm py-10 text-center">Error en carregar els preferits.</p>';
            foot.innerHTML = '';
        }
    }

    function initWishlistDrawerActions() {
        const drawer = document.getElementById('wishlist-drawer');
        if (!drawer) return;

        const btn = document.getElementById('wishlist-button');
        const overlay = document.getElementById('wishlist-overlay');
        const closeBtn = document.getElementById('wishlist-close');
        if (btn) {
            btn.addEventListener('click', function () {
                if (!state.loggedIn) {
                    openAuthModal(btn);
                    return;
                }
                openWishlist();
            });
        }
        if (closeBtn) closeBtn.addEventListener('click', closeWishlist);
        if (overlay) overlay.addEventListener('click', closeWishlist);

        drawer.addEventListener('click', async function (e) {
            const t = e.target.closest('[data-action]');
            if (!t) return;
            const action = t.dataset.action;
            const id = t.dataset.id ? Number(t.dataset.id) : null;

            if (action === 'close') { closeWishlist(); return; }

            if (action === 'add' && id) {
                await window.addToCart(id, 1, t);
                return;
            }

            if (action === 'remove' && id) {
                t.disabled = true;
                try {
                    const result = await ajax('wishlist_toggle', { article_id: id, desired: 'remove' });
                    if (result.success) {
                        state.wishlist = (result.data.wishlist || []).map(Number);
                        updateWishlistButtons(state.wishlist);
                        updateWishlistBadge(result.data.count);
                        showToast('Eliminat de favorits', 'info');
                        await renderWishlistDrawer();
                    } else if (result.errors && result.errors.code === 'auth_required') {
                        state.loggedIn = false;
                        updateWishlistBadge(0);
                        closeWishlist();
                        openAuthModal();
                    } else {
                        showToast(result.message || 'Error', 'error');
                    }
                } catch (error) {
                    console.error('Error removeWishlist:', error);
                    showToast('Error de connexió', 'error');
                } finally {
                    t.disabled = false;
                }
            }
        });

        document.addEventListener('keydown', function (e) {
            if (drawer.classList.contains('invisible')) return;
            if (e.key === 'Escape') { closeWishlist(); return; }
            if (e.key === 'Tab') {
                const f = drawer.querySelectorAll('button, a[href]');
                if (!f.length) return;
                const first = f[0], last = f[f.length - 1];
                if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
                else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
            }
        });
    }

    function initWishlistDrawer() {
        if (document.getElementById('wishlist-drawer')) {
            initWishlistDrawerActions();
        }
    }

    // ============================================================
    // FILTRAT, CERCA I PAGINACIÓ D'ARTICLES
    // ============================================================

    /**
     * Actualiza las tarjetas y la paginación con la misma respuesta del servidor.
     */
    async function loadArticles(append = false) {
        const container = document.getElementById('articles-grid');
        const loader = document.getElementById('articles-loader');
        const pagination = document.getElementById('pagination-container');

        if (!container) return;

        if (loader) loader.style.display = 'block';
        if (!append) container.innerHTML = '';

        try {
            const params = {
                page: state.currentPage,
                limit: state.currentFilters.limit,
                search: state.currentFilters.search,
                sort: state.currentFilters.sort,
                order: state.currentFilters.order,
                price_min: state.currentFilters.priceMin,
                price_max: state.currentFilters.priceMax,
                category: state.currentFilters.category
            };

            const result = await ajax('articles_filter', params, 'GET');

            if (result.success) {
                renderArticles(result.data.articles || [], append);

                if (pagination && result.data.pagination) {
                    renderPagination(result.data.pagination);
                }

                updateWishlistButtons(state.wishlist);
                announce(`${(result.data.articles || []).length} articles carregats.`);
            } else {
                showToast(result.message || 'Error en carregar articles', 'error');
            }
        } catch (error) {
            console.error('Error loadArticles:', error);
            showToast('Error de connexió en carregar articles', 'error');
        } finally {
            if (loader) loader.style.display = 'none';
        }
    }

    /**
     * Renderitza articles al grid - Estil Figma
     */
    function renderArticles(articles, append = false) {
        const container = document.getElementById('articles-grid');
        if (!container) return;

        if (!articles.length && !append) {
            container.innerHTML = '<p class="col-span-full text-center text-colorSubtitol py-8">No s\'han trobat articles amb aquests filtres.</p>';
            return;
        }

        const html = articles.map(article => {
            const articleId = Number(article.id);
            const isFav = state.wishlist.includes(articleId);
            const price = Number(article.preu) || 0;
            const titol = escapeHtml(article.titol);
            const favLabel = isFav ? 'Treure de preferits' : 'Afegir a preferits';

            return `
                <article class="flex flex-col items-start group" role="listitem" data-article-id="${articleId}">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-sm overflow-hidden mb-4 relative shadow-md">
                        <a class="jewel-photo" href="?action=shop&amp;id=${articleId}" aria-label="${titol}">
                            <span>${titol}<small>Fotografia pendent</small></span>
                            ${article.imatge ? '<img src="' + escapeHtml(article.imatge) + '" alt="' + titol + '" loading="lazy">' : ''}
                        </a>
                        <button type="button"
                            class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white text-colorTitol flex items-center justify-center hover:text-colorPrimary transition-colors cursor-pointer shadow-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                            data-wishlist-id="${articleId}"
                            data-wishlist-btn
                            data-tooltip="${favLabel}"
                            aria-label="${favLabel}: ${titol}"
                            aria-pressed="${isFav}"
                            onclick="toggleWishlist(${articleId}, this)">
                            <span class="commerce-icon commerce-heart" aria-hidden="true"></span>
                        </button>
                    </div>
                    <button type="button"
                        ${Number(article.stock) > 0 ? '' : 'disabled'} onclick="addToCart(${articleId}, 1, this)"
                        aria-label="Afegir a la cistella: ${titol}"
                        class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-xs md:text-sm px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        ${Number(article.stock) > 0 ? 'Afegir a la cistella' : 'Sense estoc'}
                    </button>
                    <h3 class="italic font-medium text-xl md:text-2xl text-colorTitol leading-snug"><a href="?action=shop&amp;id=${articleId}">${titol}</a></h3>
                    <p class="text-brand-dark italic text-base md:text-lg font-medium mt-1">${formatPrice(price)}</p>
                </article>
            `;
        }).join('');

        if (append) {
            container.insertAdjacentHTML('beforeend', html);
        } else {
            container.innerHTML = html;
        }
    }

    /**
     * Renderitza paginació accessible via AJAX (sense recarregar la pàgina) - Estil Figma
     */
    function renderPagination(pagination) {
        const navContainer = document.getElementById('pagination-nav');
        if (!navContainer) return;

        const page = Number(pagination.page) || 1;
        const pages = Number(pagination.pages) || 1;

        if (pages <= 1) {
            navContainer.innerHTML = '';
            return;
        }

        const prevClass = 'bg-transparent text-colorTitol hover:bg-colorPrimary hover:text-colorBtnText border border-colorBorder/60 px-3 py-1.5 rounded-md font-normal transition-colors flex items-center gap-1 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2';
        const nextClass = 'bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-3 py-1.5 rounded-md font-normal transition-colors flex items-center gap-1 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2';
        const numberClass = 'w-8 h-8 bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText rounded-md flex items-center justify-center font-medium transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2';

        let navHtml = '';

        // Botó Anterior
        if (page > 1) {
            navHtml += `
                <a href="#" data-page="${page - 1}" class="${prevClass}" rel="prev">
                    <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Anterior
                </a>`;
        } else {
            navHtml += `
                <button type="button" class="${prevClass}" disabled aria-disabled="true">
                    <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Anterior
                </button>`;
        }

        // Nombres de pàgina
        let start = Math.max(1, page - 1);
        let end = Math.min(pages, start + 2);
        start = Math.max(1, end - 2);

        for (let i = start; i <= end; i++) {
            if (i === page) {
                navHtml += `<button type="button" aria-current="page" aria-label="Pàgina ${i}, pàgina actual"
                    class="w-8 h-8 bg-colorPrimary text-colorBtnText rounded-md flex items-center justify-center font-bold ring-2 ring-colorTitol ring-offset-2 ring-offset-colorFons cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">${i}</button>`;
            } else {
                navHtml += `
                    <a href="#" data-page="${i}" class="${numberClass}" aria-label="Anar a la pàgina ${i}">${i}</a>`;
            }
        }

        // Punts suspensius i última pàgina
        if (end < pages) {
            navHtml += `<span class="px-2 h-8 bg-colorPrimary text-colorBtnText rounded-md flex items-center justify-center font-medium" aria-hidden="true">...</span>
                <a href="#" data-page="${pages}" class="${numberClass}" aria-label="Anar a la pàgina ${pages}">${pages}</a>`;
        }

        // Botó Següent
        if (page < pages) {
            navHtml += `
                <a href="#" data-page="${page + 1}" class="${nextClass}" rel="next">
                    Següent <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                </a>`;
        } else {
            navHtml += `
                <button type="button" class="${nextClass}" disabled aria-disabled="true">
                    Següent <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                </button>`;
        }

        navContainer.innerHTML = navHtml;
    }

    /**
     * Al cambiar un filtro volvemos a la primera página porque la anterior puede haber dejado de existir.
     */
    window.applyFilters = function(filters) {
        state.currentFilters = { ...state.currentFilters, ...filters };
        state.currentPage = 1;
        loadArticles();
    };

    // ============================================================
    // INICIALITZACIÓ
    // ============================================================

    document.addEventListener('DOMContentLoaded', async () => {
        // Carregar carret i wishlist (els articles inicials ja els pinta PHP)
        loadCart();
        loadWishlist();
        window.addEventListener('pageshow', event => {
            if (event.persisted) { loadCart(); loadWishlist(); }
        });

        // Configurar cerca amb debounce
        const searchInput = document.getElementById('search-input');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    applyFilters({ search: e.target.value });
                }, 300);
            });
        }

        // Configurar ordenació (checkboxes excloents)
        const sortCheckboxes = document.querySelectorAll('input[name="sort"]');
        const initialSort = document.querySelector('input[name="sort"]:checked');
        if (initialSort) {
            state.currentFilters.sort = initialSort.dataset.sort;
            state.currentFilters.order = initialSort.dataset.order;
        }
        sortCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (e.target.checked) {
                    sortCheckboxes.forEach(cb => {
                        if (cb !== e.target) cb.checked = false;
                    });
                    const sort = e.target.dataset.sort || 'id';
                    const order = e.target.dataset.order || 'DESC';
                    applyFilters({ sort, order });
                } else if (!document.querySelector('input[name="sort"]:checked')) {
                    // Evita que quedi tota l'ordenació desactivada.
                    e.target.checked = true;
                }
            });
        });

        // Configurar el desplegable de categories
        const filterToggle = document.getElementById('filter-toggle');
        const categoryFilters = document.getElementById('category-filters');
        if (filterToggle && categoryFilters) {
            const closeFilters = () => {
                categoryFilters.classList.add('hidden');
                filterToggle.setAttribute('aria-expanded', 'false');
            };

            filterToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                const opening = categoryFilters.classList.contains('hidden');
                categoryFilters.classList.toggle('hidden');
                filterToggle.setAttribute('aria-expanded', String(opening));
            });

            categoryFilters.addEventListener('click', (e) => e.stopPropagation());
            document.addEventListener('click', closeFilters);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeFilters();
            });
        }

        // Configurar filtres de categoria (tag toggles - radio buttons)
        document.querySelectorAll('input[name="category-filter"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                if (e.target.checked) {
                    applyFilters({ category: e.target.value });
                    if (categoryFilters) {
                        categoryFilters.classList.add('hidden');
                        filterToggle.setAttribute('aria-expanded', 'false');
                    }
                }
            });
        });

        // Configurar selector de quantitat per pàgina (evitant submit tradicional)
        const limitSelect = document.getElementById('qt_pagines_select');
        if (limitSelect) {
            limitSelect.removeAttribute('onchange'); // Elimina el this.form.submit() inline si hi és
            state.currentFilters.limit = parseInt(limitSelect.value, 10) || 6;
            limitSelect.addEventListener('change', (e) => {
                e.preventDefault();
                applyFilters({ limit: parseInt(e.target.value, 10) || 6 });
            });
        }

        // PHP genera los primeros enlaces. Escuchamos los clics en el contenedor para que también funcionen los enlaces nuevos.
        // Cada enlace indica la página de destino en data-page.
        const initialNav = document.getElementById('pagination-nav');
        if (initialNav) {
            initialNav.addEventListener('click', (e) => {
                const link = e.target.closest('[data-page]');
                if (!link) return;
                e.preventDefault();
                state.currentPage = Number(link.dataset.page);
                loadArticles();
            });
        }

        // Inicialitzar tooltips accessibles amb delegació d'esdeveniments
        initAccessibleTooltips();

        // Inicialitzar calaix del carret (crida directa dins l'IIFE)
        initCartDrawer();

        // Inicialitzar calaix dels preferits
        initWishlistDrawer();

        // Inicialitzar modal d'inici de sessió per als preferits
        initAuthModal();
    });

    // ============================================================
    // TOOLTIPS ACCESSIBLES (DELEGACIÓ SEGURA)
    // ============================================================

    function initAccessibleTooltips() {
        let activeTooltip = null;

        function removeTooltip() {
            if (activeTooltip) {
                activeTooltip.remove();
                activeTooltip = null;
            }
        }

        function showTooltip(target) {
            removeTooltip();
            const label = target.getAttribute('data-tooltip');
            if (!label) return;

            const tooltip = document.createElement('div');
            tooltip.className = 'fixed px-2 py-1 bg-gray-900 text-white text-xs rounded whitespace-nowrap z-50 pointer-events-none shadow-md';
            tooltip.textContent = label;
            tooltip.setAttribute('role', 'tooltip');
            document.body.appendChild(tooltip);

            const rect = target.getBoundingClientRect();
            const tipRect = tooltip.getBoundingClientRect();

            const top = Math.max(8, rect.top - tipRect.height - 6);
            const left = Math.min(
                window.innerWidth - tipRect.width - 8,
                Math.max(8, rect.left + (rect.width - tipRect.width) / 2)
            );

            tooltip.style.top = `${top}px`;
            tooltip.style.left = `${left}px`;
            activeTooltip = tooltip;
        }

        // Només s'activa en elements que tinguin explícitament l'atribut data-tooltip
        document.addEventListener('mouseover', (e) => {
            const target = e.target.closest('[data-tooltip]');
            if (target) showTooltip(target);
        });

        document.addEventListener('mouseout', (e) => {
            if (e.target.closest('[data-tooltip]')) removeTooltip();
        });

        document.addEventListener('focusin', (e) => {
            const target = e.target.closest('[data-tooltip]');
            if (target) showTooltip(target);
        });

        document.addEventListener('focusout', (e) => {
            if (e.target.closest('[data-tooltip]')) removeTooltip();
        });
    }

    // Exposa funcions globalment per ús en HTML inline
    window.ShopJS = {
        addToCart: window.addToCart,
        updateCartQuantity: window.updateCartQuantity,
        removeFromCart: window.removeFromCart,
        toggleWishlist: window.toggleWishlist,
        applyFilters: window.applyFilters,
        loadArticles,
        showToast,
        announce
    };

})();

// Estils CSS per animacions (injectats via JS)
const style = document.createElement('style');
style.textContent = `
    @keyframes slide-in {
        from { opacity: 0; transform: translateX(100%); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-slide-in { animation: slide-in 0.3s ease-out; }
    .animate-bounce { animation: bounce 0.5s ease; }
    @keyframes bounce { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.3); } }
    .pagination-btn:focus { outline: 2px solid var(--color-primary); outline-offset: 2px; }
    .sr-only:focus { position: absolute; width: auto; height: auto; padding: 0.5rem; margin: 0; overflow: visible; clip: auto; white-space: normal; }
`;
document.head.appendChild(style);
