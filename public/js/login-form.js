// Avisos del formulario de acceso. Los errores de campo se muestran junto al dato y los mensajes generales afectan al formulario completo.
/**
 * login-form.js - Validació simple per formulari de login
 * 
 * Només valida camps requerits (no fortalesa password).
 * El servidor verifica credencials amb password_verify().
 * Enviament normal del formulari (no AJAX).
 * 
 * @package ProjectCiro\Public\JS
 */

(function() {
    'use strict';

    const SELECTORS = {
        form: 'form[id="formulari"]',
        email: '#email',
        password: '#password',
        submitBtn: 'button[type="submit"]',
        messageEl: '.form-message',
        errorEls: '.form-error'
    };

    const MESSAGES = {
        email: {
            required: 'El correu electrònic és obligatori.',
            invalid: 'Format de correu electrònic no vàlid.'
        },
        password: {
            required: 'La contrasenya és obligatòria.'
        },
        generic: {
            error: 'Revisa els camps assenyalats.'
        }
    };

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

    function showFormMessage(message, state = 'error') {
        const msgEl = document.querySelector('.form-message');
        if (msgEl) {
            msgEl.textContent = message;
            msgEl.dataset.state = state;
            msgEl.hidden = false;
            msgEl.setAttribute('role', 'alert');
            msgEl.setAttribute('aria-live', 'polite');
        }
    }

    function hideFormMessage() {
        const msgEl = document.querySelector('.form-message');
        if (msgEl) {
            msgEl.hidden = true;
            msgEl.textContent = '';
        }
    }

    function validateField(input) {
        const name = input.name;
        const value = input.value.trim();

        if (input.hasAttribute('required') && !value) {
            showFieldError(input, MESSAGES[name]?.required || 'Aquest camp és obligatori.');
            return false;
        }

        if (name === 'email' && value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            showFieldError(input, MESSAGES.email.invalid);
            return false;
        }

        clearFieldError(input);
        return true;
    }

    function validateForm(form) {
        const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!validateField(input)) {
                isValid = false;
            }
        });

        return isValid;
    }

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.querySelector('form[id="formulari"]');
        if (!form) return;

        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', () => {
                if (input.hasAttribute('required') || input.value.trim()) {
                    validateField(input);
                }
            });

            input.addEventListener('input', () => {
                if (input.getAttribute('aria-invalid') === 'true') {
                    validateField(input);
                }
            });
        });

        // Submit normal del formulari (no AJAX)
        form.addEventListener('submit', (e) => {
            if (!validateForm(form)) {
                e.preventDefault();
                showFormMessage('Revisa els camps assenyalats.', 'error');
                const firstError = form.querySelector('[aria-invalid="true"]');
                if (firstError) firstError.focus();
                return;
            }

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = 'Entrant...';
                submitBtn.classList.add('opacity-75', 'cursor-wait');
            }
        });
    });

})();