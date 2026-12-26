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

// Validate input
$email = is_string($data['email'] ?? null)
    ? strtolower(trim($data['email']))
    : '';

$password = is_string($data['password'] ?? null)
    ? $data['password']
    : '';

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $password === ''
) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid email or password.'
    ], 422);
}

try {
    // Find user
    $stmt = $pdo->prepare(
        'SELECT id, first_name, last_name, email, password_hash, status
         FROM users
         WHERE email = ?
         LIMIT 1'
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // Verify credentials
    if (
        !$user ||
        !password_verify($password, $user['password_hash']) ||
        $user['status'] !== 'active'
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Invalid email or password.'
        ], 401);
    }

    // Prevent session fixation
    session_regenerate_id(true);

    // Load user roles
    $roleStmt = $pdo->prepare(
        'SELECT r.name
         FROM roles r
         INNER JOIN user_roles ur ON ur.role_id = r.id
         WHERE ur.user_id = ?'
    );

    $roleStmt->execute([$user['id']]);
    $roles = $roleStmt->fetchAll(PDO::FETCH_COLUMN);

    // Store authenticated user in session
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['first_name'] = $user['first_name'];
    $_SESSION['last_name'] = $user['last_name'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['roles'] = $roles;

    // Update last login
    $updateStmt = $pdo->prepare(
        'UPDATE users SET last_login_at = NOW() WHERE id = ?'
    );

    $updateStmt->execute([$user['id']]);

    jsonResponse([
        'success' => true,
        'message' => 'Connexion réussie!',
        'user' => [
            'id' => (int) $user['id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email'],
            'roles' => $roles
        ]
    ]);

} catch (Throwable $e) {
    error_log('Juka login error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Unable to log in. Please try again.'
    ], 500);
}