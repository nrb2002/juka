<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('employer');

$pageTitle = 'Créer une offre d’emploi';
$csrfToken = csrfToken();
$baseUrl = rtrim(BASE_URL, '/');

$jobId = filter_input(INPUT_GET, 'job_id', FILTER_VALIDATE_INT);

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

    <a href="<?= appUrl('employer/jobs.php') ?>" class="text-decoration-none">
        ← Retour aux offres
    </a>

    <h2 class="mt-3 mb-4" id="pageHeading">Créer une offre d’emploi</h2>

    <div id="feedback" class="alert d-none"></div>

    <form id="jobForm">

        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
        <input type="hidden" name="job_id" id="jobId" value="<?= $jobId ? (int) $jobId : '' ?>">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="mb-3">Informations générales</h5>

                <div class="mb-3">
                    <label class="form-label">Intitulé du poste *</label>
                    <input type="text" name="job_title" class="form-control" required maxlength="190">
                </div>

                <div class="mb-3">
                    <label class="form-label">Description du poste *</label>
                    <textarea name="job_description" class="form-control" rows="6" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Responsabilités</label>
                    <textarea name="responsibilities" class="form-control" rows="5"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Qualifications requises</label>
                    <textarea name="qualifications" class="form-control" rows="5"></textarea>
                </div>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Niveau d'études</label>
                        <select name="education_level" class="form-select">
                            <option value="">Non précisé</option>
                            <option value="Secondary">Études secondaires</option>
                            <option value="Diploma">Diplôme</option>
                            <option value="Bachelor">Licence</option>
                            <option value="Master">Master</option>
                            <option value="Doctorate">Doctorat</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Expérience minimale (années)</label>
                        <input type="number" name="minimum_experience" class="form-control" min="0" max="99" value="0">
                    </div>

                </div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="mb-3">Localisation et contrat</h5>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Province *</label>
                        <input type="text" name="province" class="form-control" required maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ville *</label>
                        <input type="text" name="city" class="form-control" required maxlength="100">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Type de contrat *</label>
                        <select name="employment_type" class="form-select" required>
                            <option value="">Sélectionner</option>
                            <option value="Full-time">Temps plein</option>
                            <option value="Part-time">Temps partiel</option>
                            <option value="Temporary">CDD</option>
                            <option value="Permanent">CDI</option>
                            <option value="Internship">Stage</option>
                            
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Mode de travail *</label>
                        <select name="work_mode" class="form-select" required>
                            <option value="On-site">Sur site</option>
                            <option value="Hybrid">Hybride</option>
                            <option value="Remote">À distance</option>
                        </select>
                    </div>

                </div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="mb-3">Compétences requises</h5>

                <div class="input-group mb-3">
                    <input type="text" id="skillInput" class="form-control" placeholder="Ex. JavaScript">
                    <button type="button" class="btn btn-outline-primary" id="addSkill">
                        Ajouter
                    </button>
                </div>

                <div id="skillsList" class="d-flex flex-wrap gap-2"></div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="mb-3">Langues requises</h5>

                <div class="row g-2 mb-3">

                    <div class="col-md-5">
                        <input type="text" id="languageInput" class="form-control" placeholder="Ex. Français">
                    </div>

                    <div class="col-md-4">
                        <select id="languageLevel" class="form-select">
                            <option value="">Niveau non précisé</option>
                            <option value="Basic">Débutant</option>
                            <option value="Intermediate">Intermédiaire</option>
                            <option value="Advanced">Avancé</option>
                            <option value="Fluent">Courant</option>
                            <option value="Native">Langue maternelle</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-primary w-100" id="addLanguage">
                            Ajouter
                        </button>
                    </div>

                </div>

                <div id="languagesList"></div>

            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="mb-3">Rémunération et date limite</h5>

                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">Salaire minimum</label>
                        <input type="number" name="salary_min" class="form-control" min="0" step="0.01">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Salaire maximum</label>
                        <input type="number" name="salary_max" class="form-control" min="0" step="0.01">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Devise</label>
                        <select name="salary_currency" class="form-select">
                            <option value="USD">USD</option>
                            <option value="CDF">CDF</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Date limite de candidature</label>
                        <input type="date" name="application_deadline" class="form-control">
                    </div>

                </div>

            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-5">
            <button type="button" class="btn btn-outline-secondary" id="saveDraft">
                Enregistrer comme brouillon
            </button>

            <button type="button" class="btn btn-primary" id="publishJob">
                Publier l’offre
            </button>

            <a href="<?= appUrl('employer/jobs.php') ?>" class="btn btn-light">
                Annuler
            </a>
        </div>

    </form>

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
window.JUKA_CSRF_TOKEN = <?= json_encode($csrfToken) ?>;
window.JUKA_JOB_ID = <?= json_encode($jobId ? (int) $jobId : null) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= appUrl('assets/js/logout.js') ?>"></script>

