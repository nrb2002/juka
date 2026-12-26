
document.addEventListener('DOMContentLoaded', () => {
    const logoutButtons = document.querySelectorAll('[data-juka-logout]');
    const logoutModal = document.getElementById('logoutModal');
    const confirmButton = document.getElementById('confirmLogout');

    if (!logoutButtons.length || !logoutModal || !confirmButton) {
        return;
    }

    const modal = new bootstrap.Modal(logoutModal);
    const baseUrl = window.JUKA_BASE_URL || '';

    logoutButtons.forEach(button => {
        button.addEventListener('click', () => {
            modal.show();
        });
    });

    confirmButton.addEventListener('click', async () => {
        confirmButton.disabled = true;
        confirmButton.textContent = 'Déconnexion...';

        try {
            const csrfResponse = await fetch(
                `${baseUrl}/api/auth/csrf.php`,
                {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json' }
                }
            );

            const csrf = await csrfResponse.json();

            if (!csrfResponse.ok || !csrf.success || !csrf.csrf_token) {
                throw new Error('Impossible de vérifier votre session.');
            }

            const response = await fetch(
                `${baseUrl}/api/auth/logout.php`,
                {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        csrf_token: csrf.csrf_token
                    })
                }
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(
                    result.message || 'La déconnexion a échoué.'
                );
            }

            window.location.href =
                result.redirect || `${baseUrl}/login.php`;

        } catch (error) {
            alert(error.message);
            confirmButton.disabled = false;
            confirmButton.textContent = 'Oui, me déconnecter';
        }
    });
});
