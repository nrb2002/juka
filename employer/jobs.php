<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('employer');

$pageTitle = 'Mes offres d’emploi';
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

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="<?= appUrl('employer/dashboard.php') ?>" class="text-decoration-none">
                ← Dashboard
            </a>
            <h2 class="mt-2 mb-0">Mes offres d’emploi</h2>
        </div>

        <a href="<?= appUrl('employer/job-form.php') ?>" class="btn btn-primary">
            + Nouvelle offre
        </a>
    </div>

    <div id="feedback" class="alert d-none"></div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="jobsContainer">
                Chargement des offres...
            </div>
        </div>
    </div>

</main>

<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Déconnexion</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Voulez-vous vraiment vous déconnecter ?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmLogout">Déconnexion</button>
            </div>
        </div>
    </div>
</div>

<script>
window.JUKA_BASE_URL = <?= json_encode($baseUrl) ?>;
window.JUKA_CSRF_TOKEN = <?= json_encode(csrfToken()) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= appUrl('assets/js/logout.js') ?>"></script>

<script>
const container = document.getElementById('jobsContainer');
const feedback = document.getElementById('feedback');

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function showFeedback(message, type = 'success') {
    feedback.className = `alert alert-${type}`;
    feedback.textContent = message;
}

async function performAction(action, jobId) {
    if (
        (action === 'delete' && !confirm('Voulez-vous vraiment supprimer cette offre ?')) ||
        (action === 'close' && !confirm('Voulez-vous clôturer cette offre ?')) ||
        (action === 'publish' && !confirm('Voulez-vous publier cette offre ?'))
    ) {
        return;
    }

    const body = new URLSearchParams({
        csrf_token: window.JUKA_CSRF_TOKEN,
        action,
        job_id: jobId
    });

    try {
        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/jobs.php`,
            {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Opération impossible.');
        }

        showFeedback(data.message);
        loadJobs();

    } catch (error) {
        showFeedback(error.message, 'danger');
    }
}

async function loadJobs() {
    try {
        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/jobs.php`,
            { credentials: 'same-origin' }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Impossible de charger les offres.');
        }

        if (!data.jobs.length) {
            container.innerHTML = '<p class="text-muted mb-0">Vous n’avez pas encore créé d’offre.</p>';
            return;
        }

        container.innerHTML = data.jobs.map(job => `
            <div class="border-bottom py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between gap-3">

                    <div>
                        <h5>${escapeHTML(job.job_title)}</h5>

                        <p class="text-muted small mb-2">
                            ${escapeHTML(job.city)}, ${escapeHTML(job.province)}
                            · ${escapeHTML(job.employment_type)}
                        </p>

                        <span class="badge ${
                            job.status === 'published' ? 'text-bg-success' :
                            job.status === 'draft' ? 'text-bg-secondary' :
                            'text-bg-dark'
                        }">${escapeHTML(job.status)}</span>
                    </div>

                    <div class="d-flex flex-wrap gap-2 align-items-center">

                        <a
                            href="${window.JUKA_BASE_URL}/employer/job-form.php?job_id=${job.id}"
                            class="btn btn-outline-primary btn-sm"
                        >Modifier</a>

                        ${
                            job.status === 'draft'
                            ? `<button class="btn btn-success btn-sm" data-action="publish" data-id="${job.id}">Publier</button>`
                            : ''
                        }

                        ${
                            job.status === 'published'
                            ? `<button class="btn btn-warning btn-sm" data-action="close" data-id="${job.id}">Clôturer</button>`
                            : ''
                        }

                        <button
                            class="btn btn-outline-danger btn-sm"
                            data-action="delete"
                            data-id="${job.id}"
                        >Supprimer</button>

                    </div>
                </div>
            </div>
        `).join('');

    } catch (error) {
        showFeedback(error.message, 'danger');
    }
}

container.addEventListener('click', event => {
    const button = event.target.closest('[data-action]');

    if (!button) return;

    performAction(button.dataset.action, button.dataset.id);
});

loadJobs();
</script>

</body>
</html>
