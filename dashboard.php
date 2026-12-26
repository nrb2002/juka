<?php

require_once __DIR__ . '/includes/bootstrap.php';

// Protect the dashboard.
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
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon espace | Juka</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= e(appUrl('assets/css/style.css')) ?>">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
    <div class="container">

        <a class="navbar-brand fw-bold fs-3"
           href="<?= e(appUrl()) ?>">
            <img
                src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                alt="Juka"
                class="juka-logo"
                width="96"
            >
        </a>

        <button 
            class="btn btn-outline-danger btn-sm"
            id="logoutButton"
            data-juka-logout >
            Déconnexion
        </button>

    </div>
</nav>

<main class="container py-5">

    <div class="mb-5">
        <h1 class="fw-bold">
            Bonjour, <?= e($firstName) ?> !
        </h1>

        <p class="text-muted">
            Bienvenue dans votre espace personnel Juka.
        </p>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-3">
                        Mon compte
                    </h5>

                    <p class="text-muted mb-2">
                        Type de compte :
                    </p>

                    <div class="d-flex flex-wrap gap-2">
                        <?php foreach ($roleLabels as $role): ?>
                            <span class="badge bg-primary">
                                <?= e($role) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>

                </div>
            </div>
        </div>

        <?php if ($isCandidate): ?>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Espace candidat</h5>
                    <p class="text-muted">
                        Votre profil professionnel et votre CV seront
                        disponibles ici.
                    </p>
                    <span class="badge bg-secondary">
                        Bientôt disponible
                    </span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($isEmployer): ?>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Espace employeur</h5>
                    <p class="text-muted">
                        Vous pourrez publier des offres et trouver
                        des candidats ici.
                    </p>
                    <span class="badge bg-secondary">
                        Bientôt disponible
                    </span>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

</main>

<!-- Logout confirmation modal -->
    <div class="modal fade" id="logoutModal"
        tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">

                <div class="modal-body text-center p-4">

                    <div class="mb-3">
                        <span class="fs-1 text-warning">↗</span>
                    </div>

                    <h5 class="fw-bold">Voulez-vous vous déconnecter ?</h5>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        window.JUKA_BASE_URL = <?= json_encode(BASE_URL) ?>;
    </script>

    <script src="<?= e(appUrl('assets/js/logout.js')) ?>"></script>

</body>
</html>
