<?php

require_once __DIR__ . '/../includes/bootstrap.php';

// Only authenticated candidates can access this page.
requireRole('candidate');

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mes offres correspondantes | Juka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= e(appUrl('assets/css/style.css')) ?>">
</head>

<body class="bg-light">

<!-- Navigation -->
<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3"
           href="<?= e(appUrl()) ?>">

            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="juka-logo"
                width="96"
            >

        </a>

        <div class="d-flex align-items-center gap-3">

            <a href="<?= e(appUrl('dashboard.php')) ?>"
               class="btn btn-outline-primary btn-sm">
                Mon espace
            </a>

            <button
                class="btn btn-outline-danger btn-sm"
                id="logoutButton"
                data-juka-logout>
                Déconnexion
            </button>

        </div>

    </div>
</nav>


<!-- Main Content -->
<main class="container py-5">

    <!-- Page Heading -->
    <div class="mb-4">

        <a href="<?= e(appUrl('dashboard.php')) ?>"
           class="text-decoration-none small">
            ← Retour au tableau de bord
        </a>

        <h1 class="fw-bold mt-3">
            Mes offres correspondantes
        </h1>

        <p class="text-muted">
            Découvrez les opportunités professionnelles qui correspondent
            à votre profil et à vos compétences.
        </p>

    </div>


    <!-- Feedback Message -->
    <div id="matchesMessage"
         class="alert d-none"
         role="alert">
    </div>


    <!-- Matching Information -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-start gap-3">

                <div class="rounded-circle bg-primary bg-opacity-10
                            d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 50px; height: 50px;">

                    <span class="fs-4 text-primary">🎯</span>

                </div>

                <div>

                    <h5 class="fw-bold mb-1">
                        Comment fonctionne la correspondance ?
                    </h5>

                    <p class="text-muted mb-0">
                        Juka compare votre profil aux exigences des offres
                        d'emploi selon vos compétences, votre expérience,
                        votre formation, votre domaine professionnel,
                        vos langues et votre localisation.
                        Seules les offres ayant un score d'au moins
                        <strong>60 %</strong> sont affichées ici.
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- Results Heading -->
    <div class="d-flex flex-column flex-sm-row
                justify-content-between align-items-sm-center mb-3">

        <h4 class="fw-bold mb-2 mb-sm-0">
            Opportunités pour votre profil
        </h4>

        <span class="badge text-bg-primary rounded-pill px-3 py-2"
              id="matchesCount">
            Chargement...
        </span>

    </div>


    <!-- Loading -->
    <div id="matchesLoading"
         class="text-center py-5">

        <div class="spinner-border text-primary"
             role="status">

            <span class="visually-hidden">
                Chargement...
            </span>

        </div>

        <p class="text-muted mt-3 mb-0">
            Recherche de vos offres correspondantes...
        </p>

    </div>


    <!-- Matches Container -->
    <div id="matchesContainer"
         class="row g-4">
    </div>


    <!-- Empty State -->
    <div id="matchesEmpty"
         class="card border-0 shadow-sm rounded-4 d-none">

        <div class="card-body text-center py-5">

            <div class="fs-1 mb-3">🔎</div>

            <h5 class="fw-bold">
                Aucune offre correspondante pour le moment
            </h5>

            <p class="text-muted mx-auto"
               style="max-width: 550px;">

                Nous n'avons pas encore trouvé d'offre correspondant
                suffisamment à votre profil.

                Complétez vos compétences, votre expérience et vos
                informations professionnelles pour améliorer vos
                possibilités de correspondance.

            </p>

            <a href="<?= e(appUrl('candidate/profile.php')) ?>"
               class="btn btn-primary mt-2">

                Compléter mon profil

            </a>

        </div>

    </div>

</main>


