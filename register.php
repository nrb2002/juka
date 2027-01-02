<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (isLoggedIn()) {
    redirect('dashboard.php');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Créer un compte | Juka</title>

    <meta name="description"
        content="Rejoignez Juka et créez votre espace professionnel pour trouver un emploi ou recruter des talents en RDC.">

    <meta name="theme-color" content="#078ACB">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- Juka Styles -->
    <link rel="stylesheet"
        href="<?= e(appUrl('assets/css/style.css')) ?>">

    <link rel="stylesheet"
        href="<?= e(appUrl('assets/css/auth.css')) ?>">
</head>

<body class="auth-page">

    <!-- Navigation -->
    <?php require_once __DIR__ . '/includes/layouts/public/nav.php'; ?>

    <!-- Main -->
    <main class="auth-main">

        <div class="auth-container auth-container-wide">

            <div class="auth-card">

                <!-- Header -->
                <div class="auth-card-header">

                    <div class="auth-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>

                    <h1>Rejoignez Juka</h1>

                    <p>
                        Créez votre compte et donnez une nouvelle
                        impulsion à votre avenir professionnel.
                    </p>

                </div>

                <!-- Messages -->
                <div id="formMessage"
                    class="auth-message"
                    role="alert"
                    aria-live="polite"></div>

                <!-- Registration Form -->
                <form id="registerForm" class="auth-form">

                    <input
                        type="hidden"
                        name="csrf_token"
                        id="csrfToken"
                        value="">

                    <!-- Personal Information -->
                    <div class="mb-4">

                        <h2 class="h6 fw-bold mb-3">
                            <i class="bi bi-person-vcard text-primary me-2"></i>
                            Informations personnelles
                        </h2>

                        <div class="row">

                            <div class="col-md-6 form-group">

                                <label for="firstName" class="form-label">
                                    Prénom *
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="firstName"
                                    name="first_name"
                                    placeholder="Votre prénom"
                                    maxlength="100"
                                    autocomplete="given-name"
                                    required>

                            </div>

                            <div class="col-md-6 form-group">

                                <label for="lastName" class="form-label">
                                    Nom *
                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    id="lastName"
                                    name="last_name"
                                    placeholder="Votre nom"
                                    maxlength="100"
                                    autocomplete="family-name"
                                    required>

                            </div>

                        </div>

                        <div class="form-group">

                            <label for="email" class="form-label">
                                Adresse e-mail *
                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                placeholder="exemple@email.com"
                                maxlength="190"
                                autocomplete="email"
                                required>

                        </div>

                        <div class="form-group mb-0">

                            <label for="phone" class="form-label">
                                Téléphone
                                <span class="text-muted fw-normal">
                                    (facultatif)
                                </span>
                            </label>

                            <input
                                type="tel"
                                class="form-control"
                                id="phone"
                                name="phone"
                                placeholder="+243..."
                                maxlength="30"
                                autocomplete="tel">

                        </div>

                    </div>

                    <hr class="my-4" style="border-color:var(--juka-border);">

                    <!-- Password -->
                    <div class="mb-4">

                        <h2 class="h6 fw-bold mb-3">
                            <i class="bi bi-shield-lock text-primary me-2"></i>
                            Sécurité du compte
                        </h2>

                        <div class="form-group">

                            <label for="password" class="form-label">
                                Mot de passe *
                            </label>

                            <div class="password-wrapper">

                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    placeholder="Créer un mot de passe"
                                    minlength="10"
                                    autocomplete="new-password"
                                    required>

                                <button
                                    type="button"
                                    class="password-toggle"
                                    data-toggle-password="password"
                                    aria-label="Afficher le mot de passe"
                                    aria-pressed="false">
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                            <div class="form-text">
                                Utilisez au moins 10 caractères.
                            </div>

                        </div>

                        <div class="form-group mb-0">

                            <label for="passwordConfirmation" class="form-label">
                                Confirmer le mot de passe *
                            </label>

                            <div class="password-wrapper">

                                <input
                                    type="password"
                                    class="form-control"
                                    id="passwordConfirmation"
                                    name="password_confirmation"
                                    placeholder="Saisissez à nouveau votre mot de passe"
                                    autocomplete="new-password"
                                    required>

                                <button
                                    type="button"
                                    class="password-toggle"
                                    data-toggle-password="passwordConfirmation"
                                    aria-label="Afficher la confirmation du mot de passe"
                                    aria-pressed="false">
                                    <i class="bi bi-eye"></i>
                                </button>

                            </div>

                        </div>

                    </div>

                    <hr class="my-4" style="border-color:var(--juka-border);">

                    <!-- Account Roles -->
                    <div class="mb-4">

                        <h2 class="h6 fw-bold mb-2">
                            <i class="bi bi-briefcase text-primary me-2"></i>
                            Comment souhaitez-vous utiliser Juka ?
                        </h2>

                        <p class="text-muted small mb-3">
                            Choisissez votre type de compte.
                            Vous pouvez sélectionner les deux options.
                        </p>

                        <div class="role-selection">

                            <label class="role-option" for="roleCandidate">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="roles"
                                    value="candidate"
                                    id="roleCandidate">

                                <span class="role-option-content">

                                    <strong>
                                        <i class="bi bi-person-workspace me-1 text-primary"></i>
                                        Chercheur d'emploi
                                    </strong>

                                    <small>
                                        Créer mon profil professionnel
                                        et accéder aux offres d'emploi.
                                    </small>

                                </span>

                            </label>

                            <label class="role-option" for="roleEmployer">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="roles"
                                    value="employer"
                                    id="roleEmployer">

                                <span class="role-option-content">

                                    <strong>
                                        <i class="bi bi-buildings me-1 text-primary"></i>
                                        Employeur
                                    </strong>

                                    <small>
                                        Présenter mon entreprise,
                                        publier des offres et recruter.
                                    </small>

                                </span>

                            </label>

                        </div>

                        <div class="form-text mt-2">
                            <i class="bi bi-info-circle me-1"></i>
                            Vous pourrez utiliser les deux espaces avec
                            un seul compte.
                        </div>

                    </div>

                    <!-- Submit -->
                    <button
                        type="submit"
                        id="registerButton"
                        class="btn btn-primary btn-submit">
                        Créer mon compte
                        <i class="bi bi-arrow-right ms-2"></i>
                    </button>

                </form>

                <!-- Login Link -->
                <div class="auth-links">

                    Vous avez déjà un compte ?

                    <a href="<?= e(appUrl('login.php')) ?>">
                        Connectez-vous
                    </a>

                </div>

            </div>

            <div class="text-center mt-4 text-muted small">
                <i class="bi bi-shield-check me-1"></i>
                Vos informations personnelles sont protégées.
            </div>

        </div>

    </main>

    <!-- Footer -->
    <?php require_once __DIR__ . '/includes/layouts/public/footer.php'; ?>

    <!-- Configuration -->
    <script>
        window.JUKA_BASE_URL = <?= json_encode(
                                    BASE_URL,
                                    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
                                ) ?>;
    </script>

    <!-- Registration Script -->
    <script src="<?= e(appUrl('assets/js/auth.js')) ?>" defer></script>

</body>

</html>