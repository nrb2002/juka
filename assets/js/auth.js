document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registerForm');

    if (!form) return;

    const messageBox = document.getElementById('formMessage');
    const submitButton = document.getElementById('registerButton');
    const csrfInput = document.getElementById('csrfToken');

    const csrfUrl = '/juka/api/auth/csrf.php';
    const registerUrl = '/juka/api/auth/register.php';

    // Display feedback messages.
    function showMessage(message, type = 'danger') {
        messageBox.textContent = message;
        messageBox.className = `alert alert-${type}`;
    }

    function hideMessage() {
        messageBox.textContent = '';
        messageBox.className = 'alert d-none';
    }

    // Retrieve the CSRF token.
    async function loadCsrfToken() {
        try {
            const response = await fetch(csrfUrl, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const data = await response.json();

            if (!response.ok || !data.success || !data.csrf_token) {
                throw new Error('Impossible de sécuriser le formulaire.');
            }

            csrfInput.value = data.csrf_token;

        } catch (error) {
            showMessage(error.message);
            submitButton.disabled = true;
        }
    }

    // Show/hide password.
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
        });
    });

    // Submit registration form.
    form.addEventListener('submit', async event => {
        event.preventDefault();
        hideMessage();

        if (!form.reportValidity()) return;

        const password = document.getElementById('password').value;
        const confirmation = document.getElementById('passwordConfirmation').value;

        if (password.length < 10) {
            showMessage('Le mot de passe doit contenir au moins 10 caractères.');
            return;
        }

        if (password !== confirmation) {
            showMessage('Les mots de passe ne correspondent pas.');
            return;
        }

        const selectedRoles = Array.from(
            form.querySelectorAll('input[name="roles"]:checked')
        ).map(input => input.value);

        if (selectedRoles.length === 0) {
            showMessage('Veuillez sélectionner au moins un type de compte.');
            return;
        }

        if (!csrfInput.value) {
            showMessage('Jeton de sécurité manquant. Actualisez la page.');
            return;
        }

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
            '<span class="spinner-border spinner-border-sm me-2"></span>Création du compte...';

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

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Une erreur est survenue.');
            }

            showMessage(data.message, 'success');

            // Navigate to the dashboard after successful registration.
            window.location.href = data.redirect || '/juka/dashboard.php';

        } catch (error) {
            showMessage(error.message);
            submitButton.disabled = false;
            submitButton.textContent = 'Créer mon compte';

            // Refresh CSRF token if necessary.
            await loadCsrfToken();
        }
    });

    // Initialize form security.
    loadCsrfToken();
});
