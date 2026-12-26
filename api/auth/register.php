<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

// Only POST requests are accepted.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ], 405);
}

// Read JSON request.
$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input)) {
    jsonResponse([
        'success' => false,
        'message' => 'Requête invalide.'
    ], 400);
}

// Validate CSRF token.
if (!verifyCsrfToken($input['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Votre session a expiré. Veuillez actualiser la page.'
    ], 403);
}

// Retrieve and normalize fields.
$firstName = trim($input['first_name'] ?? '');
$lastName = trim($input['last_name'] ?? '');
$email = strtolower(trim($input['email'] ?? ''));
$phone = trim($input['phone'] ?? '');
$password = $input['password'] ?? '';
$passwordConfirmation = $input['password_confirmation'] ?? '';
$roles = $input['roles'] ?? [];

// Validate required fields.
if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez remplir tous les champs obligatoires.'
    ], 422);
}

if (mb_strlen($firstName) > 100 || mb_strlen($lastName) > 100) {
    jsonResponse([
        'success' => false,
        'message' => 'Le prénom ou le nom est trop long.'
    ], 422);
}

// Validate email.
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez saisir une adresse e-mail valide.'
    ], 422);
}

// Validate phone.
if (strlen($phone) > 30) {
    jsonResponse([
        'success' => false,
        'message' => 'Le numéro de téléphone est trop long.'
    ], 422);
}

// Validate password.
if (strlen($password) < 10) {
    jsonResponse([
        'success' => false,
        'message' => 'Le mot de passe doit contenir au moins 10 caractères.'
    ], 422);
}

if ($password !== $passwordConfirmation) {
    jsonResponse([
        'success' => false,
        'message' => 'Les mots de passe ne correspondent pas.'
    ], 422);
}

// Validate selected roles.
if (!is_array($roles)) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez sélectionner un type de compte valide.'
    ], 422);
}

$allowedRoles = ['candidate', 'employer'];
$roles = array_values(array_unique($roles));

if (empty($roles) || count(array_diff($roles, $allowedRoles)) > 0) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez sélectionner au moins un rôle valide.'
    ], 422);
}

try {
    // Check whether email already exists.
    $check = $pdo->prepare(
        'SELECT id FROM users WHERE email = :email LIMIT 1'
    );

    $check->execute(['email' => $email]);

    if ($check->fetch()) {
        jsonResponse([
            'success' => false,
            'message' => 'Cette adresse e-mail est déjà utilisée.'
        ], 409);
    }

    // Hash password.
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    if ($passwordHash === false) {
        throw new RuntimeException('Password hashing failed.');
    }

    $pdo->beginTransaction();

    // Create user.
    $stmt = $pdo->prepare(
        'INSERT INTO users
        (first_name, last_name, email, phone, password_hash, status)
        VALUES
        (:first_name, :last_name, :email, :phone, :password_hash, :status)'
    );

    $stmt->execute([
        'first_name' => $firstName,
        'last_name' => $lastName,
        'email' => $email,
        'phone' => $phone !== '' ? $phone : null,
        'password_hash' => $passwordHash,
        'status' => 'active'
    ]);

    $userId = (int) $pdo->lastInsertId();

    // Assign selected roles.
    $roleQuery = $pdo->prepare(
        'SELECT id FROM roles WHERE name = :name LIMIT 1'
    );

    $roleInsert = $pdo->prepare(
        'INSERT INTO user_roles (user_id, role_id)
         VALUES (:user_id, :role_id)'
    );

    foreach ($roles as $role) {
        $roleQuery->execute(['name' => $role]);
        $roleId = $roleQuery->fetchColumn();

        if (!$roleId) {
            throw new RuntimeException('Required role not found.');
        }

        $roleInsert->execute([
            'user_id' => $userId,
            'role_id' => $roleId
        ]);
    }

    $pdo->commit();

    // Start authenticated session.
    session_regenerate_id(true);

    $_SESSION['user_id'] = $userId;
    $_SESSION['first_name'] = $firstName;
    $_SESSION['roles'] = $roles;

    // Rotate CSRF token after authentication.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    jsonResponse([
        'success' => true,
        'message' => 'Votre compte a été créé avec succès.',
        'redirect' => appUrl('dashboard.php')
    ], 201);

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Handle a duplicate email race condition.
    if ($e->getCode() === '23000') {
        jsonResponse([
            'success' => false,
            'message' => 'Cette adresse e-mail est déjà utilisée.'
        ], 409);
    }

    error_log('Juka registration database error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Une erreur est survenue lors de la création du compte.'
    ], 500);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Juka registration error: ' . $e->getMessage());

    jsonResponse([
        'success' => false,
        'message' => 'Une erreur est survenue lors de la création du compte.'
    ], 500);
}
