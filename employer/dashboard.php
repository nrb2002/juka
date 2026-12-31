<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('employer');

$pageTitle = 'Dashboard employeur';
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
            <a href="<?= appUrl('employer/profile.php') ?>" class="btn btn-outline-primary btn-sm">
                Mon organisation
            </a>
            <button class="btn btn-outline-danger btn-sm" data-juka-logout>
                Déconnexion
            </button>
        </div>
    </div>
</nav>

<main class="container py-4">

    <h2 class="mb-4">Dashboard employeur</h2>

    <div id="feedback" class="alert d-none"></div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0">Complétion du profil</h5>
                <strong id="completionValue">0%</strong>
            </div>

            <div class="progress" style="height: 12px;">
                <div
                    id="completionBar"
                    class="progress-bar"
                    role="progressbar"
                    style="width:0%"
                ></div>
            </div>

            <p class="text-muted small mt-2 mb-0" id="profileMessage"></p>

            <a href="<?= appUrl('employer/profile.php') ?>" class="btn btn-primary btn-sm mt-3">
                Gérer mon organisation
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total des offres</p>
                    <h3 id="totalJobs">0</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Actives</p>
                    <h3 id="activeJobs">0</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Brouillons</p>
                    <h3 id="draftJobs">0</h3>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Clôturées</p>
                    <h3 id="closedJobs">0</h3>
                </div>
            </div>
        </div>

    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Gestion des offres</h4>

        <a href="<?= appUrl('employer/job-form.php') ?>" class="btn btn-primary">
            + Nouvelle offre
        </a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div id="jobsContainer">
                <p class="text-muted mb-0">Chargement des offres...</p>
            </div>

            <a href="<?= appUrl('employer/jobs.php') ?>" class="btn btn-outline-primary btn-sm mt-3">
                Voir toutes les offres
            </a>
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

async function loadDashboard() {
    try {
        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/dashboard.php`,
            { credentials: 'same-origin' }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Impossible de charger le dashboard.');
        }

        document.getElementById('completionValue').textContent =
            `${data.profile_completion}%`;

        document.getElementById('completionBar').style.width =
            `${data.profile_completion}%`;

        document.getElementById('profileMessage').textContent =
            data.profile_exists
                ? 'Votre profil organisation est enregistré.'
                : 'Commencez par créer le profil de votre organisation.';

        document.getElementById('totalJobs').textContent =
            data.statistics.total_jobs;

        document.getElementById('activeJobs').textContent =
            data.statistics.active_jobs;

        document.getElementById('draftJobs').textContent =
            data.statistics.draft_jobs;

        document.getElementById('closedJobs').textContent =
            data.statistics.closed_jobs;

    } catch (error) {
        feedback.className = 'alert alert-danger';
        feedback.textContent = error.message;
    }
}

async function loadRecentJobs() {
    const container = document.getElementById('jobsContainer');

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
            container.innerHTML = '<p class="text-muted mb-0">Aucune offre publiée ou enregistrée.</p>';
            return;
        }

        container.innerHTML = data.jobs.slice(0, 5).map(job => `
            <div class="border-bottom py-3">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <strong>${escapeHTML(job.job_title)}</strong>
                        <div class="small text-muted">
                            ${escapeHTML(job.city)}, ${escapeHTML(job.province)}
                        </div>
                    </div>
                    <span class="badge ${
                        job.status === 'published' ? 'text-bg-success' :
                        job.status === 'draft' ? 'text-bg-secondary' :
                        'text-bg-dark'
                    }">${escapeHTML(job.status)}</span>
                </div>
            </div>
        `).join('');

    } catch (error) {
        container.textContent = error.message;
    }
}

loadDashboard();
loadRecentJobs();
</script>

</body>
</html>
