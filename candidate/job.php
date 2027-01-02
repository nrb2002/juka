
<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

$jobId = filter_input(
    INPUT_GET,
    'job_id',
    FILTER_VALIDATE_INT
);

if (!$jobId || $jobId < 1) {
    redirect('candidate/matches.php');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Détails de l'offre | Juka</title>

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

        <a href="<?= e(appUrl('candidate/matches.php')) ?>"
           class="text-decoration-none small">
            ← Retour à mes offres correspondantes
        </a>

        <h1 class="fw-bold mt-3">
            Détails de l'offre
        </h1>

        <p class="text-muted">
            Découvrez les informations et les exigences de cette opportunité professionnelle.
        </p>

    </div>


    <!-- Feedback Message -->
    <div id="jobMessage"
         class="alert d-none"
         role="alert">
    </div>


    <!-- Loading -->
    <div id="jobLoading"
         class="text-center py-5">

        <div class="spinner-border text-primary"
             role="status">

            <span class="visually-hidden">
                Chargement...
            </span>

        </div>

        <p class="text-muted mt-3">
            Chargement des détails de l'offre...
        </p>

    </div>


    <!-- Job Content -->
    <div id="jobContent" class="d-none">

        <div class="row g-4">

            <!-- Main Job Information -->
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-body p-4 p-md-5">

                        <div class="d-flex flex-column flex-sm-row
                                    justify-content-between gap-3 mb-4">

                            <div>

                                <span class="badge text-bg-success mb-3">
                                    Offre correspondante
                                </span>

                                <h2 class="fw-bold mb-2"
                                    id="jobTitle">
                                </h2>

                                <h5 class="text-primary mb-2"
                                    id="companyName">
                                </h5>

                                <p class="text-muted mb-0"
                                   id="jobLocation">
                                </p>

                            </div>

                            <div class="text-sm-end">

                                <div class="small text-muted mb-1">
                                    Votre correspondance
                                </div>

                                <div class="display-6 fw-bold text-success"
                                     id="matchScore">
                                </div>

                            </div>

                        </div>


                        <hr class="my-4">


                        <!-- Description -->
                        <section class="mb-4">

                            <h5 class="fw-bold mb-3">
                                Description du poste
                            </h5>

                            <div id="jobDescription"
                                 class="text-muted"
                                 style="white-space: pre-line;">
                            </div>

                        </section>


                        <!-- Responsibilities -->
                        <section class="mb-4"
                                 id="responsibilitiesSection">

                            <h5 class="fw-bold mb-3">
                                Responsabilités
                            </h5>

                            <div id="jobResponsibilities"
                                 class="text-muted"
                                 style="white-space: pre-line;">
                            </div>

                        </section>


                        <!-- Qualifications -->
                        <section class="mb-4"
                                 id="qualificationsSection">

                            <h5 class="fw-bold mb-3">
                                Qualifications requises
                            </h5>

                            <div id="jobQualifications"
                                 class="text-muted"
                                 style="white-space: pre-line;">
                            </div>

                        </section>


                        <!-- Skills -->
                        <section class="mb-4"
                                 id="skillsSection">

                            <h5 class="fw-bold mb-3">
                                Compétences recherchées
                            </h5>

                            <div id="jobSkills"
                                 class="d-flex flex-wrap gap-2">
                            </div>

                        </section>


                        <!-- Languages -->
                        <section class="mb-4"
                                 id="languagesSection">

                            <h5 class="fw-bold mb-3">
                                Langues demandées
                            </h5>

                            <div id="jobLanguages"
                                 class="d-flex flex-wrap gap-2">
                            </div>

                        </section>

                    </div>

                </div>


                <!-- Matching Criteria -->
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            Votre score de correspondance
                        </h5>

                        <p class="text-muted small">
                            Voici comment votre profil correspond aux exigences de cette offre.
                        </p>

                        <div id="matchingCriteria"
                             class="row g-3">
                        </div>

                    </div>

                </div>

            </div>


            <!-- Sidebar -->
            <div class="col-lg-4">

                <!-- Job Summary -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4">
                            Informations sur le poste
                        </h5>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Type de contrat
                            </div>

                            <div class="fw-semibold"
                                 id="employmentType">
                            </div>

                        </div>


                        <hr>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Mode de travail
                            </div>

                            <div class="fw-semibold"
                                 id="workMode">
                            </div>

                        </div>


                        <hr>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Expérience minimale
                            </div>

                            <div class="fw-semibold"
                                 id="minimumExperience">
                            </div>

                        </div>


                        <hr>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Niveau d'études
                            </div>

                            <div class="fw-semibold"
                                 id="educationLevel">
                            </div>

                        </div>


                        <hr>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Rémunération
                            </div>

                            <div class="fw-semibold"
                                 id="salary">
                            </div>

                        </div>


                        <hr>


                        <div class="mb-3">

                            <div class="small text-muted mb-1">
                                Date de publication
                            </div>

                            <div class="fw-semibold"
                                 id="publishedAt">
                            </div>

                        </div>


                        <hr>


                        <div>

                            <div class="small text-muted mb-1">
                                Date limite de candidature
                            </div>

                            <div class="fw-semibold"
                                 id="applicationDeadline">
                            </div>

                        </div>

                    </div>

                </div>


                <!-- Application Notice -->
                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4">

                        <div class="fs-2 mb-2">
                            💼
                        </div>

                        <h5 class="fw-bold">
                            Intéressé par cette offre ?
                        </h5>

                        <p class="text-muted small mb-0">

                            Contactez directement l'employeur en utilisant
                            les informations de candidature indiquées dans
                            son annonce, si elles sont disponibles.

                        </p>

                        <div class="alert alert-info small mt-3 mb-0">

                            Cette page présente les détails de l'offre.
                            La fonctionnalité de candidature en ligne
                            sera ajoutée ultérieurement.

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- Error State -->
    <div id="jobError"
         class="card border-0 shadow-sm rounded-4 d-none">

        <div class="card-body text-center py-5">

            <div class="fs-1 mb-3">
                🔎
            </div>

            <h5 class="fw-bold">
                Offre introuvable
            </h5>

            <p class="text-muted">
                Cette offre n'est plus disponible ou ne correspond plus à votre profil.
            </p>

            <a href="<?= e(appUrl('candidate/matches.php')) ?>"
               class="btn btn-primary mt-2">

                Retour à mes offres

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

    const JOB_API = <?= json_encode(appUrl('api/candidate/job.php')) ?>;

    const JOB_ID = <?= json_encode((int) $jobId) ?>;


    const jobLoading = document.getElementById('jobLoading');
    const jobContent = document.getElementById('jobContent');
    const jobError = document.getElementById('jobError');
    const jobMessage = document.getElementById('jobMessage');


    // Safely display text.
    function setText(id, value, fallback = 'Non renseigné') {

        const element = document.getElementById(id);

        element.textContent =
            value !== null && value !== undefined && value !== ''
                ? value
                : fallback;

    }


    // Format dates.
    function formatDate(value) {

        if (!value) {
            return 'Non renseignée';
        }

        const date = new Date(value.replace(' ', 'T'));

        if (Number.isNaN(date.getTime())) {
            return 'Non renseignée';
        }

        return new Intl.DateTimeFormat('fr-FR', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(date);

    }


    // Format salary.
    function formatSalary(job) {

        const minimum = job.salary_min;
        const maximum = job.salary_max;
        const currency = job.salary_currency || 'USD';

        if (minimum === null && maximum === null) {
            return 'Non précisée';
        }

        const formatter = new Intl.NumberFormat('fr-FR', {
            maximumFractionDigits: 2
        });

        if (minimum !== null && maximum !== null) {

            return `${formatter.format(Number(minimum))} - ${formatter.format(Number(maximum))} ${currency}`;

        }

        if (minimum !== null) {

            return `À partir de ${formatter.format(Number(minimum))} ${currency}`;

        }

        return `Jusqu'à ${formatter.format(Number(maximum))} ${currency}`;

    }


    // Add skills.
    function displaySkills(skills) {

        const container = document.getElementById('jobSkills');

        container.innerHTML = '';

        if (!Array.isArray(skills) || skills.length === 0) {

            document.getElementById('skillsSection').classList.add('d-none');
            return;

        }

        skills.forEach(skill => {

            const badge = document.createElement('span');

            badge.className = 'badge rounded-pill text-bg-primary px-3 py-2';

            badge.textContent = skill;

            container.appendChild(badge);

        });

    }


    // Add languages.
    function displayLanguages(languages) {

        const container = document.getElementById('jobLanguages');

        container.innerHTML = '';

        if (!Array.isArray(languages) || languages.length === 0) {

            document.getElementById('languagesSection').classList.add('d-none');
            return;

        }

        languages.forEach(language => {

            const badge = document.createElement('span');

            badge.className = 'badge rounded-pill text-bg-light border px-3 py-2';

            const level = language.proficiency
                ? ` — ${language.proficiency}`
                : '';

            badge.textContent =
                `${language.language_name}${level}`;

            container.appendChild(badge);

        });

    }


    // Display matching criteria.
    function displayMatchingCriteria(job) {

        const container = document.getElementById('matchingCriteria');

        container.innerHTML = '';

        const criteria = [
            ['Compétences', job.skills_score],
            ['Expérience', job.experience_score],
            ['Formation', job.education_score],
            ['Domaine professionnel', job.field_score],
            ['Langues', job.languages_score],
            ['Localisation', job.location_score]
        ];

        criteria.forEach(([label, value]) => {

            if (value === null || value === undefined) {
                return;
            }

            const column = document.createElement('div');

            column.className = 'col-6 col-md-4';

            const box = document.createElement('div');

            box.className = 'bg-light rounded-3 p-3 h-100';

            const name = document.createElement('div');

            name.className = 'small text-muted mb-1';

            name.textContent = label;

            const score = document.createElement('div');

            score.className = 'fw-bold text-primary fs-5';

            score.textContent =
                `${Number(value).toFixed(0)} %`;

            box.append(name, score);

            column.appendChild(box);

            container.appendChild(column);

        });

    }


    // Load job details.
    async function loadJob() {

        try {

            const url = new URL(JOB_API, window.location.origin);

            url.searchParams.set('job_id', JOB_ID);

            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success || !data.job) {
                throw new Error(
                    data.message || 'Impossible de charger cette offre.'
                );
            }

            const job = data.job;


            // Main information.
            setText('jobTitle', job.job_title);
            setText('companyName', job.company_name);
            setText(
                'jobLocation',
                [job.city, job.province].filter(Boolean).join(', ')
            );

            setText(
                'matchScore',
                `${Number(job.match_score).toFixed(0)} %`
            );

            setText('jobDescription', job.job_description);


            // Optional sections.
            if (job.responsibilities) {

                setText('jobResponsibilities', job.responsibilities);

            } else {

                document.getElementById('responsibilitiesSection')
                    .classList.add('d-none');

            }


            if (job.qualifications) {

                setText('jobQualifications', job.qualifications);

            } else {

                document.getElementById('qualificationsSection')
                    .classList.add('d-none');

            }


            // Sidebar.
            setText('employmentType', job.employment_type);
            setText('workMode', job.work_mode);

            setText(
                'minimumExperience',
                `${Number(job.minimum_experience || 0)} an(s)`
            );

            setText('educationLevel', job.education_level);

            setText('salary', formatSalary(job));

            setText(
                'publishedAt',
                formatDate(job.published_at)
            );

            setText(
                'applicationDeadline',
                formatDate(job.application_deadline)
            );


            // Skills, languages and matching criteria.
            displaySkills(job.skills);

            displayLanguages(job.languages);

            displayMatchingCriteria(job);


            jobContent.classList.remove('d-none');

        } catch (error) {

            jobError.classList.remove('d-none');

            jobMessage.classList.remove('d-none');
            jobMessage.classList.add('alert-danger');

            jobMessage.textContent = error.message;

        } finally {

            jobLoading.classList.add('d-none');

        }

    }


    // Initialize page.
    loadJob();

</script>

<script src="<?= e(appUrl('assets/js/logout.js')) ?>"></script>

</body>
</html>
