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

    <title>Mon profil professionnel | Juka</title>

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
            Mon profil professionnel
        </h1>

        <p class="text-muted">
            Présentez votre parcours et vos compétences aux employeurs.
        </p>

    </div>


    <!-- Feedback Message -->
    <div id="profileMessage"
         class="alert d-none"
         role="alert">
    </div>


    <div class="row g-4">

        <!-- Personal Information -->
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 h-100">

                <div class="card-body p-4">

                    <div class="mb-3">

                        <div class="rounded-circle bg-primary bg-opacity-10
                                    d-flex align-items-center justify-content-center"
                             style="width: 65px; height: 65px;">

                            <span class="fs-2 text-primary">
                                👤
                            </span>

                        </div>

                    </div>

                    <h5 class="fw-bold mb-1">
                        Informations personnelles
                    </h5>

                    <p class="text-muted small mb-4">
                        Ces informations proviennent de votre compte Juka.
                    </p>


                    <div class="mb-3">

                        <label class="form-label small fw-semibold">
                            Prénom
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="firstName"
                            readonly
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label small fw-semibold">
                            Nom
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="lastName"
                            readonly
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label small fw-semibold">
                            Adresse email
                        </label>

                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            readonly
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label small fw-semibold">
                            Téléphone
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="phone"
                            readonly
                        >

                    </div>

                    <div class="small text-muted mt-3">
                        Pour modifier ces informations, utilisez les
                        paramètres de votre compte lorsqu'ils seront disponibles.
                    </div>

                </div>

            </div>

        </div>


        <!-- Professional Profile -->
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4 p-md-5">

                    <div class="mb-4">

                        <h5 class="fw-bold">
                            Profil professionnel
                        </h5>

                        <p class="text-muted small">
                            Complétez les informations suivantes pour
                            présenter votre profil aux employeurs.
                        </p>

                    </div>


                    <form id="candidateProfileForm">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= e(csrfToken()) ?>"
                        >


                        <!-- Professional Title -->
                        <div class="mb-4">

                            <label for="professionalTitle"
                                   class="form-label fw-semibold">

                                Titre professionnel

                                <span class="text-danger">*</span>

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="professionalTitle"
                                name="professional_title"
                                maxlength="150"
                                placeholder="Ex : Développeur Full Stack"
                                required
                            >

                            <div class="form-text">
                                Indiquez votre métier ou votre spécialité.
                            </div>

                        </div>


                        <!-- Location -->
                        <div class="row g-3 mb-4">

                            <div class="col-md-6">

                                <label for="province"
                                       class="form-label fw-semibold">

                                    Province

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="province"
                                    name="province"
                                    maxlength="100"
                                    placeholder="Ex : Kinshasa"
                                >

                            </div>


                            <div class="col-md-6">

                                <label for="city"
                                       class="form-label fw-semibold">

                                    Ville

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="city"
                                    name="city"
                                    maxlength="100"
                                    placeholder="Ex : Kinshasa"
                                >

                            </div>

                        </div>


                        <!-- Experience -->
                        <div class="mb-4">

                            <label for="yearsExperience"
                                   class="form-label fw-semibold">

                                Années d'expérience

                            </label>

                            <input
                                type="number"
                                class="form-control"
                                id="yearsExperience"
                                name="years_experience"
                                min="0"
                                max="60"
                                value="0"
                            >

                        </div>


                        <!-- Availability -->
                        <div class="mb-4">

                            <label for="availability"
                                   class="form-label fw-semibold">

                                Disponibilité

                            </label>

                            <select
                                class="form-select"
                                id="availability"
                                name="availability">

                                <option value="">
                                    Sélectionnez votre disponibilité
                                </option>

                                <option value="available">
                                    Disponible immédiatement
                                </option>

                                <option value="notice_period">
                                    Préavis nécessaire
                                </option>

                                <option value="not_available">
                                    Non disponible actuellement
                                </option>

                            </select>

                        </div>


                        <!-- Professional Summary -->
                        <div class="mb-4">

                            <label for="professionalSummary"
                                   class="form-label fw-semibold">

                                Résumé professionnel

                            </label>

                            <textarea
                                class="form-control"
                                id="professionalSummary"
                                name="professional_summary"
                                rows="6"
                                placeholder="Présentez votre parcours, vos compétences et vos réalisations..."
                            ></textarea>

                            <div class="form-text">
                                Présentez brièvement votre expérience et
                                vos principaux atouts professionnels.
                            </div>

                        </div>


                        <!-- Submit -->
                        <div class="d-flex flex-column flex-sm-row
                                    justify-content-end gap-2">

                            <a href="<?= e(appUrl('dashboard.php')) ?>"
                               class="btn btn-light">

                                Annuler

                            </a>

                            <button
                                type="submit"
                                class="btn btn-primary px-4"
                                id="saveProfileButton">

                                Enregistrer mon profil

                            </button>

                        </div>

                    </form>

                </div>

            </div>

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

    const PROFILE_API = <?= json_encode(appUrl('api/candidate/profile.php')) ?>;

    const profileForm = document.getElementById('candidateProfileForm');
    const profileMessage = document.getElementById('profileMessage');
    const saveButton = document.getElementById('saveProfileButton');


    // Display feedback messages.
    function showMessage(message, type) {

        profileMessage.className = `alert alert-${type}`;
        profileMessage.textContent = message;

    }


    // Load candidate profile.
    async function loadCandidateProfile() {

        try {

            const response = await fetch(PROFILE_API, {
                method: 'GET',
                credentials: 'same-origin'
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Impossible de charger le profil.');
            }

            const profile = data.profile;

            // Personal information.
            document.getElementById('firstName').value =
                profile.first_name || '';

            document.getElementById('lastName').value =
                profile.last_name || '';

            document.getElementById('email').value =
                profile.email || '';

            document.getElementById('phone').value =
                profile.phone || '';

            // Professional information.
            document.getElementById('professionalTitle').value =
                profile.professional_title || '';

            document.getElementById('province').value =
                profile.province || '';

            document.getElementById('city').value =
                profile.city || '';

            document.getElementById('yearsExperience').value =
                profile.years_experience ?? 0;

            document.getElementById('availability').value =
                profile.availability || '';

            document.getElementById('professionalSummary').value =
                profile.professional_summary || '';

        } catch (error) {

            showMessage(error.message, 'danger');

        }

    }


    // Save candidate profile.
    profileForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        saveButton.disabled = true;
        saveButton.textContent = 'Enregistrement...';

        profileMessage.classList.add('d-none');

        try {

            const formData = new FormData(profileForm);

            const response = await fetch(PROFILE_API, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams(formData)
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Une erreur est survenue.');
            }

            showMessage(data.message, 'success');

        } catch (error) {

            showMessage(error.message, 'danger');

        } finally {

            saveButton.disabled = false;
            saveButton.textContent = 'Enregistrer mon profil';

        }

    });


    // Initialize page.
    loadCandidateProfile();

</script>

<script src="<?= e(appUrl('assets/js/logout.js')) ?>"></script>

</body>
</html>


