<?php

require_once __DIR__ . '/includes/bootstrap.php';

$isAuthenticated = isLoggedIn();

$dashboardUrl = appUrl('dashboard.php');
$loginUrl = appUrl('login.php');
$registerUrl = appUrl('register.php');

$primaryActionUrl = $isAuthenticated ? $dashboardUrl : $registerUrl;
$primaryActionLabel = $isAuthenticated ? 'Accéder à mon espace' : 'Créer mon compte';

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Juka | Le talent rencontre l'opportunité</title>

    <meta name="description"
        content="Juka connecte les talents et les entreprises en République démocratique du Congo. Créez votre profil professionnel et découvrez de nouvelles opportunités.">

    <meta name="theme-color" content="#07558F">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="<?= e(appUrl('assets/css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(appUrl('assets/css/landing.css')) ?>">
</head>

<body class="landing-page">

    <!-- ==========================================
     NAVIGATION
========================================== -->

    <?php require_once __DIR__ . '/includes/layouts/public/nav.php'; ?>


    <!-- ==========================================
     HERO
========================================== -->

    <main>

        <section class="landing-hero" id="accueil">

            <div class="hero-decoration hero-decoration-one"></div>
            <div class="hero-decoration hero-decoration-two"></div>

            <div class="container position-relative">

                <div class="row align-items-center g-5">

                    <div class="col-lg-6">

                        <div class="hero-content">

                            <div class="hero-eyebrow">
                                <span class="hero-eyebrow-dot"></span>
                                <span>La plateforme de l'emploi en RDC</span>
                            </div>

                            <h1 class="hero-title">
                                Vos talents méritent
                                <span>de grandes opportunités.</span>
                            </h1>

                            <p class="hero-description">
                                Donnez une nouvelle dimension à votre carrière.
                                Juka rapproche les meilleurs talents des meilleures entreprises et vous
                                aide à découvrir les opportunités qui correspondent le mieux
                                à votre profil.
                            </p>

                            <div class="hero-actions">

                                <a href="<?= e($primaryActionUrl) ?>"
                                    class="btn btn-juka-primary btn-lg">
                                    <?= e($primaryActionLabel) ?>
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </a>

                                <?php if (!$isAuthenticated): ?>

                                    <a href="<?= e($loginUrl) ?>"
                                        class="hero-secondary-link">
                                        J'ai déjà un compte
                                        <i class="bi bi-chevron-right ms-1"></i>
                                    </a>

                                <?php endif; ?>

                            </div>

                            <div class="hero-trust">

                                <div class="hero-trust-icon">
                                    <i class="bi bi-shield-check"></i>
                                </div>

                                <p>
                                    Un espace professionnel pour construire
                                    votre avenir.
                                </p>

                            </div>

                        </div>

                    </div>


                    <!-- Visual presentation -->

                    <div class="col-lg-6">

                        <div class="hero-visual">

                            <div class="hero-visual-glow"></div>

                            <div class="career-card">

                                <div class="career-card-top">

                                    <div>
                                        <span class="career-card-label">
                                            VOTRE PARCOURS
                                        </span>

                                        <h4>Votre prochaine étape commence ici.</h4>
                                    </div>

                                    <div class="career-card-symbol">
                                        <i class="bi bi-stars"></i>
                                    </div>

                                </div>


                                <div class="career-profile">

                                    <div class="career-avatar">
                                        <i class="bi bi-person-fill"></i>
                                    </div>

                                    <div class="career-profile-info">
                                        <strong>Votre profil professionnel</strong>
                                        <span>Compétences · Expériences · Formation</span>
                                    </div>

                                    <div class="career-profile-check">
                                        <i class="bi bi-check-lg"></i>
                                    </div>

                                </div>


                                <div class="career-steps">

                                    <div class="career-step">

                                        <div class="career-step-number">
                                            01
                                        </div>

                                        <div class="career-step-content">
                                            <strong>Créez votre profil</strong>
                                            <span>Présentez votre parcours et vos compétences.</span>
                                        </div>

                                        <i class="bi bi-check-circle-fill career-step-check"></i>

                                    </div>


                                    <div class="career-step">

                                        <div class="career-step-number">
                                            02
                                        </div>

                                        <div class="career-step-content">
                                            <strong>Découvrez votre potentiel</strong>
                                            <span>Identifiez les opportunités adaptées à votre profil.</span>
                                        </div>

                                        <i class="bi bi-arrow-up-right career-step-arrow"></i>

                                    </div>


                                    <div class="career-step">

                                        <div class="career-step-number">
                                            03
                                        </div>

                                        <div class="career-step-content">
                                            <strong>Avancez dans votre carrière</strong>
                                            <span>Entrez en contact avec les recruteurs.</span>
                                        </div>

                                        <i class="bi bi-arrow-up-right career-step-arrow"></i>

                                    </div>

                                </div>


                                <div class="career-card-bottom">

                                    <div class="career-card-bottom-icon">
                                        <i class="bi bi-bullseye"></i>
                                    </div>

                                    <div>
                                        <strong>Un meilleur rapprochement</strong>
                                        <span>Les compétences au cœur du recrutement.</span>
                                    </div>

                                </div>

                            </div>


                            <div class="floating-note floating-note-top">
                                <div class="floating-note-icon">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </div>

                                <div>
                                    <strong>Votre potentiel</strong>
                                    <span>Votre prochaine opportunité</span>
                                </div>
                            </div>


                            <div class="floating-note floating-note-bottom">
                                <div class="floating-note-icon floating-note-icon-gold">
                                    <i class="bi bi-briefcase-fill"></i>
                                </div>

                                <div>
                                    <strong>Talents & entreprises</strong>
                                    <span>Un même espace professionnel</span>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ==========================================
     VALUE PROPOSITION
