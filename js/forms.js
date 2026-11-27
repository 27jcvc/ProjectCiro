// Validació i missatges en pantalla dels formularis d'accés i registre.
// El lloc encara no té servidor d'autenticació: l'enviament es gestiona al
// navegador perquè l'usuari rebi sempre una resposta dins la mateixa pàgina.

(function () {
    'use strict';

    var form = document.getElementById('formulari');
    if (!form) {
        return;
    }

    var status = document.getElementById('form-status');
    var isRegister = !!document.getElementById('confirm_password');

    function setStatus(message, state) {
        if (!status) {
            return;
        }
        status.textContent = message;
        status.dataset.state = state;
        status.hidden = false;
    }

    function clearStatus() {
        if (!status) {
            return;
        }
        status.textContent = '';
        status.hidden = true;
        status.removeAttribute('data-state');
    }

    function showFieldError(input, message) {
        var error = document.getElementById(input.id + '-error');
        input.setAttribute('aria-invalid', 'true');
        if (error) {
            error.textContent = message;
            error.hidden = false;
        }
    }

    function clearFieldErrors() {
        form.querySelectorAll('.form-error').forEach(function (error) {
            error.textContent = '';
            error.hidden = true;
        });
        form.querySelectorAll('[aria-invalid]').forEach(function (input) {
            input.removeAttribute('aria-invalid');
        });
    }

    form.addEventListener('submit', function (event) {
        // Evita l'enviament POST, que acabava en un error 405 sense explicació
        event.preventDefault();
        clearStatus();
        clearFieldErrors();

        var email = document.getElementById('email');
        var password = document.getElementById('password');
        var firstInvalid = null;

        function mark(invalid) {
            firstInvalid = firstInvalid || invalid;
        }

        if (isRegister) {
            var nom = document.getElementById('nom');
            var confirmPassword = document.getElementById('confirm_password');

            if (!nom.value.trim()) {
                showFieldError(nom, 'Escriu el teu nom.');
                mark(nom);
            }

            if (!email.value.trim() || !email.validity.valid) {
                showFieldError(email, 'Escriu una adreça de correu electrònic vàlida.');
                mark(email);
            }

            if (password.value.length < 8) {
                showFieldError(password, 'La contrasenya ha de tenir com a mínim 8 caràcters.');
                mark(password);
            }

            if (!confirmPassword.value || confirmPassword.value !== password.value) {
                showFieldError(confirmPassword, 'Les contrasenyes no coincideixen.');
                mark(confirmPassword);
            }

            if (firstInvalid) {
                setStatus('No s\'ha pogut completar el registre: revisa els missatges dels camps marcats.', 'error');
                firstInvalid.focus();
                return;
            }

            setStatus('Registre completat!', 'success');
            return;
        }

        if (!email.value.trim() || !email.validity.valid) {
            showFieldError(email, 'Escriu una adreça de correu electrònic vàlida.');
            mark(email);
        }

        if (!password.value) {
            showFieldError(password, 'Escriu la teva contrasenya.');
            mark(password);
        }

        if (firstInvalid) {
            setStatus('No s\'ha pogut iniciar la sessió: revisa els missatges dels camps marcats.', 'error');
            firstInvalid.focus();
            return;
        }

        setStatus('No s\'ha pogut iniciar la sessió: aquest lloc encara no té un servei d\'autenticació connectat, així que les dades no s\'han enviat enlloc. Torna-ho a provar més endavant.', 'error');
    });
})();
