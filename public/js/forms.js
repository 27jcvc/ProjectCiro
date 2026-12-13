/**
 * forms.js - Validació client-side accessible per formularis
 * 
 * Funcionalitats:
 * - Validació en temps real (blur/submit)
 * - Missatges d'error accessibles (aria-live, role="alert")
 * - Gestió d'estats visuals (data-state="error|success")
 * - Prevenció d'enviament si hi ha errors
 * 
 * @package ProjectCiro\Public\JS
 * @author Ciro Team
 * @version 2.0
 */

(function() {
    'use strict';

    // ============================================================
    // CONFIGURACIÓ
    // ============================================================
    const SELECTORS = {
        form: 'form[id="formulari"]',
        email: '#email',
        password: '#password',
        confirmPassword: '#confirm_password',
        nom: '#nom',
        submitBtn: 'button[type="submit"]',
        statusMsg: '#form-status',
        errorEls: '.form-error',
        helpEls: '.form-help',
        messageEl: '.form-message'
    };

    const PATTERNS = {
        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        // Mínim 8 chars, 1 majúscula, 1 minúscula, 1 número
        password: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/
    };

    const MESSAGES = {
        email: {
            required: 'El correu electrònic és obligatori.',
            invalid: 'Format de correu electrònic no vàlid.'
        },
        password: {
            required: 'La contrasenya és obligatòria.',
            weak: 'Mínim 8 caràcters, una majúscula, una minúscula i un número.'
        },
        confirmPassword: {
            required: 'Confirma la contrasenya.',
            mismatch: 'Les contrasenyes no coincideixen.'
        },
        nom: {
            required: 'El nom és obligatori.',
            short: 'El nom ha de tenir almenys 2 caràcters.'
        },
        generic: {
            error: 'Hi ha errors al formulari. Revisa els camps.',
            success: 'Formulari enviat correctament.'
        }
    };

    // ============================================================
    // UTILITATS
    // ============================================================

    /**
     * Mostra error en un camp específic
     * @param {HTMLInputElement} input - Element input
     * @param {string} message - Missatge d'error
     */
    function showFieldError(input, message) {
        const errorId = input.id + '-error';
        const errorEl = document.getElementById(errorId);
        if (errorEl) {
            errorEl.textContent = message;
            errorEl.hidden = false;
        }
        input.setAttribute('aria-invalid', 'true');
        input.classList.add('border-red-500', 'focus:ring-red-500');
        input.classList.remove('border-colorBorderDark', 'focus:ring-colorBorder');
    }

    /**
     * Neteja error d'un camp
     * @param {HTMLInputElement} input - Element input
     */
    function clearFieldError(input) {
        const errorId = input.id + '-error';
        const errorEl = document.getElementById(errorId);
        if (errorEl) {
            errorEl.textContent = '';
            errorEl.hidden = true;
        }
        input.removeAttribute('aria-invalid');
        input.classList.remove('border-red-500', 'focus:ring-red-500');
        input.classList.add('border-colorBorderDark', 'focus:ring-colorBorder');
    }

    /**
     * Mostra missatge global del formulari
     * @param {string} message - Missatge
     * @param {'error'|'success'} state - Estat
     */
    function showFormMessage(message, state = 'error') {
        const msgEl = document.querySelector(SELECTORS.messageEl);
        if (msgEl) {
            msgEl.textContent = message;
            msgEl.dataset.state = state;
            msgEl.hidden = false;
            // Per a lectors de pantalla
            msgEl.setAttribute('role', 'alert');
            msgEl.setAttribute('aria-live', 'polite');
        }
    }

    /**
     * Amaga missatge global
     */
    function hideFormMessage() {
        const msgEl = document.querySelector(SELECTORS.messageEl);
        if (msgEl) {
            msgEl.hidden = true;
            msgEl.textContent = '';
        }
    }

    /**
     * Valida un camp individual
     * @param {HTMLInputElement} input - Element input
     * @returns {boolean} - True si vàlid
     */
    function validateField(input) {
        const name = input.name;
        const value = input.value.trim();

        // Requerit
        if (input.hasAttribute('required') && !value) {
            showFieldError(input, MESSAGES[name]?.required || 'Aquest camp és obligatori.');
            return false;
        }

        // Validacions específiques
        switch (name) {
            case 'email':
                if (value && !PATTERNS.email.test(value)) {
                    showFieldError(input, MESSAGES.email.invalid);
                    return false;
                }
                break;

            case 'password':
                if (value && !PATTERNS.password.test(value)) {
                    showFieldError(input, MESSAGES.password.weak);
                    return false;
                }
                break;

            case 'confirm_password':
                const password = document.querySelector(SELECTORS.password)?.value;
                if (value && password !== value) {
                    showFieldError(input, MESSAGES.confirmPassword.mismatch);
                    return false;
                }
                break;

            case 'nom':
                if (value && value.length < 2) {
                    showFieldError(input, MESSAGES.nom.short);
                    return false;
                }
                break;
        }

        clearFieldError(input);
        return true;
    }

    /**
     * Valida tot el formulari
     * @param {HTMLFormElement} form - Formulari
     * @returns {boolean} - True si tot és vàlid
     */
    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        // Validació addicional: confirm_password
        const password = form.querySelector(SELECTORS.password);
        const confirmPassword = form.querySelector(SELECTORS.confirmPassword);
        if (password && confirmPassword && password.value !== confirmPassword.value) {
            showFieldError(confirmPassword, MESSAGES.confirmPassword.mismatch);
            isValid = false;
        }

        return isValid;
    }

    // ============================================================
    // INICIALITZACIÓ
    // ============================================================

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector(SELECTORS.form);
        if (!form) return;

        // Validació en temps real (blur)
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            // Validar al sortir del camp
            input.addEventListener('blur', () => {
                if (input.hasAttribute('required') || input.value.trim()) {
                    validateField(input);
                }
            });

            // Netejar error en escriure
            input.addEventListener('input', () => {
                if (input.getAttribute('aria-invalid') === 'true') {
                    validateField(input);
                }
            });
        });

        // Submit del formulari
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            hideFormMessage();

            if (!validateForm(form)) {
                showFormMessage(MESSAGES.generic.error, 'error');
                // Focus al primer camp amb error
                const firstError = form.querySelector('[aria-invalid="true"]');
                if (firstError) {
                    firstError.focus();
                }
                return;
            }

            // Desactivar botó pendant enví
            const submitBtn = form.querySelector(SELECTORS.submitBtn);
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Enviant...';
                submitBtn.classList.add('opacity-75', 'cursor-wait');
            }

            try {
                // Enviar via fetch (AJAX) o submit normal
                const formData = new FormData(form);
                const action = form.action || window.location.href;

                const response = await fetch(action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showFormMessage(result.message || MESSAGES.generic.success, 'success');
                    // Redirigir si hi ha URL
                    if (result.redirect) {
                        setTimeout(() => window.location.href = result.redirect, 1000);
                    } else if (result.data?.redirect) {
                        setTimeout(() => window.location.href = result.data.redirect, 1000);
                    } else {
                        // Recarregar pàgina per defecte
                        setTimeout(() => window.location.reload(), 1000);
                    }
                } else {
                    showFormMessage(result.message || MESSAGES.generic.error, 'error');
                    if (result.errors) {
                        // Mostrar errors de camps específics
                        Object.entries(result.errors).forEach(([field, msg]) => {
                            const input = form.querySelector(`[name="${field}"]`);
                            if (input) showFieldError(input, msg);
                        });
                    }
                }
            } catch (err) {
                console.error('Form error:', err);
                showFormMessage('Error de connexió. Torna a provar.', 'error');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = submitBtn.dataset.originalText || 'Enviar';
                    submitBtn.classList.remove('opacity-75', 'cursor-wait');
                }
            }
        });

        // Guardar text original del botó
        const submitBtn = form.querySelector(SELECTORS.submitBtn);
        if (submitBtn) {
            submitBtn.dataset.originalText = submitBtn.textContent;
        }
    });

})();