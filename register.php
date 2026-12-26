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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(appUrl('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(appUrl('assets/css/auth.css')) ?>">
</head>
<body class="auth-page">

<nav class="navbar bg-white py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="<?= e(appUrl()) ?>">
            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="juka-logo"
                width="192"
            >
        </a>
        <a href="<?= e(appUrl('login.php')) ?>" class="btn btn-outline-primary">
            Déjà inscrit ?
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-xl-6">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold">Rejoignez Juka</h1>
                        <p class="text-muted">
                            Créez votre compte et accédez à de nouvelles opportunités.
                        </p>
                    </div>

                    <div id="formMessage" class="alert d-none" role="alert"></div>

                    <form id="registerForm" novalidate>
                        <input type="hidden" name="csrf_token" id="csrfToken">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="firstName" class="form-label">Prénom *</label>
                                <input type="text" class="form-control" id="firstName"
                                       name="first_name" maxlength="100" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="lastName" class="form-label">Nom *</label>
                                <input type="text" class="form-control" id="lastName"
                                       name="last_name" maxlength="100" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail *</label>
                            <input type="email" class="form-control" id="email"
                                   name="email" maxlength="190" required>
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label">Téléphone (facultatif)</label>
                            <input type="tel" class="form-control" id="phone"
                                   name="phone" maxlength="30">
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe *</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password"
                                       name="password" minlength="10" required>
                                <button class="btn btn-outline-secondary" type="button"
                                        data-toggle-password="password" aria-label="Afficher le mot de passe">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">10 caractères minimum.</div>
                        </div>

                        <div class="mb-4">
                            <label for="passwordConfirmation" class="form-label">
                                Confirmer le mot de passe *
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control"
                                       id="passwordConfirmation"
                                       name="password_confirmation" required>
                                <button class="btn btn-outline-secondary" type="button"
                                        data-toggle-password="passwordConfirmation"
                                        aria-label="Afficher la confirmation du mot de passe">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Comment souhaitez-vous utiliser Juka ? *
                            </label>

                            <div class="form-check border rounded-3 p-3 ps-5 mb-2">
                                <input class="form-check-input" type="checkbox"
                                       name="roles" value="candidate" id="roleCandidate">
                                <label class="form-check-label" for="roleCandidate">
                                    <strong>Chercheur d'emploi</strong><br>
                                    <small class="text-muted">
                                        Créer mon profil et trouver un emploi.
                                    </small>
                                </label>
                            </div>

                            <div class="form-check border rounded-3 p-3 ps-5 mb-2">
                                <input class="form-check-input" type="checkbox"
                                       name="roles" value="employer" id="roleEmployer">
                                <label class="form-check-label" for="roleEmployer">
                                    <strong>Employeur</strong><br>
                                    <small class="text-muted">
                                        Publier des offres et trouver des candidats.
                                    </small>
                                </label>
                            </div>

                            <div class="form-text">
                                Vous pouvez sélectionner les deux options.
                            </div>
                        </div>

                        <button type="submit" id="registerButton"
                                class="btn btn-primary w-100 py-2">
                            Créer mon compte
                        </button>
                    </form>

                    <p class="text-center text-muted mt-4 mb-0">
                        Vous avez déjà un compte ?
                        <a href="<?= e(appUrl('login.php')) ?>">Connectez-vous</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</main>

<script src="<?= e(appUrl('assets/js/auth.js')) ?>"></script>
</body>
</html>
