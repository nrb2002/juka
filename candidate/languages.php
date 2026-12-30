<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

$pageTitle = 'Mes langues';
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

            <h2 class="fw-bold mt-3 mb-2">Mes langues</h2>

            <p class="text-muted mb-0">
                Indiquez les langues que vous maîtrisez et votre niveau.
            </p>
        </div>

        <div id="feedback" class="alert d-none" role="alert"></div>

        <div class="row g-4">

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Mes langues enregistrées</h5>

                            <button type="button" class="btn btn-primary btn-sm" id="addLanguageButton">
                                Ajouter une langue
                            </button>
                        </div>

                        <div id="languagesList">
                            <div class="text-center text-muted py-4">
                                Chargement des langues...
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4" id="formTitle">
                            Ajouter une langue
                        </h5>

                        <form id="languageForm">

                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                            <input type="hidden" name="language_id" id="languageId">

                            <div class="mb-3">
                                <label for="languageName" class="form-label fw-semibold">
                                    Langue
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="languageName"
                                    name="language_name"
                                    maxlength="100"
                                    placeholder="Ex. Français, Anglais, Lingala..."
                                    required>
                            </div>

                            <div class="mb-4">
                                <label for="proficiency" class="form-label fw-semibold">
                                    Niveau de maîtrise
                                </label>

                                <select class="form-select" id="proficiency" name="proficiency" required>
                                    <option value="">Sélectionnez un niveau</option>
                                    <option value="Basic">Notions</option>
                                    <option value="Intermediate">Intermédiaire</option>
                                    <option value="Advanced">Avancé</option>
                                    <option value="Fluent">Courant</option>
                                    <option value="Native">Langue maternelle</option>
                                </select>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary" id="saveLanguageButton">
                                    Enregistrer
                                </button>

                                <button
                                    type="button"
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
        const API_URL = `${window.JUKA_BASE_URL}/api/candidate/languages.php`;

        const languageForm = document.getElementById('languageForm');
        const languagesList = document.getElementById('languagesList');
        const feedback = document.getElementById('feedback');

        const languageId = document.getElementById('languageId');
        const languageName = document.getElementById('languageName');
        const proficiency = document.getElementById('proficiency');

        const formTitle = document.getElementById('formTitle');
        const saveButton = document.getElementById('saveLanguageButton');
        const addButton = document.getElementById('addLanguageButton');
        const cancelButton = document.getElementById('cancelEditButton');

        const levelLabels = {
            Basic: 'Notions',
            Intermediate: 'Intermédiaire',
            Advanced: 'Avancé',
            Fluent: 'Courant',
            Native: 'Langue maternelle'
        };

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[char]);
        }

        function showFeedback(message, type = 'success') {
            feedback.textContent = message;
            feedback.className = `alert alert-${type}`;
        }

        function resetForm() {
            languageForm.reset();
            languageId.value = '';
            formTitle.textContent = 'Ajouter une langue';
            saveButton.textContent = 'Enregistrer';
            cancelButton.classList.add('d-none');
        }

        async function loadLanguages() {
            try {
                const response = await fetch(API_URL, {
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible de charger les langues.');
                }

                renderLanguages(data.languages);

            } catch (error) {
                languagesList.innerHTML = `
            <div class="alert alert-danger">${escapeHTML(error.message)}</div>
        `;
            }
        }

        function renderLanguages(languages) {
            if (!languages.length) {
                languagesList.innerHTML = `
            <div class="text-center text-muted py-5">
                Aucune langue enregistrée pour le moment.
            </div>
        `;
                return;
            }

            languagesList.innerHTML = languages.map(language => `
        <div class="border rounded-3 p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <h6 class="fw-bold mb-2">${escapeHTML(language.language_name)}</h6>
                    <span class="badge bg-primary-subtle text-primary">
                        ${escapeHTML(levelLabels[language.proficiency] || language.proficiency)}
                    </span>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary"
                        data-edit="${Number(language.id)}">Modifier</button>

                    <button type="button" class="btn btn-sm btn-outline-danger"
                        data-delete="${Number(language.id)}">Supprimer</button>
                </div>
            </div>
        </div>
    `).join('');
        }

        async function editLanguage(id) {
            try {
                const response = await fetch(API_URL, {
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible de récupérer cette langue.');
                }

                const language = data.languages.find(item => Number(item.id) === Number(id));

                if (!language) {
                    throw new Error('Langue introuvable.');
                }

                languageId.value = language.id;
                languageName.value = language.language_name;
                proficiency.value = language.proficiency;

                formTitle.textContent = 'Modifier la langue';
                saveButton.textContent = 'Enregistrer les modifications';
                cancelButton.classList.remove('d-none');

                languageForm.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

            } catch (error) {
                showFeedback(error.message, 'danger');
            }
        }

        async function deleteLanguage(id) {
            if (!confirm('Voulez-vous vraiment supprimer cette langue ?')) return;

            const body = new URLSearchParams({
                action: 'delete',
                language_id: id,
                csrf_token: window.JUKA_CSRF_TOKEN
            });

            try {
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
                    throw new Error(data.message || 'Impossible de supprimer cette langue.');
                }

                resetForm();
                showFeedback(data.message);
                await loadLanguages();

            } catch (error) {
                showFeedback(error.message, 'danger');
            }
        }

        languageForm.addEventListener('submit', async event => {
            event.preventDefault();

            saveButton.disabled = true;

            try {
                const body = new URLSearchParams(new FormData(languageForm));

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
                    throw new Error(data.message || 'Une erreur est survenue.');
                }

                resetForm();
                showFeedback(data.message);
                await loadLanguages();

            } catch (error) {
                showFeedback(error.message, 'danger');

            } finally {
                saveButton.disabled = false;
                saveButton.textContent = languageId.value ?
                    'Enregistrer les modifications' :
                    'Enregistrer';
            }
        });

        addButton.addEventListener('click', () => {
            resetForm();
            languageName.focus();
        });

        cancelButton.addEventListener('click', resetForm);

        languagesList.addEventListener('click', event => {
            const editButton = event.target.closest('[data-edit]');
            const deleteButton = event.target.closest('[data-delete]');

            if (editButton) editLanguage(editButton.dataset.edit);
            if (deleteButton) deleteLanguage(deleteButton.dataset.delete);
        });

        loadLanguages();
    </script>

</body>

</html>