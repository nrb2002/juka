document.addEventListener('DOMContentLoaded', async () => {
    const loginForm = document.getElementById('loginForm');
    const loginButton = document.getElementById('loginButton');
    const loginMessage = document.getElementById('loginMessage');
    const csrfTokenInput = document.getElementById('csrfToken');

    if (!loginForm || !loginButton || !loginMessage || !csrfTokenInput) {
        return;
    }

    const baseUrl = window.JUKA_BASE_URL || '';

    function showMessage(message, type = 'danger') {
        loginMessage.textContent = message;
        loginMessage.className = `alert alert-${type}`;
    }

    // Retrieve CSRF token.
    try {
        const response = await fetch(
            `${baseUrl}/api/auth/csrf.php`,
            {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const result = await response.json();

        if (!response.ok || !result.success || !result.csrf_token) {
            throw new Error('Impossible de vérifier votre session.');
        }

        csrfTokenInput.value = result.csrf_token;

    } catch (error) {
        showMessage(
            'Impossible de préparer la connexion. Actualisez la page et réessayez.'
        );
        loginButton.disabled = true;
        return;
    }

    // Submit login form.
    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();

        loginButton.disabled = true;
        loginButton.textContent = 'Connexion en cours...';
        loginMessage.classList.add('d-none');

        const payload = {
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            csrf_token: csrfTokenInput.value
        };

        try {
            const response = await fetch(
                `${baseUrl}/api/auth/login.php`,
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'Échec de la connexion.'
                );
            }

            showMessage(
                result.message || 'Connexion réussie.',
                'success'
            );

            window.location.href =
                result.redirect || `${baseUrl}/dashboard.php`;

        } catch (error) {
            showMessage(error.message);
            loginButton.disabled = false;
            loginButton.textContent = 'Se connecter';
        }
    });
});
