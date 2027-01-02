
document.addEventListener('DOMContentLoaded', async () => {
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const loginMessage = document.getElementById('loginMessage');
    const csrfTokenInput = document.getElementById('csrfToken');

    if (!loginForm || !loginButton || !loginMessage || !csrfTokenInput) {
        return;
    }

    const baseUrl = (window.JUKA_BASE_URL || '/juka').replace(/\/$/, '');

    const csrfUrl = `${baseUrl}/api/auth/csrf.php`;
    const loginUrl = `${baseUrl}/api/auth/login.php`;
    const dashboardUrl = `${baseUrl}/dashboard.php`;

    const originalButtonText = loginButton.textContent.trim();

    /* =====================================
       FEEDBACK MESSAGES
    ===================================== */

    function showMessage(message, type = 'error') {
        loginMessage.textContent = message;
        loginMessage.className = `auth-message show ${type}`;
        loginMessage.setAttribute('role', 'alert');
        loginMessage.setAttribute('aria-live', 'polite');
    }

    function hideMessage() {
        loginMessage.textContent = '';
        loginMessage.className = 'auth-message';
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

            const result = await response.json();

            if (!response.ok || !result.success || !result.csrf_token) {
                throw new Error(
                    result.message || 'Impossible de vérifier votre session.'
                );
            }

            csrfTokenInput.value = result.csrf_token;
            loginButton.disabled = false;

            return true;

        } catch (error) {
            showMessage(
                'Impossible de préparer la connexion. Actualisez la page et réessayez.'
            );

            loginButton.disabled = true;

            return false;
        }
    }

    /* =====================================
       PASSWORD VISIBILITY
    ===================================== */

    document.querySelectorAll('[data-toggle-password]').forEach(button => {
        button.addEventListener('click', () => {
            const input = document.getElementById(
                button.dataset.togglePassword
            );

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
       LOGIN SUBMISSION
    ===================================== */

    loginForm.addEventListener('submit', async event => {
        event.preventDefault();

        hideMessage();

        if (!loginForm.reportValidity()) return;

        if (!csrfTokenInput.value) {
            showMessage('Jeton de sécurité manquant. Actualisez la page.');
            await loadCsrfToken();
            return;
        }

        const payload = {
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            csrf_token: csrfTokenInput.value
        };

        loginButton.disabled = true;
        loginButton.innerHTML =
            '<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Connexion en cours...';

        try {
            const response = await fetch(loginUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            let result;

            try {
                result = await response.json();
            } catch {
                throw new Error('Le serveur a renvoyé une réponse invalide.');
            }

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Échec de la connexion.'
                );
            }

            showMessage(
                result.message || 'Connexion réussie.',
                'success'
            );

            window.location.href = result.redirect || dashboardUrl;

        } catch (error) {
            showMessage(
                error.message || 'Une erreur inattendue est survenue.'
            );

            loginButton.textContent = originalButtonText;

            await loadCsrfToken();
        }
    });

    /* =====================================
       INITIALIZATION
    ===================================== */

    await loadCsrfToken();
});
