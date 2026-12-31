<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('employer');

$pageTitle = 'Profil de mon organisation';
$csrfToken = csrfToken();
$baseUrl = rtrim(BASE_URL, '/');

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Juka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= appUrl('assets/css/style.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand" href="<?= appUrl('index.php') ?>">
            <img src="<?= appUrl('assets/images/juka-logo.png') ?>" height="42" alt="Juka">
        </a>

        <div class="ms-auto d-flex gap-2">
            <a href="<?= appUrl('employer/dashboard.php') ?>" class="btn btn-outline-primary btn-sm">
                Dashboard
            </a>

            <button class="btn btn-outline-danger btn-sm" data-juka-logout>
                Déconnexion
            </button>
        </div>
    </div>
</nav>

<main class="container py-4">

    <a href="<?= appUrl('employer/dashboard.php') ?>" class="text-decoration-none">
        ← Retour au dashboard
    </a>

    <h2 class="mt-3 mb-4">Profil de mon organisation</h2>

    <div id="feedback" class="alert d-none" role="alert"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form id="profileForm" enctype="multipart/form-data">

                <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                <div class="mb-4">
                    <label class="form-label">Logo de l'organisation</label>

                    <div class="mb-3">
                        <img
                            id="logoPreview"
                            src=""
                            alt="Logo de l'organisation"
                            class="img-thumbnail d-none"
                            style="max-width:150px; max-height:150px; object-fit:contain;"
                        >
                    </div>

                    <input
                        type="file"
                        class="form-control"
                        name="company_logo"
                        id="companyLogo"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <small class="text-muted">
                        JPG, PNG ou WEBP. Maximum 2 Mo.
                    </small>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nom de l'organisation *</label>
                        <input type="text" name="company_name" class="form-control" required maxlength="190">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Secteur d'activité *</label>
                        <input type="text" name="industry" class="form-control" required maxlength="150">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description de l'organisation</label>
                        <textarea name="company_description" class="form-control" rows="5"></textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Province *</label>
                        <input type="text" name="province" class="form-control" required maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ville *</label>
                        <input type="text" name="city" class="form-control" required maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email de contact *</label>
                        <input type="email" name="contact_email" class="form-control" required maxlength="190">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Téléphone *</label>
                        <input type="tel" name="contact_phone" class="form-control" required maxlength="30">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Site web</label>
                        <input type="url" name="website" class="form-control" placeholder="https://example.com">
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary" id="saveButton">
                        Enregistrer le profil
                    </button>
                </div>

            </form>

        </div>
    </div>

</main>

<!-- Logout modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Déconnexion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Voulez-vous vraiment vous déconnecter ?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Annuler
                </button>
                <button type="button" class="btn btn-danger" id="confirmLogout">
                    Déconnexion
                </button>
            </div>
        </div>
    </div>
</div>

<script>
window.JUKA_BASE_URL = <?= json_encode($baseUrl) ?>;
window.JUKA_CSRF_TOKEN = <?= json_encode($csrfToken) ?>;

console.log('Juka base URL: ', window.JUKA_BASE_URL);
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= appUrl('assets/js/logout.js') ?>"></script>

<script>
const form = document.getElementById('profileForm');
const feedback = document.getElementById('feedback');
const logoInput = document.getElementById('companyLogo');
const logoPreview = document.getElementById('logoPreview');
const saveButton = document.getElementById('saveButton');

function showFeedback(message, type = 'success') {
    feedback.className = `alert alert-${type}`;
    feedback.textContent = message;
}

async function loadProfile() {
    try {
        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/profile.php`,
            { credentials: 'same-origin' }
        );

        const data = await response.json();

        if (!data.success) {
            throw new Error(data.message);
        }

        if (!data.profile) return;

        Object.keys(data.profile).forEach(key => {
            const field = form.elements.namedItem(key);

            if (field && field.type !== 'file') {
                field.value = data.profile[key] ?? '';
            }
        });

        if (data.profile.company_logo) {
            logoPreview.src = `${window.JUKA_BASE_URL}/${data.profile.company_logo}`;
            logoPreview.classList.remove('d-none');
        }

    } catch (error) {
        showFeedback(error.message || 'Impossible de charger le profil.', 'danger');
    }
}

logoInput.addEventListener('change', () => {
    const file = logoInput.files[0];

    if (!file) return;

    if (file.size > 2 * 1024 * 1024) {
        showFeedback('Le logo ne doit pas dépasser 2 Mo.', 'danger');
        logoInput.value = '';
        return;
    }

    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
        showFeedback('Format de logo non autorisé.', 'danger');
        logoInput.value = '';
        return;
    }

    logoPreview.src = URL.createObjectURL(file);
    logoPreview.classList.remove('d-none');
});

form.addEventListener('submit', async event => {
    event.preventDefault();

    saveButton.disabled = true;
    saveButton.textContent = 'Enregistrement...';

    try {
        const formData = new FormData(form);

        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/profile.php`,
            {
                method: 'POST',
                credentials: 'same-origin',
                body: formData
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Erreur lors de l’enregistrement.');
        }

        showFeedback(data.message);

        if (data.profile?.company_logo) {
            logoPreview.src = `${window.JUKA_BASE_URL}/${data.profile.company_logo}`;
            logoPreview.classList.remove('d-none');
        }

    } catch (error) {
        showFeedback(error.message, 'danger');
    } finally {
        saveButton.disabled = false;
        saveButton.textContent = 'Enregistrer le profil';
    }
});

loadProfile();
</script>

</body>
</html>
