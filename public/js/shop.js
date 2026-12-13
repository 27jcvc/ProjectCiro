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
    const AJAX_URL = 'index.php?action=ajax'; // Endpoint AJAX
    
    // Estat global
    let state = {
        cart: [],
        wishlist: [],
        currentPage: 1,
        currentFilters: {
            search: '',
            sort: 'id',
            order: 'DESC',
            priceMin: 0,
            priceMax: 0,
            limit: 12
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
    function showToast(message, type = 'info') {
        let container = document.getElementById('toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toast-container';
            container.className = 'fixed bottom-4 right-4 z-50 flex flex-col gap-2';
            container.setAttribute('role', 'region');
            container.setAttribute('aria-label', 'Notificacions');
            document.body.appendChild(container);
        }
        
        const toast = document.createElement('div');
        const colors = {
            success: 'bg-green-600',
            error: 'bg-red-600',
            info: 'bg-blue-600',
            warning: 'bg-yellow-600'
        };
        toast.className = `${colors[type] || colors.info} text-white px-4 py-2 rounded-lg shadow-lg animate-slide-in flex items-center gap-2 min-w-[250px] max-w-[350px]`;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.innerHTML = `
            <span class="flex-1 text-sm">${escapeHtml(message)}</span>
            <button type="button"
                    class="text-white/80 hover:text-white text-lg leading-none cursor-pointer" 
                    onclick="this.parentElement.remove()"
                    aria-label="Tancar notificació">&times;</button>
        `;
        
        container.appendChild(toast);
        
        // Anunciar a lectors de pantalla
        announce(message, 'assertive');
        
        // Auto-eliminar després de 4 segons
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            toast.style.transition = 'opacity 0.3s, transform 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }
    
    /**
     * Actualitza badge del carret al header
     */
    function updateCartBadge(count) {
        const badge = document.getElementById('cart-badge');
        if (badge) {
            const total = Number(count) || 0;
            badge.textContent = total;
            badge.style.display = total > 0 ? 'flex' : 'none';
            badge.classList.add('animate-bounce');
            setTimeout(() => badge.classList.remove('animate-bounce'), 500);
        }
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
            btn.setAttribute('aria-label', isInWishlist ? 'Treure de favorits' : 'Afegir a favorits');

            const icon = btn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-solid', isInWishlist);
                icon.classList.toggle('fa-regular', !isInWishlist);
            }
        });
    }
    
    // ============================================================
    // PETICIONS AJAX
    // ============================================================
    
    /**
     * Realitza petició AJAX
     * @param {string} action - Acció AJAX
     * @param {Object} data - Dades a enviar
     * @param {string} method - Mètode HTTP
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
                showToast(`Afegit al carret: ${result.data.item?.titol || 'Article'}`, 'success');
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
    
    window.toggleWishlist = async function(articleId, button = null) {
        if (button) {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');
        }
        
        try {
            const result = await ajax('wishlist_toggle', { article_id: articleId });
            
            if (result.success) {
                state.wishlist = (result.data.wishlist || []).map(Number);
                updateWishlistButtons(state.wishlist);
                showToast(
                    result.data.added ? 'Afegit a favorits ❤️' : 'Eliminat de favorits',
                    result.data.added ? 'success' : 'info'
                );
                window.dispatchEvent(new CustomEvent('wishlist:updated', { detail: result.data }));
            } else {
                showToast(result.message || 'Error', 'error');
            }
        } catch (error) {
            console.error('Error toggleWishlist:', error);
            showToast('Error de connexió', 'error');
        } finally {
            if (button) {
                button.disabled = false;
                button.removeAttribute('aria-busy');
            }
        }
    };
    
    async function loadWishlist() {
        try {
            const result = await ajax('wishlist_get', {}, 'GET');
            if (result.success) {
                state.wishlist = (result.data.ids || []).map(Number);
                updateWishlistButtons(state.wishlist);
            }
        } catch (error) {
            console.error('Error loadWishlist:', error);
        }
    }
    
    // ============================================================
    // FILTRAT, CERCA I PAGINACIÓ D'ARTICLES
    // ============================================================
    
    /**
     * Carrega articles amb filtres actuals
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
                price_max: state.currentFilters.priceMax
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
     * Renderitza articles al grid
     */
    function renderArticles(articles, append = false) {
        const container = document.getElementById('articles-grid');
        if (!container) return;

        if (!articles.length && !append) {
            container.innerHTML = '<p class="col-span-full text-center text-gray-500 py-8">No s\'han trobat articles amb aquests filtres.</p>';
            return;
        }
        
        const html = articles.map(article => {
            const articleId = Number(article.id);
            const isFav = state.wishlist.includes(articleId);

            return `
                <div class="flex flex-col items-start group" role="listitem" data-article-id="${articleId}">
                    <div class="w-full aspect-[16/10] bg-colorPrimary rounded-md overflow-hidden mb-3 relative shadow-sm">
                        <img src="${escapeHtml(article.imatge)}"
                            alt="${escapeHtml(article.titol)}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 motion-reduce:transition-none motion-reduce:transform-none" />
                        <!-- Wishlist button -->
                        <button 
                            type="button"
                            class="absolute top-2 right-2 p-1.5 bg-white/90 rounded-full shadow-md hover:bg-white transition-colors z-10 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                            data-wishlist-id="${articleId}"
                            data-wishlist-btn
                            data-tooltip="${isFav ? 'Treure de favorits' : 'Afegir a favorits'}"
                            aria-label="${isFav ? 'Treure de favorits' : 'Afegir a favorits'}"
                            aria-pressed="${isFav}"
                            onclick="toggleWishlist(${articleId}, this)"
                        >
                            <i class="fa${isFav ? '-solid' : '-regular'} fa-heart text-red-500 text-lg" aria-hidden="true"></i>
                        </button>
                    </div>
                    <button type="button" onclick="addToCart(${articleId}, 1, this)" 
                        aria-label="Afegir a la cistella: ${escapeHtml(article.titol)}"
                        class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText text-[11px] px-3 py-1 rounded-md mb-2 transition-colors cursor-pointer w-full focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2">
                        Afegir a la cistella
                    </button>
                    <h3 class="italic font-semibold text-lg md:text-xl text-colorTitol leading-snug">${escapeHtml(article.titol)}</h3>
                    <p class="text-colorSubtitol text-xs md:text-sm font-medium mt-1">${formatPrice(article.preu)}</p>
                </div>
            `;
        }).join('');
        
        if (append) {
            container.insertAdjacentHTML('beforeend', html);
        } else {
            container.innerHTML = html;
        }
    }
    
    /**
     * Renderitza paginació accessible via AJAX (sense recarregar la pàgina)
     */
    function renderPagination(pagination) {
        const container = document.getElementById('pagination-container');
        if (!container) return;
        
        const page = Number(pagination.page) || 1;
        const pages = Number(pagination.pages) || 1;
        const navContainer = container.querySelector('nav[aria-label="Paginació"]');
        if (!navContainer) return;

        if (pages <= 1) {
            navContainer.innerHTML = '';
            return;
        }
        
        let navHtml = '';
        
        // Botó Anterior
        if (page > 1) {
            navHtml += `
                <button type="button" data-page="${page - 1}"
                    class="bg-colorPrimary/10 text-colorPrimary hover:bg-colorPrimary-hover hover:text-colorBtnText border border-colorPrimary/30 px-3 py-1.5 rounded-md font-medium transition-colors flex items-center gap-1 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                    aria-label="Pàgina anterior">
                    <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i> Anterior
                </button>`;
        }
        
        // Nombres de pàgina
        let start = Math.max(1, page - 1);
        let end = Math.min(pages, start + 2);
        start = Math.max(1, end - 2);
        
        for (let i = start; i <= end; i++) {
            if (i === page) {
                navHtml += `<span class="w-7 h-7 bg-colorPrimary text-colorBtnText rounded-md flex items-center justify-center font-bold" aria-current="page">${i}</span>`;
            } else {
                navHtml += `
                    <button type="button" data-page="${i}"
                        class="w-7 h-7 bg-colorPrimary/10 hover:bg-colorPrimary-hover text-colorPrimary border border-colorPrimary/30 hover:text-colorBtnText rounded-md flex items-center justify-center font-medium transition-colors cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                        aria-label="Anar a la pàgina ${i}">
                        ${i}
                    </button>`;
            }
        }
        
        // Botó Següent
        if (page < pages) {
            navHtml += `
                <button type="button" data-page="${page + 1}"
                    class="bg-colorPrimary hover:bg-colorPrimary-hover text-colorBtnText px-3 py-1.5 rounded-md font-medium transition-colors flex items-center gap-1 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-colorPrimary focus-visible:ring-offset-2"
                    aria-label="Pàgina següent">
                    Següent <i class="fa-solid fa-arrow-right text-[10px]" aria-hidden="true"></i>
                </button>`;
        }
        
        navContainer.innerHTML = navHtml;

        // Assignar esdeveniments AJAX als botons de pàgina
        navContainer.querySelectorAll('button[data-page]').forEach(btn => {
            btn.addEventListener('click', () => {
                state.currentPage = Number(btn.dataset.page);
                loadArticles();
            });
        });
    }
    
    /**
     * Aplica filtres i recarrega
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
        await Promise.all([loadCart(), loadWishlist()]);
        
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
        document.querySelectorAll('input[name="sort"]').forEach(checkbox => {
            checkbox.addEventListener('change', (e) => {
                if (e.target.checked) {
                    document.querySelectorAll('input[name="sort"]').forEach(cb => {
                        if (cb !== e.target) cb.checked = false;
                    });
                    const order = e.target.dataset.order || 'DESC';
                    applyFilters({ sort: e.target.value, order });
                }
            });
        });
        
        // Configurar selector de quantitat per pàgina (evitant submit tradicional)
        const limitSelect = document.getElementById('qt_pagines_select');
        if (limitSelect) {
            limitSelect.removeAttribute('onchange'); // Elimina el this.form.submit() inline si hi és
            limitSelect.addEventListener('change', (e) => {
                e.preventDefault();
                applyFilters({ limit: parseInt(e.target.value, 10) });
            });
        }

        // Configurar enllaços de paginació inicial renderitzada per PHP per a que vagin per AJAX
        const initialNav = document.querySelector('#pagination-container nav[aria-label="Paginació"]');
        if (initialNav) {
            initialNav.addEventListener('click', (e) => {
                const link = e.target.closest('a[href]');
                if (!link) return;
                e.preventDefault();
                const url = new URL(link.href, window.location.origin);
                const targetPage = Number(url.searchParams.get('p')) || 1;
                state.currentPage = targetPage;
                loadArticles();
            });
        }
        
        // Inicialitzar tooltips accessibles amb delegació d'esdeveniments
        initAccessibleTooltips();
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