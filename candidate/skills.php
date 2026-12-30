<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

$pageTitle = 'Mes compétences';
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
                <img
                    src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                    alt="Juka"
                    height="42">
            </a>

            <div class="ms-auto d-flex align-items-center gap-3">

                <a href="<?= e(appUrl('dashboard.php')) ?>" class="btn btn-outline-primary btn-sm">
                    Tableau de bord
                </a>

                <button
                    type="button"
                    class="btn btn-outline-danger btn-sm"
                    data-juka-logout>
                    Déconnexion
                </button>

            </div>

        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">

            <a
                href="<?= e(appUrl('candidate/profile.php')) ?>"
                class="text-decoration-none">
                <i class="bi bi-arrow-left"></i>
                Retour au profil
            </a>

            <h2 class="fw-bold mt-3 mb-2">Mes compétences</h2>

            <p class="text-muted mb-0">
                Ajoutez et gérez vos compétences professionnelles et techniques.
            </p>

        </div>

        <div id="feedback" class="alert d-none" role="alert"></div>

        <div class="row g-4">

            <!-- Skills list -->

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-center mb-4">

                            <h5 class="fw-bold mb-0">
                                Mes compétences enregistrées
                            </h5>

                            <button
                                type="button"
                                class="btn btn-primary btn-sm"
                                id="addSkillButton">
                                Ajouter une compétence
                            </button>

                        </div>

                        <div id="skillsList">

                            <div class="text-center text-muted py-4">
                                Chargement des compétences...
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Skill form -->

            <div class="col-lg-5">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-4" id="formTitle">
                            Ajouter une compétence
                        </h5>

                        <form id="skillForm">

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= e($csrfToken) ?>">

                            <input
                                type="hidden"
                                name="skill_id"
                                id="skillId">

                            <div class="mb-3">

                                <label for="skillName" class="form-label fw-semibold">
                                    Compétence
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="skillName"
                                    name="skill_name"
                                    maxlength="150"
                                    placeholder="Ex. JavaScript, Gestion de projet..."
                                    required>

                            </div>

                            <div class="mb-4">

                                <label for="proficiency" class="form-label fw-semibold">
                                    Niveau de maîtrise
                                </label>

                                <select
                                    class="form-select"
                                    id="proficiency"
                                    name="proficiency"
                                    required>

                                    <option value="">Sélectionnez un niveau</option>

                                    <option value="Débutant">Débutant</option>

                                    <option value="Intermédiaire">Intermédiaire</option>

                                    <option value="Avancé">Avancé</option>

                                    <option value="Expert">Expert</option>

                                </select>

                            </div>

                            <div class="d-flex gap-2">

                                <button
                                    type="submit"
                                    class="btn btn-primary"
                                    id="saveSkillButton">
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

    <!-- Logout confirmation modal -->

    <div
        class="modal fade"
        id="logoutModal"
        tabindex="-1"
        aria-labelledby="logoutModalLabel"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content border-0 shadow">

                <div class="modal-header">

                    <h5 class="modal-title fw-bold" id="logoutModalLabel">
                        Déconnexion
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Fermer"></button>

                </div>

                <div class="modal-body">
                    Voulez-vous vraiment vous déconnecter de votre compte Juka ?
                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button
                        type="button"
                        class="btn btn-danger"
                        id="confirmLogoutButton">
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
        /*
|--------------------------------------------------------------------------
| DOM elements
|--------------------------------------------------------------------------
*/

        const skillForm = document.getElementById('skillForm');
        const skillsList = document.getElementById('skillsList');
        const feedback = document.getElementById('feedback');

        const skillId = document.getElementById('skillId');
        const skillName = document.getElementById('skillName');
        const proficiency = document.getElementById('proficiency');

        const formTitle = document.getElementById('formTitle');
        const saveSkillButton = document.getElementById('saveSkillButton');

        const addSkillButton = document.getElementById('addSkillButton');
        const cancelEditButton = document.getElementById('cancelEditButton');

        const API_URL = `${window.JUKA_BASE_URL}/api/candidate/skills.php`;


        /*
        |--------------------------------------------------------------------------
        | Feedback
        |--------------------------------------------------------------------------
        */

        function showFeedback(message, type = 'success') {

            feedback.textContent = message;

            feedback.className = `alert alert-${type}`;

            feedback.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });

        }


        /*
        |--------------------------------------------------------------------------
        | Reset form
        |--------------------------------------------------------------------------
        */

        function resetForm() {

            skillForm.reset();

            skillId.value = '';

            formTitle.textContent = 'Ajouter une compétence';

            saveSkillButton.textContent = 'Enregistrer';

            cancelEditButton.classList.add('d-none');

        }


        /*
        |--------------------------------------------------------------------------
        | Load skills
        |--------------------------------------------------------------------------
        */

        async function loadSkills() {

            skillsList.innerHTML = `
        <div class="text-center text-muted py-4">
            Chargement des compétences...
        </div>
    `;

            try {

                const response = await fetch(API_URL, {
                    method: 'GET',
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible de charger les compétences.');
                }

                renderSkills(data.skills);

            } catch (error) {

                skillsList.innerHTML = `
            <div class="alert alert-danger mb-0">
                ${escapeHTML(error.message)}
            </div>
        `;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Render skills
        |--------------------------------------------------------------------------
        */

        function renderSkills(skills) {

            if (!skills || skills.length === 0) {

                skillsList.innerHTML = `
            <div class="text-center py-5">

                <p class="text-muted mb-2">
                    Aucune compétence enregistrée pour le moment.
                </p>

                <small class="text-muted">
                    Ajoutez vos compétences pour enrichir votre profil professionnel.
                </small>

            </div>
        `;

                return;
            }

            skillsList.innerHTML = skills.map(skill => `

        <div class="border rounded-3 p-3 mb-3" data-skill-id="${Number(skill.id)}">

            <div class="d-flex justify-content-between align-items-start gap-3">

                <div>

                    <h6 class="fw-bold mb-2">
                        ${escapeHTML(skill.skill_name)}
                    </h6>

                    <span class="badge bg-primary-subtle text-primary">
                        ${escapeHTML(skill.proficiency)}
                    </span>

                </div>

                <div class="d-flex gap-2">

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary"
                        data-edit="${Number(skill.id)}"
                    >
                        Modifier
                    </button>

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        data-delete="${Number(skill.id)}"
                    >
                        Supprimer
                    </button>

                </div>

            </div>

        </div>

    `).join('');

        }


        /*
        |--------------------------------------------------------------------------
        | Escape HTML
        |--------------------------------------------------------------------------
        */

        function escapeHTML(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => {

                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[character];

            });

        }


        /*
        |--------------------------------------------------------------------------
        | Edit skill
        |--------------------------------------------------------------------------
        */

        async function editSkill(id) {

            try {

                const response = await fetch(API_URL, {
                    method: 'GET',
                    credentials: 'same-origin'
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible de récupérer cette compétence.');
                }

                const skill = data.skills.find(item => Number(item.id) === Number(id));

                if (!skill) {
                    throw new Error('Compétence introuvable.');
                }

                skillId.value = skill.id;

                skillName.value = skill.skill_name;

                proficiency.value = skill.proficiency;

                formTitle.textContent = 'Modifier la compétence';

                saveSkillButton.textContent = 'Enregistrer les modifications';

                cancelEditButton.classList.remove('d-none');

                skillForm.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });

            } catch (error) {

                showFeedback(error.message, 'danger');

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Delete skill
        |--------------------------------------------------------------------------
        */

        async function deleteSkill(id) {

            if (!confirm('Voulez-vous vraiment supprimer cette compétence ?')) {
                return;
            }

            const formData = new URLSearchParams();

            formData.append('action', 'delete');
            formData.append('skill_id', id);
            formData.append('csrf_token', window.JUKA_CSRF_TOKEN);

            try {

                const response = await fetch(API_URL, {

                    method: 'POST',

                    credentials: 'same-origin',

                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },

                    body: formData

                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Impossible de supprimer cette compétence.');
                }

                resetForm();

                showFeedback(data.message, 'success');

                await loadSkills();

            } catch (error) {

                showFeedback(error.message, 'danger');

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Save skill — Create or update
        |--------------------------------------------------------------------------
        */

        skillForm.addEventListener('submit', async function(event) {

            event.preventDefault();

            saveSkillButton.disabled = true;

            saveSkillButton.textContent = 'Enregistrement...';

            try {

                const formData = new URLSearchParams(new FormData(skillForm));

                const response = await fetch(API_URL, {

                    method: 'POST',

                    credentials: 'same-origin',

                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },

                    body: formData

                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Une erreur est survenue.');
                }

                resetForm();

                showFeedback(data.message, 'success');

                await loadSkills();

            } catch (error) {

                showFeedback(error.message, 'danger');

            } finally {

                saveSkillButton.disabled = false;

                if (skillId.value) {
                    saveSkillButton.textContent = 'Enregistrer les modifications';
                } else {
                    saveSkillButton.textContent = 'Enregistrer';
                }

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Add skill
        |--------------------------------------------------------------------------
        */

        addSkillButton.addEventListener('click', function() {

            resetForm();

            skillName.focus();

            skillForm.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

        });


        /*
        |--------------------------------------------------------------------------
        | Cancel edit
        |--------------------------------------------------------------------------
        */

        cancelEditButton.addEventListener('click', function() {

            resetForm();

        });


        /*
        |--------------------------------------------------------------------------
        | Skills list actions
        |--------------------------------------------------------------------------
        */

        skillsList.addEventListener('click', function(event) {

            const editButton = event.target.closest('[data-edit]');

            const deleteButton = event.target.closest('[data-delete]');

            if (editButton) {

                editSkill(editButton.dataset.edit);

            }

            if (deleteButton) {

                deleteSkill(deleteButton.dataset.delete);

            }

        });


        /*
        |--------------------------------------------------------------------------
        | Initial load
        |--------------------------------------------------------------------------
        */

        loadSkills();
    </script>

</body>

</html>