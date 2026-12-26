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
    <meta name="description" content="Connectez-vous à votre espace Juka.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= e(appUrl('assets/css/style.css')) ?>">
</head>

<body class="bg-light">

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
        <a href="<?= e(appUrl('register.php')) ?>"
           class="btn btn-outline-primary">
            Créer un compte
        </a>
    </div>
</nav>

<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold">Bienvenue sur Juka</h1>
                        <p class="text-muted">
                            Connectez-vous pour accéder à votre espace.
                        </p>
                    </div>

                    <div id="loginMessage" class="alert d-none"
                         role="alert"></div>

                    <form id="loginForm">

                        <input type="hidden"
                               name="csrf_token"
                               id="csrfToken"
                               value="">

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Adresse e-mail
                            </label>
                            <input type="email"
                                   class="form-control form-control-lg"
                                   id="email"
                                   name="email"
                                   required
                                   autocomplete="email">
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                Mot de passe
                            </label>
                            <input type="password"
                                   class="form-control form-control-lg"
                                   id="password"
                                   name="password"
                                   required
                                   autocomplete="current-password">
                        </div>

                        <button type="submit"
                                id="loginButton"
                                class="btn btn-primary btn-lg w-100">
                            Se connecter
                        </button>

                    </form>

                    <p class="text-center mt-4 mb-0">
                        Vous n'avez pas encore de compte ?
                        <a href="<?= e(appUrl('register.php')) ?>">
                            Inscrivez-vous
                        </a>
                    </p>

                </div>
            </div>

        </div>
    </div>
</main>

<script>
    window.JUKA_BASE_URL = <?= json_encode(BASE_URL) ?>;
</script>
<script src="<?= e(appUrl('assets/js/login.js')) ?>"></script>

</body>
</html>
