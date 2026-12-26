<?php

require_once __DIR__ . '/includes/bootstrap.php';

requireAuth();

echo '<h2>Test des rôles Juka</h2>';

echo '<p>Utilisateur ID : ' . currentUserId() . '</p>';

echo '<p>Candidat : ' .
    (hasRole('candidate') ? 'OUI' : 'NON') .
    '</p>';

echo '<p>Employeur : ' .
    (hasRole('employer') ? 'OUI' : 'NON') .
    '</p>';
