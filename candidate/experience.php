<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

$pageTitle = 'Mes expériences professionnelles';
$csrfToken = csrfToken();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Juka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(appUrl('assets/css/style.css')) ?>">
</head>

<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand" href="<?= e(appUrl('dashboard.php')) ?>">
            <img src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                 alt="Juka" height="42">
        </a>

        <div class="d-flex align-items-center gap-3">
            <a href="<?= e(appUrl('dashboard.php')) ?>"
               class="btn btn-outline-primary btn-sm">
                Tableau de bord
            </a>

            <button class="btn btn-outline-danger btn-sm"
                    id="logoutButton"
                    data-juka-logout>
                Déconnexion
            </button>
        </div>
    </div>
</nav>

<main class="container py-5">

    <div class="mb-4">
        <a href="<?= e(appUrl('candidate/profile.php')) ?>"
           class="text-decoration-none">
            ← Retour au profil
        </a>
    </div>

    <div class="mb-4">
        <h1 class="h3 fw-bold">Mes expériences professionnelles</h1>
        <p class="text-muted">
            Présentez votre parcours professionnel, vos postes et vos responsabilités.
        </p>
    </div>

    <div id="feedback" class="alert d-none" role="alert"></div>

    <div class="row g-4">

        <!-- Experience list -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="h5 fw-bold mb-0">Mon parcours professionnel</h2>

                        <button type="button"
                                class="btn btn-primary btn-sm"
                                id="addExperienceButton">
                            + Ajouter
                        </button>
                    </div>

                    <div id="experienceList">
                        <p class="text-muted">Chargement des expériences...</p>
                    </div>

                </div>
            </div>

        </div>

        <!-- Experience form -->
        <div class="col-lg-5" id="experienceFormSection">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h2 class="h5 fw-bold mb-4" id="formTitle">
                        Ajouter une expérience
                    </h2>

                    <form id="experienceForm">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= e($csrfToken) ?>">

                        <input type="hidden"
                               name="experience_id"
                               id="experienceId">

                        <div class="mb-3">
                            <label class="form-label" for="companyName">
                                Entreprise *
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="companyName"
                                   name="company_name"
                                   maxlength="190"
                                   required
                                   placeholder="Ex. Congo Empire">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="jobTitle">
                                Poste occupé *
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="jobTitle"
                                   name="job_title"
                                   maxlength="150"
                                   required
                                   placeholder="Ex. Développeur Web">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="location">
                                Lieu de travail
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="location"
                                   name="location"
                                   maxlength="190"
                                   placeholder="Ex. Kinshasa, RDC">
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="startDate">
                                    Date de début *
                                </label>

                                <input type="date"
                                       class="form-control"
                                       id="startDate"
                                       name="start_date"
                                       required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="endDate">
                                    Date de fin
                                </label>

                                <input type="date"
                                       class="form-control"
                                       id="endDate"
                                       name="end_date">
                            </div>

                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input"
                                       type="checkbox"
                                       id="isCurrent"
                                       name="is_current"
                                       value="1">

                                <label class="form-check-label" for="isCurrent">
                                    Je travaille actuellement dans cette entreprise.
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="description">
                                Description
                            </label>

                            <textarea class="form-control"
                                      id="description"
                                      name="description"
                                      rows="4"
                                      placeholder="Décrivez vos responsabilités et réalisations..."></textarea>
                        </div>

                        <div class="d-flex gap-2">

                            <button type="submit"
                                    class="btn btn-primary flex-grow-1"
                                    id="saveExperienceButton">
                                Enregistrer
                            </button>

                            <button type="button"
                                    class="btn btn-outline-secondary d-none"
                                    id="cancelEditButton">
                                Annuler
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

</main>

<!-- Logout modal -->
<div class="modal fade" id="logoutModal" tabindex="-1"
     aria-labelledby="logoutModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">
                    Confirmation de déconnexion
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
                Voulez-vous vraiment vous déconnecter ?
            </div>

            <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Annuler
                </button>

                <button type="button"
                        class="btn btn-danger"
                        id="confirmLogout">
                    Se déconnecter
                </button>
            </div>

        </div>
    </div>
</div>

<script>
    window.JUKA_BASE_URL = <?= json_encode(rtrim(BASE_URL, '/')) ?>;
    window.JUKA_CSRF_TOKEN = <?= json_encode($csrfToken) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(appUrl('assets/js/logout.js')) ?>"></script>

<script>
const EXPERIENCE_API = <?= json_encode(appUrl('api/candidate/experience.php')) ?>;

const experienceForm = document.getElementById('experienceForm');
const experienceList = document.getElementById('experienceList');
const feedback = document.getElementById('feedback');

let experienceRecords = [];

function showFeedback(message, type = 'success') {
    feedback.textContent = message;
    feedback.className = `alert alert-${type}`;
}

function resetForm() {
    experienceForm.reset();

    document.getElementById('experienceId').value = '';
    document.getElementById('formTitle').textContent = 'Ajouter une expérience';
    document.getElementById('saveExperienceButton').textContent = 'Enregistrer';

    document.getElementById('cancelEditButton').classList.add('d-none');

    document.getElementById('endDate').disabled = false;
}

