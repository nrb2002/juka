<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (isLoggedIn()) {
    header('Location: ' . appUrl('dashboard.php'));
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion | Juka</title>

    <meta name="description"
        content="Connectez-vous à Juka pour retrouver votre espace professionnel et accéder aux opportunités qui vous correspondent.">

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
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        <div class="container">

            <div class="row align-items-center justify-content-center g-5">

                <!-- Welcome Panel -->
                <div class="col-lg-6 d-none d-lg-block">

                    <div class="pe-lg-5">

                        <span class="badge rounded-pill px-3 py-2 mb-4"
                            style="background:rgba(66,200,245,.16);color:#07558F;">
                            <i class="bi bi-stars me-2"></i>
                            Bienvenue dans votre espace Juka
                        </span>

                        <h1 class="display-5 fw-bold mb-4">
                            Votre avenir professionnel
                            <span class="text-primary">commence ici.</span>
                        </h1>

                        <p class="lead text-muted mb-5">
                            Retrouvez votre espace personnel, suivez vos
                            opportunités et avancez vers vos objectifs
                            professionnels avec Juka.
                        </p>

                        <div class="d-flex flex-column gap-4">

                            <div class="d-flex align-items-start gap-3">
                                <div class="auth-icon flex-shrink-0 mb-0"
                                    style="width:48px;height:48px;font-size:21px;">
                                    <i class="bi bi-person-check"></i>
                                </div>

                                <div>
                                    <h2 class="h6 fw-bold mb-1">
                                        Votre profil professionnel
                                    </h2>

                                    <p class="text-muted small mb-0">
                                        Gérez vos informations et valorisez
                                        vos compétences.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="auth-icon flex-shrink-0 mb-0"
                                    style="width:48px;height:48px;font-size:21px;">
                                    <i class="bi bi-bullseye"></i>
                                </div>

                                <div>
                                    <h2 class="h6 fw-bold mb-1">
                                        Des opportunités pertinentes
                                    </h2>

                                    <p class="text-muted small mb-0">
                                        Retrouvez les offres correspondant
                                        à votre profil.
                                    </p>
                                </div>
                            </div>

                            <div class="d-flex align-items-start gap-3">
                                <div class="auth-icon flex-shrink-0 mb-0"
                                    style="width:48px;height:48px;font-size:21px;">
                                    <i class="bi bi-buildings"></i>
                                </div>

                                <div>
                                    <h2 class="h6 fw-bold mb-1">
                                        Un espace pour les entreprises
                                    </h2>

                                    <p class="text-muted small mb-0">
                                        Publiez vos offres et identifiez
                                        des profils pertinents.
                                    </p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- Login Form -->
                <div class="col-12 col-md-9 col-lg-5">

                    <div class="auth-container">

                        <div class="auth-card">

                            <div class="auth-card-header">

                                <div class="auth-icon">
                                    <i class="bi bi-person-lock"></i>
                                </div>

                                <h2>Ravi de vous revoir !</h2>

                                <p>
                                    Connectez-vous pour accéder à votre espace.
                                </p>

                            </div>

                            <div id="loginMessage"
                                class="auth-message"
                                role="alert"
                                aria-live="polite"></div>

                            <form id="loginForm" class="auth-form">

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    id="csrfToken"
                                    value="">

                                <div class="form-group">

                                    <label for="email" class="form-label">
                                        Adresse e-mail
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text bg-white"
                                            style="border-color:var(--juka-border);border-radius:10px 0 0 10px;">
                                            <i class="bi bi-envelope text-muted"></i>
                                        </span>

                                        <input
                                            type="email"
                                            class="form-control"
                                            id="email"
                                            name="email"
                                            placeholder="exemple@email.com"
                                            required
                                            autocomplete="email"
                                            style="border-radius:0 10px 10px 0;">
                                    </div>

                                </div>

                                <div class="form-group">

                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <label for="password" class="form-label mb-0">
                                            Mot de passe
                                        </label>

                                    </div>

                                    <div class="password-wrapper">

                                        <input
                                            type="password"
                                            class="form-control"
                                            id="password"
                                            name="password"
                                            placeholder="Votre mot de passe"
                                            required
                                            autocomplete="current-password">

                                        <button
                                            type="button"
                                            class="password-toggle"
                                            data-toggle-password="password"
                                            aria-label="Afficher le mot de passe"
                                            aria-pressed="false">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                    </div>

                                </div>

                                <button
                                    type="submit"
                                    id="loginButton"
                                    class="btn btn-primary btn-submit">
                                    Se connecter
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </button>

                            </form>

                            <div class="auth-links">

                                Vous n'avez pas encore de compte ?

                                <a href="<?= e(appUrl('register.php')) ?>">
                                    Inscrivez-vous
                                </a>

                            </div>

                        </div>

                        <div class="text-center mt-4 text-muted small">
                            <i class="bi bi-shield-check me-1"></i>
                            Votre espace personnel est sécurisé.
                        </div>

                    </div>

                </div>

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

    <!-- Login Script -->
    <script src="<?= e(appUrl('assets/js/login.js')) ?>" defer></script>

</body>

</html>