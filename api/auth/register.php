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

// Validate CSRF token
if (!verifyCsrfToken($data['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid security token.'
    ], 403);
}

// Collect and validate fields
$firstName = is_string($data['first_name'] ?? null)
    ? trim($data['first_name'])
    : '';

$lastName = is_string($data['last_name'] ?? null)
    ? trim($data['last_name'])
    : '';

$email = is_string($data['email'] ?? null)
    ? strtolower(trim($data['email']))
    : '';

$phone = is_string($data['phone'] ?? null)
    ? trim($data['phone'])
    : '';

$password = is_string($data['password'] ?? null)
    ? $data['password']
    : '';

$roles = $data['roles'] ?? [];

if (
    $firstName === '' ||
    $lastName === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($password) < 10 ||
    !is_array($roles) ||
    empty($roles)
) {
    jsonResponse([
        'success' => false,
        'message' => 'Please provide valid registration details.'
    ], 422);
}

// Validate requested roles
$allowedRoles = ['candidate', 'employer'];

$roles = array_values(array_unique($roles));

if (count(array_diff($roles, $allowedRoles)) > 0) {
    jsonResponse([
        'success' => false,
        'message' => 'Invalid user role.'
    ], 422);
}

try {
    $pdo->beginTransaction();

    // Check whether email already exists
    $stmt = $pdo->prepare(
        'SELECT id FROM users WHERE email = ? LIMIT 1'
    );
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        jsonResponse([
            'success' => false,
            'message' => 'This email address is already registered.'
        ], 409);
    }

    // Create user
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        'INSERT INTO users
        (first_name, last_name, email, phone, password_hash)
        VALUES (?, ?, ?, ?, ?)'
    );

    $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $phone !== '' ? $phone : null,
        $passwordHash
    ]);

    $userId = (int) $pdo->lastInsertId();

    // Assign selected roles
    $roleStmt = $pdo->prepare(
        'SELECT id FROM roles WHERE name = ? LIMIT 1'
    );

    $assignStmt = $pdo->prepare(
        'INSERT INTO user_roles (user_id, role_id) VALUES (?, ?)'
    );

    foreach ($roles as $role) {
        $roleStmt->execute([$role]);
        $roleId = $roleStmt->fetchColumn();

        if (!$roleId) {
            throw new RuntimeException('Role not found.');
        }

        $assignStmt->execute([$userId, $roleId]);
    }

    $pdo->commit();

    jsonResponse([
        'success' => true,
        'message' => 'Account created successfully.'
    ], 201);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Juka registration error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Unable to create your account.'
    ], 500);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Juka registration error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Unable to create your account.'
    ], 500);
}