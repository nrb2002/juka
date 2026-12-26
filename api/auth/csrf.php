<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Methode non- autorisée.'
    ], 405);
}

jsonResponse([
    'success' => true,
    'csrf_token' => csrfToken()
]);