<!-- Logout Confirmation Modal -->
<div class="modal fade"
     id="logoutModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-body text-center p-4">

                <div class="mb-3">
                    <span class="fs-1 text-warning">↗</span>
                </div>

                <h5 class="fw-bold">
                    Voulez-vous vous déconnecter ?
                </h5>

                <p class="text-muted mb-4">
                    Vous devrez vous reconnecter pour accéder à votre
                    espace Juka.
                </p>

                <div class="d-flex justify-content-center gap-2">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">

                        Annuler

                    </button>

                    <button
                        type="button"
                        class="btn btn-danger"
                        id="confirmLogout">

                        Oui, me déconnecter

                    </button>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

    window.JUKA_BASE_URL = <?= json_encode(BASE_URL) ?>;

    const MATCHES_API = <?= json_encode(appUrl('api/candidate/matches.php')) ?>;

    const matchesContainer = document.getElementById('matchesContainer');
    const matchesLoading = document.getElementById('matchesLoading');
    const matchesEmpty = document.getElementById('matchesEmpty');
    const matchesMessage = document.getElementById('matchesMessage');
    const matchesCount = document.getElementById('matchesCount');


    // Display feedback messages.
    function showMessage(message, type) {

        matchesMessage.className = `alert alert-${type}`;
        matchesMessage.textContent = message;

    }


    // Format a date.
    function formatDate(dateValue) {

        if (!dateValue) {
            return 'Date non disponible';
        }

        const date = new Date(dateValue.replace(' ', 'T'));

        if (Number.isNaN(date.getTime())) {
            return 'Date non disponible';
        }

        return new Intl.DateTimeFormat('fr-FR', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);

    }


    // Create an HTML element safely.
    function createElement(tag, className, text) {

        const element = document.createElement(tag);

        if (className) {
            element.className = className;
        }

        if (text !== undefined && text !== null) {
            element.textContent = text;
        }

        return element;

    }


    // Display one matching job.
    function createMatchCard(match) {

        const column = createElement('div', 'col-12 col-lg-6');

        const card = createElement(
            'div',
            'card border-0 shadow-sm rounded-4 h-100'
        );

        const body = createElement('div', 'card-body p-4');

        const header = createElement(
            'div',
            'd-flex justify-content-between align-items-start gap-3 mb-3'
        );

        const titleArea = createElement('div', 'flex-grow-1');

        const title = createElement(
            'h5',
            'fw-bold mb-2',
            match.job_title || 'Offre sans titre'
        );

        const company = createElement(
            'p',
            'text-muted mb-0',
            match.company_name || 'Employeur non renseigné'
        );

        titleArea.append(title, company);

        const score = Number(match.match_score) || 0;

        const scoreBadge = createElement(
            'span',
            'badge rounded-pill text-bg-success fs-6',
            `${score.toFixed(0)} %`
        );

        header.append(titleArea, scoreBadge);


        // Location.
        const locationParts = [
            match.city,
            match.province
        ].filter(Boolean);

        const location = locationParts.length
            ? locationParts.join(', ')
            : 'Localisation non précisée';

        const locationElement = createElement(
            'p',
            'small text-muted mb-2',
            `📍 ${location}`
        );


        // Publication date.
        const dateElement = createElement(
            'p',
            'small text-muted mb-3',
            `📅 Correspondance calculée le ${formatDate(match.calculated_at)}`
        );


        // Score progress bar.
        const scoreLabel = createElement(
            'div',
            'd-flex justify-content-between small mb-2'
        );

        scoreLabel.append(
            createElement('span', 'fw-semibold', 'Score de correspondance'),
            createElement('span', 'fw-bold text-success', `${score.toFixed(1)} %`)
        );

        const progress = createElement('div', 'progress mb-4');

        progress.style.height = '8px';

        const progressBar = createElement('div', 'progress-bar bg-success');

        progressBar.style.width = `${Math.max(0, Math.min(score, 100))}%`;
        progressBar.setAttribute('role', 'progressbar');
        progressBar.setAttribute('aria-valuenow', score);
        progressBar.setAttribute('aria-valuemin', '0');
        progressBar.setAttribute('aria-valuemax', '100');

        progress.appendChild(progressBar);


        // Criteria scores.
        const criteria = [
            ['Compétences', match.skills_score],
            ['Expérience', match.experience_score],
            ['Formation', match.education_score],
            ['Domaine professionnel', match.field_score],
            ['Langues', match.languages_score],
            ['Localisation', match.location_score]
        ];

        const criteriaContainer = createElement(
            'div',
            'row g-2 mb-4'
        );

        criteria.forEach(([label, value]) => {

            if (value === null || value === undefined) {
                return;
            }

            const criterion = createElement(
                'div',
                'col-6'
            );

            const criterionContent = createElement(
                'div',
                'bg-light rounded-3 p-2 h-100'
            );

            criterionContent.append(
                createElement('div', 'small text-muted', label),
                createElement(
                    'div',
                    'fw-semibold',
                    `${Number(value).toFixed(0)} %`
                )
            );

            criterion.appendChild(criterionContent);
            criteriaContainer.appendChild(criterion);

        });


        // Job details link.
        const actions = createElement(
            'div',
            'd-flex justify-content-end'
        );

        const link = createElement(
            'a',
            'btn btn-primary px-4',
            'Voir cette offre'
        );

        link.href = `${window.JUKA_BASE_URL}/candidate/job.php?job_id=${encodeURIComponent(match.job_id)}`;

        actions.appendChild(link);


        body.append(
            header,
            locationElement,
            dateElement,
            scoreLabel,
            progress,
            criteriaContainer,
            actions
        );

        card.appendChild(body);
        column.appendChild(card);

        return column;

    }


    // Load matching jobs.
    async function loadMatches() {

        matchesLoading.classList.remove('d-none');
        matchesEmpty.classList.add('d-none');
        matchesContainer.innerHTML = '';
        matchesMessage.classList.add('d-none');

        try {

            const response = await fetch(MATCHES_API, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(
                    data.message || 'Impossible de charger les offres correspondantes.'
                );
            }

            const matches = Array.isArray(data.matches)
                ? data.matches
                : [];

            matchesCount.textContent =
                `${matches.length} offre${matches.length > 1 ? 's' : ''}`;


            if (matches.length === 0) {

                matchesEmpty.classList.remove('d-none');
                return;

            }

            matches.forEach(match => {

                matchesContainer.appendChild(
                    createMatchCard(match)
                );

            });

        } catch (error) {

            showMessage(error.message, 'danger');

            matchesCount.textContent = 'Indisponible';

        } finally {

            matchesLoading.classList.add('d-none');

        }

    }


    // Initialize page.
    loadMatches();

</script>

<script src="<?= e(appUrl('assets/js/logout.js')) ?>"></script>

</body>
</html>