async function loadExperiences() {
    try {
        const response = await fetch(EXPERIENCE_API, {
            credentials: 'same-origin'
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Impossible de charger les expériences.');
        }

        experienceRecords = result.experiences;
        renderExperiences();

    } catch (error) {
        experienceList.innerHTML = '';
        showFeedback(error.message, 'danger');
    }
}

function renderExperiences() {
    if (experienceRecords.length === 0) {
        experienceList.innerHTML = `
            <div class="text-center py-4">
                <p class="text-muted mb-0">
                    Aucune expérience professionnelle enregistrée.
                </p>
                <small class="text-muted">
                    Cliquez sur « Ajouter » pour commencer.
                </small>
            </div>
        `;
        return;
    }

    experienceList.innerHTML = experienceRecords.map(item => `
        <div class="border rounded-3 p-3 mb-3">

            <div class="d-flex justify-content-between gap-3">

                <div>
                    <h3 class="h6 fw-bold mb-1">
                        ${escapeHTML(item.job_title)}
                    </h3>

                    <p class="mb-1">
                        ${escapeHTML(item.company_name)}
                    </p>

                    ${item.location ? `
                        <p class="text-muted small mb-1">
                            ${escapeHTML(item.location)}
                        </p>
                    ` : ''}

                    <p class="text-muted small mb-2">
                        ${formatDate(item.start_date)}
                        –
                        ${Number(item.is_current) === 1
                            ? 'En cours'
                            : (item.end_date ? formatDate(item.end_date) : 'Non précisée')}
                    </p>

                    ${Number(item.is_current) === 1 ? `
                        <span class="badge bg-success mb-2">
                            Poste actuel
                        </span>
                    ` : ''}

                    ${item.description ? `
                        <p class="small mb-0">
                            ${escapeHTML(item.description)}
                        </p>
                    ` : ''}
                </div>

                <div class="d-flex flex-column gap-2">

                    <button type="button"
                            class="btn btn-outline-primary btn-sm"
                            data-edit="${Number(item.id)}">
                        Modifier
                    </button>

                    <button type="button"
                            class="btn btn-outline-danger btn-sm"
                            data-delete="${Number(item.id)}">
                        Supprimer
                    </button>

                </div>

            </div>

        </div>
    `).join('');
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, character => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[character]);
}

function formatDate(value) {
    if (!value) return '';

    const date = new Date(value + 'T00:00:00');

    return new Intl.DateTimeFormat('fr-FR', {
        month: 'short',
        year: 'numeric'
    }).format(date);
}

function updateEndDateField() {
    const isCurrent = document.getElementById('isCurrent').checked;
    const endDate = document.getElementById('endDate');

    endDate.disabled = isCurrent;

    if (isCurrent) {
        endDate.value = '';
    }
}

function editExperience(id) {
    const item = experienceRecords.find(record => Number(record.id) === id);

    if (!item) return;

    document.getElementById('experienceId').value = item.id;
    document.getElementById('companyName').value = item.company_name;
    document.getElementById('jobTitle').value = item.job_title;
    document.getElementById('location').value = item.location || '';
    document.getElementById('startDate').value = item.start_date;
    document.getElementById('endDate').value = item.end_date || '';
    document.getElementById('isCurrent').checked = Number(item.is_current) === 1;
    document.getElementById('description').value = item.description || '';

    document.getElementById('formTitle').textContent = 'Modifier l’expérience';
    document.getElementById('saveExperienceButton').textContent = 'Enregistrer les modifications';

    document.getElementById('cancelEditButton').classList.remove('d-none');

    updateEndDateField();

    document.getElementById('experienceFormSection').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

async function deleteExperience(id) {
    if (!confirm('Voulez-vous vraiment supprimer cette expérience professionnelle ?')) {
        return;
    }

    const formData = new URLSearchParams({
        csrf_token: window.JUKA_CSRF_TOKEN,
        action: 'delete',
        experience_id: id
    });

    try {
        const response = await fetch(EXPERIENCE_API, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Suppression impossible.');
        }

        showFeedback(result.message);
        resetForm();
        await loadExperiences();

    } catch (error) {
        showFeedback(error.message, 'danger');
    }
}

experienceForm.addEventListener('submit', async event => {
    event.preventDefault();

    const formData = new URLSearchParams(new FormData(experienceForm));

    formData.set(
        'is_current',
        document.getElementById('isCurrent').checked ? '1' : '0'
    );

    try {
        const response = await fetch(EXPERIENCE_API, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: formData
        });

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(result.message || 'Enregistrement impossible.');
        }

        showFeedback(result.message);
        resetForm();
        await loadExperiences();

    } catch (error) {
        showFeedback(error.message, 'danger');
    }
});

document.getElementById('addExperienceButton').addEventListener('click', () => {
    resetForm();

    document.getElementById('experienceFormSection').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
});

document.getElementById('cancelEditButton').addEventListener('click', resetForm);

document.getElementById('isCurrent').addEventListener('change', updateEndDateField);

experienceList.addEventListener('click', event => {
    const editButton = event.target.closest('[data-edit]');
    const deleteButton = event.target.closest('[data-delete]');

    if (editButton) {
        editExperience(Number(editButton.dataset.edit));
    }

    if (deleteButton) {
        deleteExperience(Number(deleteButton.dataset.delete));
    }
});

loadExperiences();
</script>

</body>
</html>
