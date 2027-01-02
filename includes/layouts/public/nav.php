<?php

$isAuthenticated = isLoggedIn();

$dashboardUrl = appUrl('dashboard.php');
$loginUrl = appUrl('login.php');
$registerUrl = appUrl('register.php');

?>

<nav class="navbar navbar-expand-lg landing-navbar sticky-top">
    <div class="container">

        <a class="navbar-brand" href="<?= e(appUrl()) ?>" aria-label="Accueil Juka">
            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="juka-logo">
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">

            <ul class="navbar-nav mx-auto landing-nav-links">
                <li class="nav-item">
                    <a class="nav-link" href="<?= e(appUrl()) ?>#accueil">Accueil</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= e(appUrl()) ?>#avantages">Pourquoi Juka ?</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= e(appUrl()) ?>#fonctionnement">Comment ça marche</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?= e(appUrl()) ?>#entreprises">Entreprises</a>
                </li>
            </ul>

            <div class="landing-nav-actions">

                <?php if ($isAuthenticated): ?>

                    <a href="<?= e($dashboardUrl) ?>" class="btn btn-juka-primary">
                        Mon espace
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                <?php else: ?>

                    <a href="<?= e($loginUrl) ?>" class="btn btn-juka-outline">
                        Connexion
                    </a>

                    <a href="<?= e($registerUrl) ?>" class="btn btn-juka-primary">
                        Créer un compte
                        <i class="bi bi-arrow-right ms-2"></i>
                    </a>

                <?php endif; ?>

            </div>

        </div>
    </div>
</nav>