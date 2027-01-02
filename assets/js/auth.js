
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');

    if (!form) return;

    const messageBox = document.getElementById('formMessage');
    const submitButton = document.getElementById('registerButton');
    const csrfInput = document.getElementById('csrfToken');

    const baseUrl = (window.JUKA_BASE_URL || '/juka').replace(/\/$/, '');

    const csrfUrl = `${baseUrl}/api/auth/csrf.php`;
    const registerUrl = `${baseUrl}/api/auth/register.php`;
    const dashboardUrl = `${baseUrl}/dashboard.php`;

    const originalButtonText = submitButton.textContent.trim();

    /* =====================================
       FEEDBACK MESSAGES
    ===================================== */

    function showMessage(message, type = 'error') {
        if (!messageBox) return;

        messageBox.textContent = message;
        messageBox.className = `auth-message show ${type}`;
        messageBox.setAttribute('role', 'alert');
        messageBox.setAttribute('aria-live', 'polite');
    }

    function hideMessage() {
        if (!messageBox) return;

        messageBox.textContent = '';
        messageBox.className = 'auth-message';
    }

    /* =====================================
       CSRF SECURITY
    ===================================== */

    async function loadCsrfToken() {
        try {
            const response = await fetch(csrfUrl, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success || !data.csrf_token) {
                throw new Error(
                    data.message || 'Impossible de sécuriser le formulaire.'
                );
            }

            csrfInput.value = data.csrf_token;
            submitButton.disabled = false;

            return true;

        } catch (error) {
            showMessage(error.message || 'Erreur de sécurité. Réessayez.');

            submitButton.disabled = true;

            return false;
        }
    }

    /* =====================================
       PASSWORD VISIBILITY
    ===================================== */

    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const inputId = button.dataset.togglePassword;
            const input = document.getElementById(inputId);

            if (!input) return;

            const isPassword = input.type === 'password';

            input.type = isPassword ? 'text' : 'password';

            const icon = button.querySelector('i');

            if (icon) {
                icon.className = isPassword
                    ? 'bi bi-eye-slash'
                    : 'bi bi-eye';
            }

            button.setAttribute('aria-pressed', String(isPassword));
            button.setAttribute(
                'aria-label',
                isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'
            );
        });
    });

    /* =====================================
       FORM VALIDATION
    ===================================== */

    function validateForm() {
        if (!form.reportValidity()) {
            return false;
        }

        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('passwordConfirmation').value;

        if (password.length < 10) {
            showMessage('Le mot de passe doit contenir au moins 10 caractères.');
            return false;
        }

        if (password !== confirmation) {
            showMessage('Les mots de passe ne correspondent pas.');
            return false;
        }

        const selectedRoles = form.querySelectorAll(
            'input[name="roles"]:checked'
        );

        if (selectedRoles.length === 0) {
            showMessage('Veuillez sélectionner au moins un type de compte.');
            return false;
        }

        if (!csrfInput.value) {
            showMessage('Jeton de sécurité manquant. Actualisez la page.');
            return false;
        }

        return true;
    }

    /* =====================================
       REGISTRATION SUBMISSION
    ===================================== */

    form.addEventListener('submit', async event => {
        event.preventDefault();

        hideMessage();

        if (!validateForm()) return;

        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('passwordConfirmation').value;

        const selectedRoles = Array.from(
            form.querySelectorAll('input[name="roles"]:checked')
        ).map(input => input.value);

        const formData = {
            first_name: document.getElementById('firstName').value.trim(),
            last_name: document.getElementById('lastName').value.trim(),
            email: document.getElementById('email').value.trim(),
            phone: document.getElementById('phone').value.trim(),
            password: password,
            password_confirmation: confirmation,
            roles: selectedRoles,
            csrf_token: csrfInput.value
        };

        submitButton.disabled = true;
        submitButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Création du compte...';

        try {
            const response = await fetch(registerUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            let data;

            try {
                data = await response.json();
            } catch {
                throw new Error('Le serveur a renvoyé une réponse invalide.');
            }

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Impossible de créer votre compte.'
                );
            }

            showMessage(
                data.message || 'Votre compte a été créé avec succès.',
                'success'
            );

            window.location.href = data.redirect || dashboardUrl;

        } catch (error) {
            showMessage(
                error.message || 'Une erreur inattendue est survenue.'
            );

            submitButton.textContent = originalButtonText;

            await loadCsrfToken();
        }
    });

    /* =====================================
       INITIALIZATION
    ===================================== */

    loadCsrfToken();
});