========================================== -->

        <section class="landing-benefits" id="avantages">

            <div class="container">

                <div class="section-heading text-center">

                    <span class="section-eyebrow">
                        POURQUOI JUKA ?
                    </span>

                    <h2>
                        Plus qu'une plateforme d'emploi.
                        <span>Un tremplin pour votre avenir.</span>
                    </h2>

                    <p>
                        Juka met la technologie au service des talents
                        et du recrutement en République démocratique du Congo.
                    </p>

                </div>


                <div class="row g-4">

                    <div class="col-md-6 col-lg-4">

                        <div class="benefit-card">

                            <div class="benefit-icon benefit-icon-blue">
                                <i class="bi bi-person-vcard"></i>
                            </div>

                            <h4>Un profil qui vous représente</h4>

                            <p>
                                Présentez vos compétences, vos expériences et
                                votre parcours dans un profil professionnel
                                accessible aux recruteurs autorisés.
                            </p>

                        </div>

                    </div>


                    <div class="col-md-6 col-lg-4">

                        <div class="benefit-card">

                            <div class="benefit-icon benefit-icon-gold">
                                <i class="bi bi-bullseye"></i>
                            </div>

                            <h4>Des opportunités pertinentes</h4>

                            <p>
                                Découvrez des offres rapprochées de votre profil
                                grâce à un système qui prend en compte vos
                                compétences et vos qualifications.
                            </p>

                        </div>

                    </div>


                    <div class="col-md-6 col-lg-4">

                        <div class="benefit-card">

                            <div class="benefit-icon benefit-icon-cyan">
                                <i class="bi bi-buildings"></i>
                            </div>

                            <h4>Un lien avec les entreprises</h4>

                            <p>
                                Facilitez les échanges entre les chercheurs
                                d'emploi et les organisations à la recherche
                                de nouveaux talents.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ==========================================
     HOW IT WORKS
