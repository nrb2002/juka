<?php

require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Offres d’emploi';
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
            <a href="<?= appUrl('login.php') ?>" class="btn btn-outline-primary btn-sm">
                Connexion
            </a>
            <a href="<?= appUrl('register.php') ?>" class="btn btn-primary btn-sm">
                Inscription
            </a>
        </div>
    </div>
</nav>

<main class="container py-4">

    <h2 class="mb-2">Offres d’emploi</h2>
    <p class="text-muted mb-4">
        Découvrez les opportunités professionnelles disponibles en RDC.
    </p>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form id="searchForm">

                <div class="row g-3">

                    <div class="col-lg-4">
                        <label class="form-label">Mots-clés</label>
                        <input
                            type="search"
                            name="keyword"
                            class="form-control"
                            placeholder="Poste, entreprise, compétence..."
                        >
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Province</label>
                        <input type="text" name="province" class="form-control" placeholder="Province">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Ville</label>
                        <input type="text" name="city" class="form-control" placeholder="Ville">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Secteur</label>
                        <input type="text" name="industry" class="form-control" placeholder="Secteur">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Contrat</label>
                        <select name="employment_type" class="form-select">
                            <option value="">Tous</option>
                            <option value="Full-time">Temps plein</option>
                            <option value="Part-time">Temps partiel</option>
                            <option value="Contract">Contrat</option>
                            <option value="Internship">Stage</option>
                            <option value="Temporary">Temporaire</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Rechercher
                        </button>
                        <button type="reset" class="btn btn-outline-secondary" id="resetSearch">
                            Réinitialiser
                        </button>
                    </div>

                </div>

            </form>

        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Résultats</h5>
        <span class="text-muted small" id="resultCount"></span>
    </div>

    <div id="jobsContainer">
        <p class="text-muted">Chargement des offres...</p>
    </div>

    <nav class="mt-4">
        <ul class="pagination justify-content-center" id="pagination"></ul>
    </nav>

</main>

<script>
window.JUKA_BASE_URL = <?= json_encode($baseUrl) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
const searchForm = document.getElementById('searchForm');
const jobsContainer = document.getElementById('jobsContainer');
const resultCount = document.getElementById('resultCount');
const pagination = document.getElementById('pagination');

let currentPage = 1;

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function renderJobs(jobs) {

    if (!jobs.length) {
        jobsContainer.innerHTML = `
            <div class="alert alert-info">
                Aucune offre ne correspond à votre recherche.
            </div>
        `;
        return;
    }

    jobsContainer.innerHTML = jobs.map(job => {

        const logo = job.company_logo
            ? `${window.JUKA_BASE_URL}/${job.company_logo}`
            : null;

        const salary = job.salary_min !== null || job.salary_max !== null
            ? `${job.salary_min ?? '—'} - ${job.salary_max ?? '—'} ${escapeHTML(job.salary_currency)}`
            : 'Salaire non précisé';

        return `
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3 p-md-4">

                    <div class="d-flex gap-3">

                        ${
                            logo
                            ? `<img src="${logo}" alt="" style="width:60px;height:60px;object-fit:contain;" class="border rounded p-1">`
                            : ''
                        }

                        <div class="flex-grow-1">

                            <h5 class="mb-1">${escapeHTML(job.job_title)}</h5>

                            <div class="text-muted mb-2">
                                ${escapeHTML(job.company_name)}
                            </div>

                            <p class="small text-muted mb-2">
                                ${escapeHTML(job.city)}, ${escapeHTML(job.province)}
                                · ${escapeHTML(job.industry)}
                            </p>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <span class="badge text-bg-light">
                                    ${escapeHTML(job.employment_type)}
                                </span>
                                <span class="badge text-bg-light">
                                    ${escapeHTML(job.work_mode)}
                                </span>
                                <span class="badge text-bg-light">
                                    ${salary}
                                </span>
                            </div>

                            <a href="${window.JUKA_BASE_URL}/jobs/show.php?id=${job.id}"
                                class="btn btn-primary btn-sm">
                                Voir l’offre
                            </a>

                        </div>
                    </div>

                </div>
            </div>
        `;
    }).join('');
}

function renderPagination(data) {

    pagination.innerHTML = '';

    if (data.total_pages <= 1) return;

    for (let page = 1; page <= data.total_pages; page++) {

        const li = document.createElement('li');

        li.className = `page-item ${page === data.page ? 'active' : ''}`;

        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'page-link';
        button.textContent = page;

        button.addEventListener('click', () => {
            currentPage = page;
            loadJobs();
        });

        li.appendChild(button);
        pagination.appendChild(li);
    }
}

async function loadJobs() {

    jobsContainer.innerHTML = '<p class="text-muted">Chargement des offres...</p>';

    try {

        const params = new URLSearchParams(
            new FormData(searchForm)
        );

        params.set('page', currentPage);
        params.set('limit', 20);

        const response = await fetch(
            `${window.JUKA_BASE_URL}/api/public/jobs.php?${params}`,
            { credentials: 'same-origin' }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Impossible de charger les offres.');
        }

        resultCount.textContent = `${data.pagination.total} offre(s) trouvée(s)`;

        renderJobs(data.jobs);
        renderPagination(data.pagination);

    } catch (error) {
        jobsContainer.innerHTML = `
            <div class="alert alert-danger">${escapeHTML(error.message)}</div>
        `;
    }
}

searchForm.addEventListener('submit', event => {
    event.preventDefault();
    currentPage = 1;
    loadJobs();
});

document.getElementById('resetSearch').addEventListener('click', () => {
    setTimeout(() => {
        currentPage = 1;
        loadJobs();
    }, 0);
});

loadJobs();
</script>

</body>
</html>
