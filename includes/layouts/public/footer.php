<footer class="landing-footer">

    <div class="container">

        <div class="row g-4 align-items-start">

            <div class="col-lg-5">

                <a href="<?= e(appUrl()) ?>" class="footer-brand">
                    <img
                        src="<?= e(appUrl('assets/images/juka-logo.png')) ?>"
                        alt="Juka"
                        class="footer-logo">
                </a>

                <p class="footer-description">
                    Connecter les talents aux opportunités.
                    Construire ensemble un avenir professionnel
                    plus prometteur en RDC.
                </p>

            </div>

            <div class="col-6 col-lg-3">

                <h5>Découvrir</h5>

                <ul class="footer-links">
                    <li><a href="<?= e(appUrl()) ?>#accueil">Accueil</a></li>
                    <li><a href="<?= e(appUrl()) ?>#avantages">Pourquoi Juka ?</a></li>
                    <li><a href="<?= e(appUrl()) ?>#fonctionnement">Comment ça marche</a></li>
                    <li><a href="<?= e(appUrl()) ?>#entreprises">Entreprises</a></li>
                </ul>

            </div>

            <div class="col-6 col-lg-4">

                <h5>Votre espace</h5>

                <ul class="footer-links">

                    <?php if (isLoggedIn()): ?>

                        <li>
                            <a href="<?= e(appUrl('dashboard.php')) ?>">
                                Mon espace membre
                            </a>
                        </li>

                    <?php else: ?>

                        <li>
                            <a href="<?= e(appUrl('register.php')) ?>">
                                Créer un compte
                            </a>
                        </li>

                        <li>
                            <a href="<?= e(appUrl('login.php')) ?>">
                                Connexion
                            </a>
                        </li>

                    <?php endif; ?>

                </ul>

            </div>

        </div>

        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y') ?> Juka.
                Tous droits réservés.
            </p>

            <p>
                Développé par
                <a
                    href="https://congoempire.org/"
                    target="_blank"
                    rel="noopener noreferrer">
                    Congo Empire
                </a>
            </p>

        </div>

    </div>

</footer>