========================================== -->

        <section class="landing-process" id="fonctionnement">

            <div class="container">

                <div class="row align-items-center g-5">

                    <div class="col-lg-5">

                        <div class="process-intro">

                            <span class="section-eyebrow">
                                SIMPLE ET ACCESSIBLE
                            </span>

                            <h2>
                                Trois étapes pour
                                <span>aller plus loin.</span>
                            </h2>

                            <p>
                                Votre parcours professionnel mérite un espace
                                qui vous aide à avancer. Avec Juka, tout commence
                                par un profil.
                            </p>

                            <a href="<?= e($primaryActionUrl) ?>"
                                class="btn btn-juka-primary">
                                <?= e($primaryActionLabel) ?>
                                <i class="bi bi-arrow-right ms-2"></i>
                            </a>

                        </div>

                    </div>


                    <div class="col-lg-7">

                        <div class="process-list">

                            <div class="process-item">

                                <div class="process-number">
                                    01
                                </div>

                                <div class="process-item-content">
                                    <h4>Inscrivez-vous</h4>

                                    <p>
                                        Créez votre compte et choisissez votre
                                        espace professionnel.
                                    </p>
                                </div>

                                <div class="process-item-icon">
                                    <i class="bi bi-person-plus"></i>
                                </div>

                            </div>


                            <div class="process-item">

                                <div class="process-number">
                                    02
                                </div>

                                <div class="process-item-content">
                                    <h4>Complétez votre profil</h4>

                                    <p>
                                        Ajoutez vos compétences, votre expérience
                                        et vos qualifications pour mieux valoriser
                                        votre candidature.
                                    </p>
                                </div>

                                <div class="process-item-icon">
                                    <i class="bi bi-file-earmark-person"></i>
                                </div>

                            </div>


                            <div class="process-item">

                                <div class="process-number">
                                    03
                                </div>

                                <div class="process-item-content">
                                    <h4>Accédez aux opportunités</h4>

                                    <p>
                                        Consultez les offres accessibles aux
                                        candidats membres et découvrez les
                                        correspondances avec votre profil.
                                    </p>
                                </div>

                                <div class="process-item-icon">
                                    <i class="bi bi-rocket-takeoff"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ==========================================
     EMPLOYERS
========================================== -->

        <section class="landing-employers" id="entreprises">

            <div class="container">

                <div class="employer-banner">

                    <div class="employer-decoration"></div>

                    <div class="row align-items-center position-relative g-4">

                        <div class="col-lg-8">

                            <span class="employer-eyebrow">
                                ESPACE ENTREPRISES
                            </span>

                            <h2>
                                Les meilleurs talents sont ceux qui font
                                grandir les entreprises.
                            </h2>

                            <p>
                                Vous recrutez en RDC ? Rejoignez Juka, publiez
                                vos offres et identifiez des profils correspondant
                                aux besoins de votre organisation.
                            </p>

                        </div>


                        <div class="col-lg-4 text-lg-end">

                            <a href="<?= e($isAuthenticated ? $dashboardUrl : $registerUrl) ?>"
                                class="btn btn-light btn-lg employer-cta">

                                <?= $isAuthenticated ? 'Accéder à mon espace' : 'Rejoindre Juka' ?>

                                <i class="bi bi-arrow-right ms-2"></i>

                            </a>

                            <?php if (!$isAuthenticated): ?>

                                <p class="employer-login-link">
                                    Déjà membre ?
                                    <a href="<?= e($loginUrl) ?>">Se connecter</a>
                                </p>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        <!-- ==========================================
     FINAL CTA
========================================== -->

        <section class="landing-final-cta">

            <div class="container text-center">

                <span class="section-eyebrow">
                    VOTRE PARCOURS VERS UNE PLUS GRANDE AUTONOMIE COMMENCE MAINTENANT
                </span>

                <h2>
                    Levez-vous.
                    <span>Travaillez pour accomplir votre plein potentiel. </span>
                </h2>

                <p>
                    Créez votre espace Juka et donnez à votre parcours
                    professionnel de nouvelles possibilités.
                </p>

                <a href="<?= e($primaryActionUrl) ?>"
                    class="btn btn-juka-primary btn-lg">

                    <?= e($primaryActionLabel) ?>

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>

        </section>

    </main>


    <!-- ==========================================
     FOOTER
========================================== -->

    <?php require_once __DIR__ . '/includes/layouts/public/footer.php'; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="<?= e(appUrl('assets/js/app.js')) ?>"></script>

</body>

</html>