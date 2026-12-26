<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ], 405);
}

// Lire les données JSON.
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    jsonResponse([
        'success' => false,
        'message' => 'Données de requête invalides.'
    ], 400);
}

// Vérifier le token CSRF.
if (!verifyCsrfToken($data['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Votre session a expiré. Veuillez actualiser la page.'
    ], 403);
}

// Détruire la session utilisateur.
logoutUser();

jsonResponse([
    'success' => true,
    'message' => 'Vous avez été déconnecté avec succès.',
    'redirect' => appUrl('login.php')
]);
