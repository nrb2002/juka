<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Method not allowed.'
    ], 405);
}

if (!isLoggedIn()) {
    jsonResponse([
        'success' => false,
        'authenticated' => false,
        'message' => 'Not authenticated.'
    ], 401);
}

jsonResponse([
    'success' => true,
    'authenticated' => true,
    'user' => [
        'id' => currentUserId(),
        'first_name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'roles' => $_SESSION['user_roles'] ?? []
    ]
]);