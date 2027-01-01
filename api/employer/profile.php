<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

requireRole('employer');

$userId = (int) currentUserId();

// GET: Retrieve employer profile.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    try {
        $stmt = $pdo->prepare("
            SELECT *
            FROM employer_profiles
            WHERE user_id = ?
            LIMIT 1
        ");

        $stmt->execute([$userId]);

        jsonResponse([
            'success' => true,
            'profile' => $stmt->fetch() ?: null
        ]);

    } catch (PDOException $e) {
        error_log('Employer profile GET error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer le profil de l’organisation.'
        ], 500);
    }
}

// Only GET and POST are allowed.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}

// CSRF validation.
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    jsonResponse([
        'success' => false,
        'message' => 'Jeton de sécurité invalide.'
    ], 403);
}

// Collect form data.
$companyName = trim($_POST['company_name'] ?? '');
$description = trim($_POST['company_description'] ?? '');
$industry = trim($_POST['industry'] ?? '');
$province = trim($_POST['province'] ?? '');
$city = trim($_POST['city'] ?? '');
$email = trim($_POST['contact_email'] ?? '');
$phone = trim($_POST['contact_phone'] ?? '');
$website = trim($_POST['website'] ?? '');

// Required fields.
if (
    $companyName === '' ||
    $industry === '' ||
    $province === '' ||
    $city === '' ||
    $email === '' ||
    $phone === ''
) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez remplir tous les champs obligatoires.'
    ], 422);
}

// Length validation.
if (
    mb_strlen($companyName) > 190 ||
    mb_strlen($industry) > 150 ||
    mb_strlen($province) > 100 ||
    mb_strlen($city) > 100 ||
    mb_strlen($email) > 190 ||
    mb_strlen($phone) > 30
) {
    jsonResponse([
        'success' => false,
        'message' => 'Un ou plusieurs champs dépassent la longueur autorisée.'
    ], 422);
}

// Email validation.
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse([
        'success' => false,
        'message' => 'Adresse email invalide.'
    ], 422);
}

// Website validation.
if (
    $website !== '' &&
    (
        !filter_var($website, FILTER_VALIDATE_URL) ||
        !in_array(
            strtolower((string) parse_url($website, PHP_URL_SCHEME)),
            ['http', 'https'],
            true
        )
    )
) {
    jsonResponse([
        'success' => false,
        'message' => 'Adresse du site web invalide.'
    ], 422);
}

$website = $website === '' ? null : $website;

// Retrieve existing profile and logo.
$stmt = $pdo->prepare("
    SELECT id, company_logo
    FROM employer_profiles
    WHERE user_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);

$existingProfile = $stmt->fetch();

$oldLogo = $existingProfile['company_logo'] ?? null;
$newLogo = $oldLogo;

$uploadedLogoPath = null;

try {

    // Optional company logo upload.
    if (
        isset($_FILES['company_logo']) &&
        $_FILES['company_logo']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        $logo = $_FILES['company_logo'];

        if ($logo['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException(
                'Erreur lors du téléchargement du logo.'
            );
        }

        if ($logo['size'] > 2 * 1024 * 1024) {
            throw new RuntimeException(
                'Le logo ne doit pas dépasser 2 Mo.'
            );
        }

        if (!is_uploaded_file($logo['tmp_name'])) {
            throw new RuntimeException('Fichier logo invalide.');
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($logo['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            throw new RuntimeException(
                'Le logo doit être une image JPG, PNG ou WEBP.'
            );
        }

        if (getimagesize($logo['tmp_name']) === false) {
            throw new RuntimeException(
                'Le fichier envoyé n’est pas une image valide.'
            );
        }

        $uploadDirectory = __DIR__ . '/../../uploads/company-logos';

        if (
            !is_dir($uploadDirectory) &&
            !mkdir($uploadDirectory, 0755, true) &&
            !is_dir($uploadDirectory)
        ) {
            throw new RuntimeException(
                'Impossible de créer le dossier des logos.'
            );
        }

        $filename = bin2hex(random_bytes(16))
            . '.' . $allowedTypes[$mimeType];

        $destination = $uploadDirectory . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($logo['tmp_name'], $destination)) {
            throw new RuntimeException(
                'Impossible d’enregistrer le logo.'
            );
        }

        $uploadedLogoPath = $destination;
        $newLogo = 'uploads/company-logos/' . $filename;
    }

    // Save employer profile.
    $stmt = $pdo->prepare("
        INSERT INTO employer_profiles (
            user_id,
            company_name,
            company_logo,
            company_description,
            industry,
            province,
            city,
            contact_email,
            contact_phone,
            website
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)

        ON DUPLICATE KEY UPDATE
            company_name = VALUES(company_name),
            company_logo = VALUES(company_logo),
            company_description = VALUES(company_description),
            industry = VALUES(industry),
            province = VALUES(province),
            city = VALUES(city),
            contact_email = VALUES(contact_email),
            contact_phone = VALUES(contact_phone),
            website = VALUES(website)
    ");

    $stmt->execute([
        $userId,
        $companyName,
        $newLogo,
        $description !== '' ? $description : null,
        $industry,
        $province,
        $city,
        $email,
        $phone,
        $website
    ]);

    // Remove old logo only after successful database update.
    if (
        $uploadedLogoPath !== null &&
        $oldLogo !== null &&
        $oldLogo !== ''
    ) {
        $oldLogoPath = __DIR__ . '/../../' . $oldLogo;

        if (is_file($oldLogoPath)) {
            if (!unlink($oldLogoPath)) {
                error_log(
                    'Could not delete previous company logo: ' . $oldLogoPath
                );
            }
        }
    }

    // Queue matching recalculation for all published jobs.
    try {

        $profileStmt = $pdo->prepare("
            SELECT id
            FROM employer_profiles
            WHERE user_id = ?
            LIMIT 1
        ");

        $profileStmt->execute([$userId]);

        $employerProfileId = $profileStmt->fetchColumn();

        if ($employerProfileId) {

            $jobsStmt = $pdo->prepare("
                SELECT id
                FROM jobs
                WHERE employer_profile_id = ?
                  AND status = 'published'
            ");

            $jobsStmt->execute([(int) $employerProfileId]);

            $publishedJobs = $jobsStmt->fetchAll(PDO::FETCH_COLUMN);

            foreach ($publishedJobs as $jobId) {
                enqueueJobMatching($pdo, (int) $jobId);
            }
        }

    } catch (Throwable $queueError) {
        error_log(
            'Employer profile matching queue error: ' .
            $queueError->getMessage()
        );
    }

    // Return updated profile.
    $stmt = $pdo->prepare("
        SELECT *
        FROM employer_profiles
        WHERE user_id = ?
        LIMIT 1
    ");

    $stmt->execute([$userId]);

    jsonResponse([
        'success' => true,
        'message' => 'Profil de l’organisation enregistré avec succès.',
        'profile' => $stmt->fetch()
    ]);

} catch (Throwable $e) {

    // Remove newly uploaded logo if saving failed.
    if (
        $uploadedLogoPath !== null &&
        is_file($uploadedLogoPath)
    ) {
        unlink($uploadedLogoPath);
    }

    error_log('Employer profile error: ' . $e->getMessage());

    $message = $e instanceof RuntimeException
        ? $e->getMessage()
        : 'Impossible d’enregistrer le profil de l’organisation.';

    jsonResponse([
        'success' => false,
        'message' => $message
    ], 500);
}
