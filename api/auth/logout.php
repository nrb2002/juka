<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Method not allowed.'
    ], 405);
}

// Read JSON input
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid request data.'
    ], 400);
}

// Verify CSRF token
if (!verifyCsrfToken($data['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid security token.'
    ], 403);
}

// Destroy authenticated session
logoutUser();

jsonResponse([
    'success' => true,
    'message' => 'Logout successful.'
]);