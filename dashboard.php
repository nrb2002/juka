<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$firstName = $_SESSION['first_name'] ?? 'Utilisateur';
$roles = $_SESSION['roles'] ?? [];

$isCandidate = in_array('candidate', $roles, true);
$isEmployer = in_array('employer', $roles, true);

$roleLabels = [];

if ($isCandidate) {
    $roleLabels[] = 'Candidat';
}

if ($isEmployer) {
    $roleLabels[] = 'Employeur';
}

?>

<!DOCTYPE html>
<html lang="fr" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tableau de bord | Juka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= e(appUrl('assets/css/style.css')) ?>">

    <link rel="stylesheet"
          href="<?= e(appUrl('assets/css/dashboard.css')) ?>">

    <script src="<?= e(appUrl('assets/js/dashboard.js')) ?>" defer></script>
</head>

<body>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="juka-sidebar" id="jukaSidebar">

    <div class="sidebar-brand">
        <a href="<?= e(appUrl('dashboard.php')) ?>">
            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="juka-logo"
            >
        </a>
    </div>

    <div class="sidebar-content">

        <div class="sidebar-section-title">
            Général
        </div>

        <a href="<?= e(appUrl('dashboard.php')) ?>"
           class="sidebar-link active">
            <i class="bi bi-grid"></i>
            <span>Tableau de bord</span>
        </a>

        <?php if ($isCandidate): ?>

            <div class="sidebar-section-title">
                Espace candidat
            </div>

            <a href="<?= e(appUrl('candidate/profile.php')) ?>"
               class="sidebar-link">
                <i class="bi bi-person"></i>
                <span>Mon profil</span>
            </a>

            <a href="<?= e(appUrl('candidate/import-cv.php')) ?>"
               class="sidebar-link">
                <i class="bi bi-file-earmark-arrow-up"></i>
                <span>Importer mon CV</span>
            </a>

            <a href="<?= e(appUrl('candidate/matches.php')) ?>"
               class="sidebar-link">
                <i class="bi bi-briefcase"></i>
                <span>Offres correspondantes</span>
            </a>

        <?php endif; ?>

        <?php if ($isEmployer): ?>

            <div class="sidebar-section-title">
                Espace employeur
            </div>

            <a href="<?= e(appUrl('employer/profile.php')) ?>"
               class="sidebar-link">
                <i class="bi bi-building"></i>
                <span>Profil entreprise</span>
            </a>

            <a href="<?= e(appUrl('employer/jobs.php')) ?>"
               class="sidebar-link">
                <i class="bi bi-card-list"></i>
                <span>Mes offres d'emploi</span>
            </a>

            <a href="<?= e(appUrl('employer/candidates.php')) ?>"
               class="sidebar-link">
                <i class="bi bi-people"></i>
                <span>Candidats correspondants</span>
            </a>

        <?php endif; ?>

    </div>

    <div class="sidebar-footer">

        <button type="button"
                class="theme-toggle"
                id="sidebarThemeToggle">

            <span class="theme-toggle-label">
                <i class="bi bi-moon-stars me-2"
                   id="sidebarThemeIcon"></i>

                <span id="sidebarThemeLabel">Mode sombre</span>
            </span>

            <i class="bi bi-arrow-left-right"></i>

        </button>

        <button type="button"
                class="sidebar-logout"
                data-juka-logout>

            <i class="bi bi-box-arrow-right"></i>
            <span>Déconnexion</span>

        </button>

    </div>

</aside>

