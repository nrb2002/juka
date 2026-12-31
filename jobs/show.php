<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Détail de l’offre';
$baseUrl = rtrim(BASE_URL, '/');

$jobId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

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
            <a href="<?= appUrl('jobs/index.php') ?>" class="btn btn-outline-primary btn-sm">
                Toutes les offres
            </a>
            <a href="<?= appUrl('login.php') ?>" class="btn btn-primary btn-sm">
                Connexion
            </a>
        </div>
    </div>
</nav>

<main class="container py-4">

    <a href="<?= appUrl('jobs/index.php') ?>" class="text-decoration-none">
        ← Retour aux offres
    </a>

    <div id="jobContainer" class="mt-4">
        <p class="text-muted">Chargement de l’offre...</p>
    </div>

</main>

<script>
window.JUKA_BASE_URL = <?= json_encode($baseUrl) ?>;
window.JUKA_JOB_ID = <?= json_encode($jobId ?: null) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const container = document.getElementById('jobContainer');

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function formatText(value) {
    return escapeHTML(value).replace(/\n/g, '<br>');
}

function renderJob(job) {

    const logo = job.company_logo
        ? `
            <img
                src="${window.JUKA_BASE_URL}/${job.company_logo}"
                alt="Logo de ${escapeHTML(job.company_name)}"
                class="img-thumbnail mb-3"
                style="max-width:130px;max-height:130px;object-fit:contain;"
            >
        `
        : '';

    const salary = job.salary_min !== null || job.salary_max !== null
        ? `${job.salary_min ?? '—'} - ${job.salary_max ?? '—'} ${escapeHTML(job.salary_currency)}`
        : 'Non précisé';

    container.innerHTML = `

        <div class="row g-4">

            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h2>${escapeHTML(job.job_title)}</h2>

                        <h5 class="text-muted mb-3">
                            ${escapeHTML(job.company_name)}
                        </h5>

                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="badge text-bg-light">
                                ${escapeHTML(job.city)}, ${escapeHTML(job.province)}
                            </span>
                            <span class="badge text-bg-light">
                                ${escapeHTML(job.employment_type)}
                            </span>
                            <span class="badge text-bg-light">
                                ${escapeHTML(job.work_mode)}
                            </span>
                        </div>

                        <hr>

                        <h5>Description du poste</h5>
                        <p>${formatText(job.job_description)}</p>

                        ${
                            job.responsibilities
                            ? `<h5 class="mt-4">Responsabilités</h5>
                               <p>${formatText(job.responsibilities)}</p>`
                            : ''
                        }

                        ${
                            job.qualifications
                            ? `<h5 class="mt-4">Qualifications requises</h5>
                               <p>${formatText(job.qualifications)}</p>`
                            : ''
                        }

                        ${
                            job.education_level
                            ? `<h5 class="mt-4">Niveau d'études</h5>
                               <p>${escapeHTML(job.education_level)}</p>`
                            : ''
                        }

                        <h5 class="mt-4">Expérience minimale</h5>
                        <p>${Number(job.minimum_experience)} an(s)</p>

                        <h5 class="mt-4">Compétences requises</h5>

                        ${
                            job.skills.length
                            ? `<ul>${job.skills.map(skill => `<li>${escapeHTML(skill)}</li>`).join('')}</ul>`
                            : '<p class="text-muted">Non précisées.</p>'
                        }

                        <h5 class="mt-4">Langues requises</h5>

                        ${
                            job.languages.length
                            ? `<ul>${job.languages.map(language => `
                                <li>
                                    ${escapeHTML(language.language_name)}
                                    ${language.proficiency
                                        ? ` — ${escapeHTML(language.proficiency)}`
                                        : ''}
                                </li>
                            `).join('')}</ul>`
                            : '<p class="text-muted">Non précisées.</p>'
                        }

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body p-4">

                        ${logo}

                        <h5>${escapeHTML(job.company_name)}</h5>

                        <p class="text-muted">${escapeHTML(job.industry)}</p>

                        ${
                            job.company_description
                            ? `<p>${formatText(job.company_description)}</p>`
                            : ''
                        }

                        ${
                            job.website
                            ? `<a href="${escapeHTML(job.website)}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-outline-primary btn-sm">
                                Site web de l'organisation
                               </a>`
                            : ''
                        }

                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h5>Informations sur l'offre</h5>

                        <p class="mb-2">
                            <strong>Salaire :</strong><br>
                            ${salary}
                        </p>

                        <p class="mb-2">
                            <strong>Lieu :</strong><br>
                            ${escapeHTML(job.city)}, ${escapeHTML(job.province)}
                        </p>

                        <p class="mb-2">
                            <strong>Type de contrat :</strong><br>
                            ${escapeHTML(job.employment_type)}
                        </p>

                        <p class="mb-2">
                            <strong>Mode de travail :</strong><br>
                            ${escapeHTML(job.work_mode)}
                        </p>

                        <p class="mb-0">
                            <strong>Date limite :</strong><br>
                            ${job.application_deadline
                                ? escapeHTML(job.application_deadline)
                                : 'Non précisée'}
                        </p>

                    </div>
                </div>

            </div>

        </div>
    `;
}

async function loadJob() {

    if (!window.JUKA_JOB_ID) {
        container.innerHTML = `
            <div class="alert alert-danger">Identifiant de l’offre invalide.</div>
        `;
        return;
    }

    try {

        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/public/job.php?job_id=${window.JUKA_JOB_ID}`,
            { credentials: 'same-origin' }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Offre introuvable.');
        }

        renderJob(data.job);

    } catch (error) {
        container.innerHTML = `
            <div class="alert alert-danger">${escapeHTML(error.message)}</div>
        `;
    }
}

loadJob();
</script>

</body>
</html>
