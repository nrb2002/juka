<?php
require_once __DIR__ . '/includes/bootstrap.php';

$isAuthenticated = isLoggedIn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Juka - Trouvez votre prochaine opportunité</title>

    <meta name="description"
          content="Juka connecte les talents et les entreprises en République démocratique du Congo.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="<?= e(appUrl('assets/css/style.css')) ?>">
</head>

<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3" href="<?= e(appUrl()) ?>">
            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="juka-logo"
                width="192"
            >
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="#accueil">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#fonctionnement">Comment ça marche</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#entreprises">Entreprises</a>
                </li>
            </ul>

            <div class="d-flex gap-2 mt-3 mt-lg-0">

                <?php if ($isAuthenticated): ?>

                    <a href="<?= e(appUrl('dashboard.php')) ?>"
                       class="btn btn-primary">
                        Mon espace
                    </a>

                <?php else: ?>

                    <a href="<?= e(appUrl('login.php')) ?>"
                       class="btn btn-outline-primary">
                        Connexion
                    </a>

                    <a href="<?= e(appUrl('register.php')) ?>"
                       class="btn btn-primary">
                        S'inscrire
                    </a>

                <?php endif; ?>

            </div>
        </div>
    </div>
</nav>

<!-- Hero section -->
<section class="hero-section" id="accueil">
    <div class="container">
        <div class="row align-items-center min-vh-75 py-5">

            <div class="col-lg-7">

                <span class="badge bg-primary-subtle text-primary mb-3">
                    L'emploi commence ici
                </span>

                <h1 class="display-4 fw-bold mb-4">
                    Votre talent mérite
                    <span class="text-primary">la bonne opportunité.</span>
                </h1>

                <p class="lead text-secondary mb-4">
                    Juka connecte les chercheurs d'emploi aux entreprises
                    en RDC. Découvrez des opportunités qui correspondent
                    à vos compétences et à vos ambitions.
                </p>

                <div class="d-flex flex-wrap gap-3">

                    <a href="<?= e(appUrl('register.php')) ?>"
                       class="btn btn-primary btn-lg">
                        Voir les dernières offres d'emploi
                    </a>

                    <a href="<?= e(appUrl('dashboard.php')) ?>"
                       class="btn btn-outline-dark btn-lg">
                        Accéder à mon espace membre
                    </a>

                </div>

            </div>

            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="hero-card p-4 shadow-sm">

                    <div class="d-flex align-items-center mb-4">
                        <div class="hero-icon me-3">✦</div>
                        <div>
                            <h5 class="mb-1">Votre prochaine étape</h5>
                            <p class="text-secondary mb-0">
                                Commencez votre parcours professionnel.
                            </p>
                        </div>
                    </div>

                    <div class="opportunity-item mb-3">
                        <span class="text-primary">01</span>
                        <div>
                            <strong>Créez votre profil</strong>
                            <p class="text-secondary mb-0 small">
                                Présentez vos compétences et expériences.
                            </p>
                        </div>
                    </div>

                    <div class="opportunity-item mb-3">
                        <span class="text-primary">02</span>
                        <div>
                            <strong>Découvrez les opportunités</strong>
                            <p class="text-secondary mb-0 small">
                                Trouvez les offres adaptées à votre profil.
                            </p>
                        </div>
                    </div>

                    <div class="opportunity-item">
                        <span class="text-primary">03</span>
                        <div>
                            <strong>Connectez-vous aux recruteurs</strong>
                            <p class="text-secondary mb-0 small">
                                Faites avancer votre carrière.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- How it works -->
<section class="py-5 bg-light" id="fonctionnement">
    <div class="container py-4">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Comment fonctionne Juka ?</h2>
            <p class="text-secondary">
                Une plateforme simple pour rapprocher les talents et les entreprises.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card h-100 p-4 bg-white">
                    <div class="feature-icon">👤</div>
                    <h5 class="fw-bold mt-3">Pour les candidats</h5>
                    <p class="text-secondary">
                        Créez votre profil, ajoutez votre CV et découvrez
                        les offres qui correspondent à vos compétences.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card h-100 p-4 bg-white">
                    <div class="feature-icon">🏢</div>
                    <h5 class="fw-bold mt-3">Pour les entreprises</h5>
                    <p class="text-secondary">
                        Publiez vos offres d'emploi et identifiez
                        les candidats qui répondent à vos besoins.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card h-100 p-4 bg-white">
                    <div class="feature-icon">🎯</div>
                    <h5 class="fw-bold mt-3">Un meilleur matching</h5>
                    <p class="text-secondary">
                        Juka rapproche les profils et les offres
                        selon les compétences et les critères recherchés.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Employers -->
<section class="py-5" id="entreprises">
    <div class="container py-4">
        <div class="employer-banner p-5 text-center">

            <h2 class="fw-bold mb-3">
                Vous recrutez en RDC ?
            </h2>

            <p class="mb-4">
                Trouvez les talents dont votre entreprise a besoin.
            </p>

            <a href="<?= e(appUrl('register.php')) ?>"
               class="btn btn-light btn-lg">
                Rejoindre Juka
            </a>

        </div>
    </div>
</section>

<!-- Footer -->
<footer class="py-4 bg-dark text-white">
    <div class="container text-center">
        <img
            src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
            alt="Juka by Congo Empire"
            style="width: 170px; height: auto;"
            class="mb-3"
            width="96"
        >
        <p class="text-white-50 mb-2">
            Connecter les talents aux opportunités.
        </p>
        <small class="text-white-50">
            &copy; <?= date('Y') ?> Juka. Tous droits réservés.
        </small>
        <small class="text-white-50">
            Dévelopé par 
            <a href="congoempire.org">
                Congo Empire
            </a>
        </small>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(appUrl('assets/js/app.js')) ?>"></script>

</body>
</html>