<script>
const form = document.getElementById('jobForm');
const feedback = document.getElementById('feedback');

let skills = [];
let languages = [];

function showFeedback(message, type = 'success') {
    feedback.className = `alert alert-${type}`;
    feedback.textContent = message;
}

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function renderSkills() {
    document.getElementById('skillsList').innerHTML = skills.map((skill, index) => `
        <span class="badge text-bg-primary p-2">
            ${escapeHTML(skill)}
            <button type="button" class="btn-close btn-close-white ms-2"
                aria-label="Supprimer" data-remove-skill="${index}"></button>
        </span>
    `).join('');
}

function renderLanguages() {
    document.getElementById('languagesList').innerHTML = languages.map((language, index) => `
        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
            <span>
                ${escapeHTML(language.language_name)}
                <small class="text-muted">
                    ${escapeHTML(language.proficiency || 'Niveau non précisé')}
                </small>
            </span>
            <button type="button" class="btn btn-sm btn-outline-danger"
                data-remove-language="${index}">Supprimer</button>
        </div>
    `).join('');
}

document.getElementById('addSkill').addEventListener('click', () => {
    const input = document.getElementById('skillInput');
    const value = input.value.trim();

    if (!value) return;

    if (skills.some(skill => skill.toLowerCase() === value.toLowerCase())) {
        showFeedback('Cette compétence existe déjà.', 'warning');
        return;
    }

    if (value.length > 150) {
        showFeedback('La compétence ne peut pas dépasser 150 caractères.', 'danger');
        return;
    }

    skills.push(value);
    input.value = '';
    renderSkills();
});

document.getElementById('addLanguage').addEventListener('click', () => {
    const input = document.getElementById('languageInput');
    const value = input.value.trim();
    const level = document.getElementById('languageLevel').value;

    if (!value) return;

    if (languages.some(language => language.language_name.toLowerCase() === value.toLowerCase())) {
        showFeedback('Cette langue existe déjà.', 'warning');
        return;
    }

    languages.push({
        language_name: value,
        proficiency: level
    });

    input.value = '';
    document.getElementById('languageLevel').value = '';

    renderLanguages();
});

document.getElementById('skillsList').addEventListener('click', event => {
    const button = event.target.closest('[data-remove-skill]');

    if (!button) return;

    skills.splice(Number(button.dataset.removeSkill), 1);
    renderSkills();
});

document.getElementById('languagesList').addEventListener('click', event => {
    const button = event.target.closest('[data-remove-language]');

    if (!button) return;

    languages.splice(Number(button.dataset.removeLanguage), 1);
    renderLanguages();
});

async function loadJob() {
    if (!window.JUKA_JOB_ID) return;

    document.getElementById('pageHeading').textContent = 'Modifier une offre';

    try {
        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/jobs.php?job_id=${window.JUKA_JOB_ID}`,
            { credentials: 'same-origin' }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Offre introuvable.');
        }

        const job = data.job;

        Object.keys(job).forEach(key => {
            const field = form.elements.namedItem(key);

            if (field && field.type !== 'hidden') {
                field.value = job[key] ?? '';
            }
        });

        skills = job.skills || [];
        languages = job.languages || [];

        renderSkills();
        renderLanguages();

    } catch (error) {
        showFeedback(error.message, 'danger');
    }
}

async function saveJob(status) {
    if (!form.reportValidity()) return;

    const formData = new FormData(form);

    formData.set('csrf_token', window.JUKA_CSRF_TOKEN);
    formData.set('action', 'save');
    formData.set('status', status);
    formData.set('skills', JSON.stringify(skills));
    formData.set('languages', JSON.stringify(languages));

    const buttons = [
        document.getElementById('saveDraft'),
        document.getElementById('publishJob')
    ];

    buttons.forEach(button => button.disabled = true);

    try {
        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/employer/jobs.php`,
            {
                method: 'POST',
                credentials: 'same-origin',
                body: formData
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Impossible d’enregistrer l’offre.');
        }

        showFeedback(data.message);

        if (!window.JUKA_JOB_ID && data.job_id) {
            window.location.href =
                `${window.JUKA_BASE_URL}/employer/job-form.php?job_id=${data.job_id}`;
        }

    } catch (error) {
        showFeedback(error.message, 'danger');
    } finally {
        buttons.forEach(button => button.disabled = false);
    }
}

document.getElementById('saveDraft').addEventListener('click', () => {
    saveJob('draft');
});

document.getElementById('publishJob').addEventListener('click', () => {
    saveJob('published');
});

loadJob();
</script>

</body>
</html>