<!-- Main content -->
<main class="dashboard-main">

    <!-- Mobile header -->
    <header class="mobile-header">

        <button type="button"
                class="mobile-menu-button"
                id="mobileMenuButton"
                aria-label="Ouvrir le menu"
                aria-expanded="false">

            <i class="bi bi-list"></i>

        </button>

        <a href="<?= e(appUrl('dashboard.php')) ?>">
            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="mobile-logo"
            >
        </a>

        <button type="button"
                class="mobile-theme-button"
                id="mobileThemeToggle"
                aria-label="Changer le thème">

            <i class="bi bi-moon-stars"
               id="mobileThemeIcon"></i>

        </button>

    </header>

    <!-- Desktop topbar -->
    <header class="dashboard-topbar">

        <div>
            <span class="breadcrumb-label">
                Juka / Tableau de bord
            </span>
        </div>

        <div class="topbar-user">

            <span class="fw-semibold">
                <?= e($firstName) ?>
            </span>

            <button type="button"
                    class="desktop-theme-button"
                    id="desktopThemeToggle"
                    aria-label="Changer le thème">

                <i class="bi bi-moon-stars"
                   id="desktopThemeIcon"></i>

            </button>

        </div>

    </header>

    <!-- Welcome -->
    <section class="dashboard-welcome">

        <h1>
            Bonjour, <?= e($firstName) ?> !
        </h1>

        <p>
            Bienvenue dans votre espace personnel Juka.
            Retrouvez ici vos principales activités.
        </p>

    </section>

    <!-- Dashboard cards -->
    <section class="row g-4">

        <!-- Account -->
        <div class="col-md-6 col-xl-4">

            <div class="dashboard-card">

                <div class="dashboard-card-icon">
                    <i class="bi bi-person-badge"></i>
                </div>

                <h5>Mon compte</h5>

                <p>Type de compte :</p>

                <div class="d-flex flex-wrap gap-2">

                    <?php foreach ($roleLabels as $role): ?>

                        <span class="badge bg-primary">
                            <?= e($role) ?>
                        </span>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

        <!-- Candidate -->
        <?php if ($isCandidate): ?>

            <div class="col-md-6 col-xl-4">

                <div class="dashboard-card">

                    <div class="dashboard-card-icon">
                        <i class="bi bi-person-workspace"></i>
                    </div>

                    <h5>Mon espace candidat</h5>

                    <p>
                        Gérez votre profil professionnel et votre CV,
                        et découvrez les offres correspondant à votre profil.
                    </p>

                    <div class="dashboard-card-actions">

                        <a href="<?= e(appUrl('candidate/profile.php')) ?>"
                           class="btn btn-primary">
                            Mon profil
                        </a>

                        <a href="<?= e(appUrl('candidate/import-cv.php')) ?>"
                           class="btn btn-outline-primary">
                            Importer mon CV
                        </a>

                        <a href="<?= e(appUrl('candidate/matches.php')) ?>"
                           class="btn btn-outline-primary">
                            Voir les offres correspondantes
                        </a>

                    </div>

                </div>

            </div>

        <?php endif; ?>

        <!-- Employer -->
        <?php if ($isEmployer): ?>

            <div class="col-md-6 col-xl-4">

                <div class="dashboard-card">

                    <div class="dashboard-card-icon">
                        <i class="bi bi-building"></i>
                    </div>

                    <h5>Mon espace employeur</h5>

                    <p>
                        Gérez votre entreprise, vos offres d'emploi
                        et les candidats correspondants.
                    </p>

                    <div class="dashboard-card-actions">

                        <a href="<?= e(appUrl('employer/profile.php')) ?>"
                           class="btn btn-primary">
                            Mon profil entreprise
                        </a>

                        <a href="<?= e(appUrl('employer/jobs.php')) ?>"
                           class="btn btn-outline-primary">
                            Gérer mes offres
                        </a>

                        <a href="<?= e(appUrl('employer/candidates.php')) ?>"
                           class="btn btn-outline-primary">
                            Voir les candidats
                        </a>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </section>

</main>

<!-- Logout confirmation modal -->
<div class="modal fade"
     id="logoutModal"
     tabindex="-1"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 rounded-4 shadow">

            <div class="modal-body text-center p-4">

                <div class="mb-3">
                    <span class="fs-1 text-warning">
                        <i class="bi bi-box-arrow-right"></i>
                    </span>
                </div>

                <h5 class="fw-bold">
                    Voulez-vous vous déconnecter ?
                </h5>

                <p class="text-muted mb-4">
                    Vous devrez vous reconnecter pour accéder à votre espace Juka.
                </p>

                <div class="d-flex justify-content-center gap-2">

                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Annuler
                    </button>

                    <button type="button"
                            class="btn btn-danger"
                            id="confirmLogout">
                        Oui, me déconnecter
                    </button>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    window.JUKA_BASE_URL = <?= json_encode(BASE_URL) ?>;
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap.min.js"></script>

<script>
    window.JUKA_BASE_URL = <?= json_encode(BASE_URL) ?>;
    window.JUKA_CSRF_TOKEN = <?= json_encode(csrfToken()) ?>;
</script>

<script src="<?= e(appUrl('assets/js/logout.js')) ?>"></script>

</body>
</html>