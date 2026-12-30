<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

$pageTitle = 'Importer mon CV';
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

            <h2 class="fw-bold mt-3 mb-2">Importer mon CV</h2>

            <p class="text-muted">
                Importez votre CV existant pour en extraire le texte et faciliter la mise à jour de votre profil Juka.
            </p>
        </div>

        <div id="feedback" class="alert d-none" role="alert"></div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <form id="importForm" enctype="multipart/form-data">

                    <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                    <div class="mb-3">
                        <label for="cvFile" class="form-label fw-semibold">
                            Sélectionner votre CV
                        </label>

                        <input
                            type="file"
                            class="form-control"
                            id="cvFile"
                            name="cv_file"
                            accept=".pdf,.docx"
                            required>

                        <div class="form-text">
                            Formats acceptés : PDF et DOCX. Taille maximale : 5 Mo.
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" id="importButton">
                        Analyser mon CV
                    </button>

                </form>

            </div>
        </div>

        <div class="card border-0 shadow-sm mt-4 d-none" id="resultCard">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">Texte extrait de votre CV</h5>

                <p class="text-muted small">
                    Vérifiez les informations ci-dessous. Vous pouvez les copier pour compléter les différentes sections de votre profil.
                </p>

                <textarea
                    id="extractedText"
                    class="form-control"
                    rows="16"
                    readonly></textarea>

                <button type="button" class="btn btn-outline-primary mt-3" id="copyTextButton">
                    Copier le texte
                </button>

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
        const importForm = document.getElementById('importForm');
        const cvFile = document.getElementById('cvFile');
        const importButton = document.getElementById('importButton');

        const feedback = document.getElementById('feedback');
        const resultCard = document.getElementById('resultCard');
        const extractedText = document.getElementById('extractedText');

        const API_URL = `${window.JUKA_BASE_URL}/api/candidate/import-cv.php`;

        function showFeedback(message, type = 'success') {
            feedback.textContent = message;
            feedback.className = `alert alert-${type}`;
        }

        importForm.addEventListener('submit', async event => {
            event.preventDefault();

            if (!cvFile.files.length) {
                showFeedback('Veuillez sélectionner votre CV.', 'danger');
                return;
            }

            importButton.disabled = true;
            importButton.textContent = 'Analyse en cours...';

            resultCard.classList.add('d-none');

            try {
                const formData = new FormData(importForm);

                const response = await fetch(API_URL, {
                    method: 'POST',
                    credentials: 'same-origin',
                    body: formData
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible d’analyser le CV.');
                }

                extractedText.value = data.extracted_text;

                resultCard.classList.remove('d-none');

                showFeedback(data.message, 'success');

                resultCard.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

            } catch (error) {
                showFeedback(error.message, 'danger');

            } finally {
                importButton.disabled = false;
                importButton.textContent = 'Analyser mon CV';
            }
        });

        document.getElementById('copyTextButton').addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(extractedText.value);
                showFeedback('Texte copié avec succès.');
            } catch (error) {
                showFeedback('Impossible de copier le texte.', 'danger');
            }
        });
    </script>

</body>

</html>