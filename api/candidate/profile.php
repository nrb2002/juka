
<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

// Only authenticated candidates can access this endpoint.
requireRole('candidate');

$userId = currentUserId();

if (!$userId) {
    jsonResponse([
        'success' => false,
        'message' => 'Authentification requise.'
    ], 401);
}

// GET: Retrieve candidate profile.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT
                u.first_name,
                u.last_name,
                u.email,
                u.phone,
                cp.professional_title,
                cp.profile_photo,
                cp.province,
                cp.city,
                cp.professional_summary,
                cp.years_experience,
                cp.availability
            FROM users u
            LEFT JOIN candidate_profiles cp
                ON cp.user_id = u.id
            WHERE u.id = :user_id
            LIMIT 1
        ");

        $stmt->execute(['user_id' => $userId]);

        $profile = $stmt->fetch();

        if (!$profile) {
            jsonResponse([
                'success' => false,
                'message' => 'Utilisateur introuvable.'
            ], 404);
        }

        jsonResponse([
            'success' => true,
            'profile' => $profile
        ]);

    } catch (PDOException $e) {
        error_log('Candidate profile retrieval error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer le profil.'
        ], 500);
    }
}

// POST: Create or update candidate profile.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? null;

    if (!verifyCsrfToken($token)) {
        jsonResponse([
            'success' => false,
            'message' => 'Jeton de sécurité invalide.'
        ], 403);
    }

    $professionalTitle = trim($_POST['professional_title'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $summary = trim($_POST['professional_summary'] ?? '');

    $yearsExperience = filter_var(
        $_POST['years_experience'] ?? 0,
        FILTER_VALIDATE_INT
    );

    $availability = trim($_POST['availability'] ?? '');

    if ($yearsExperience === false || $yearsExperience < 0 || $yearsExperience > 60) {
        jsonResponse([
            'success' => false,
            'message' => 'Nombre d’années d’expérience invalide.'
        ], 422);
    }

    if (
        mb_strlen($professionalTitle) > 150 ||
        mb_strlen($province) > 100 ||
        mb_strlen($city) > 100 ||
        mb_strlen($availability) > 50
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Certaines informations dépassent la longueur autorisée.'
        ], 422);
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO candidate_profiles (
                user_id,
                professional_title,
                province,
                city,
                professional_summary,
                years_experience,
                availability
            ) VALUES (
                :user_id,
                :professional_title,
                :province,
                :city,
                :professional_summary,
                :years_experience,
                :availability
            )
            ON DUPLICATE KEY UPDATE
                professional_title = VALUES(professional_title),
                province = VALUES(province),
                city = VALUES(city),
                professional_summary = VALUES(professional_summary),
                years_experience = VALUES(years_experience),
                availability = VALUES(availability)
        ");

        $stmt->execute([
            'user_id' => $userId,
            'professional_title' => $professionalTitle ?: null,
            'province' => $province ?: null,
            'city' => $city ?: null,
            'professional_summary' => $summary ?: null,
            'years_experience' => $yearsExperience,
            'availability' => $availability ?: null
        ]);

        // Queue a matching recalculation after a successful profile update.
        try {
            enqueueCandidateMatching($pdo, (int) $userId);
        } catch (Throwable $queueError) {
            error_log(
                'Candidate matching queue error: ' . $queueError->getMessage()
            );
        }

        jsonResponse([
            'success' => true,
            'message' => 'Profil enregistré avec succès.'
        ]);

    } catch (PDOException $e) {
        error_log('Candidate profile update error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible d’enregistrer le profil.'
        ], 500);
    }
}

jsonResponse([
    'success' => false,
    'message' => 'Méthode HTTP non autorisée.'
], 405);
