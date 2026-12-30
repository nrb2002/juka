<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

$pageTitle = 'Mes préférences professionnelles';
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

<body class="bg-light">

    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">

            <a class="navbar-brand" href="<?= e(appUrl('dashboard.php')) ?>">
                <img src="<?= e(appUrl('assets/images/juka-logo.png')) ?>" alt="Juka" height="42">
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="<?= e(appUrl('dashboard.php')) ?>" class="btn btn-outline-primary btn-sm">
                    Tableau de bord
                </a>

                <button type="button" class="btn btn-outline-danger btn-sm" data-juka-logout>
                    Déconnexion
                </button>
            </div>

        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">
            <a href="<?= e(appUrl('candidate/profile.php')) ?>" class="text-decoration-none">
                Retour au profil
            </a>

            <h2 class="fw-bold mt-3 mb-2">Mes préférences professionnelles</h2>

            <p class="text-muted mb-0">
                Précisez le type d'emploi que vous recherchez afin de recevoir des offres pertinentes.
            </p>
        </div>

        <div id="feedback" class="alert d-none" role="alert"></div>

        <div class="row">
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">

                        <h5 class="fw-bold mb-4">Informations sur votre recherche d'emploi</h5>

                        <form id="preferencesForm">

                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                            <div class="mb-4">
                                <label for="desiredPosition" class="form-label fw-semibold">
                                    Poste recherché
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="desiredPosition"
                                    name="desired_position"
                                    maxlength="150"
                                    placeholder="Ex. Développeur web, Comptable..."
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="employmentStatus" class="form-label fw-semibold">
                                    Situation professionnelle actuelle
                                </label>

                                <select
                                    class="form-select"
                                    id="employmentStatus"
                                    name="employment_status"
                                    required>
                                    <option value="">Sélectionnez votre situation</option>
                                    <option value="Employed">En emploi</option>
                                    <option value="Unemployed">À la recherche d'un emploi</option>
                                    <option value="Self-employed">Indépendant</option>
                                    <option value="Student">Étudiant</option>
                                </select>
                            </div>

                            <hr class="my-4">

                            <h6 class="fw-bold mb-3">Lieu de travail souhaité</h6>

                            <div class="row g-3 mb-4">

                                <div class="col-md-6">
                                    <label for="preferredProvince" class="form-label">
                                        Province
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="preferredProvince"
                                        name="preferred_province"
                                        maxlength="100"
                                        placeholder="Ex. Kinshasa">
                                </div>

                                <div class="col-md-6">
                                    <label for="preferredCity" class="form-label">
                                        Ville
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control"
                                        id="preferredCity"
                                        name="preferred_city"
                                        maxlength="100"
                                        placeholder="Ex. Gombe">
                                </div>

                            </div>

                            <div class="mb-4">
                                <label for="preferredContractType" class="form-label fw-semibold">
                                    Type de contrat recherché
                                </label>

                                <select
                                    class="form-select"
                                    id="preferredContractType"
                                    name="preferred_contract_type"
                                    required>
                                    <option value="">Sélectionnez un type de contrat</option>
                                    <option value="Full-time">Temps plein</option>
                                    <option value="Part-time">Temps partiel</option>
                                    <option value="Temporary">Contrat temporaire</option>
                                    <option value="Internship">Stage</option>
                                    <option value="Freelance">Freelance</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary" id="savePreferencesButton">
                                Enregistrer mes préférences
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </main>

    <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="logoutModalLabel">Déconnexion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body">
                    Voulez-vous vraiment vous déconnecter de votre compte Juka ?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="button" class="btn btn-danger" id="confirmLogoutButton">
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
        const API_URL = `${window.JUKA_BASE_URL}/api/candidate/preferences.php`;

        const preferencesForm = document.getElementById('preferencesForm');
        const feedback = document.getElementById('feedback');
        const saveButton = document.getElementById('savePreferencesButton');

        function showFeedback(message, type = 'success') {
            feedback.textContent = message;
            feedback.className = `alert alert-${type}`;
            feedback.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        }

        async function loadPreferences() {
            try {
                const response = await fetch(API_URL, {
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible de charger les préférences.');
                }

                if (!data.preferences) return;

                const preferences = data.preferences;

                document.getElementById('desiredPosition').value =
                    preferences.desired_position || '';

                document.getElementById('employmentStatus').value =
                    preferences.employment_status || '';

                document.getElementById('preferredProvince').value =
                    preferences.preferred_province || '';

                document.getElementById('preferredCity').value =
                    preferences.preferred_city || '';

                document.getElementById('preferredContractType').value =
                    preferences.preferred_contract_type || '';

            } catch (error) {
                showFeedback(error.message, 'danger');
            }
        }

        preferencesForm.addEventListener('submit', async event => {
            event.preventDefault();

            saveButton.disabled = true;
            saveButton.textContent = 'Enregistrement...';

            try {
                const body = new URLSearchParams(new FormData(preferencesForm));

                const response = await fetch(API_URL, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible d’enregistrer les préférences.');
                }

                showFeedback(data.message);

            } catch (error) {
                showFeedback(error.message, 'danger');

            } finally {
                saveButton.disabled = false;
                saveButton.textContent = 'Enregistrer mes préférences';
            }
        });

        loadPreferences();
    </script>

</body>

</html>