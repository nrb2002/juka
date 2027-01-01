<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

requireRole('candidate');

$userId = currentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT
                desired_position,
                employment_status,
                preferred_province,
                preferred_city,
                preferred_contract_type
            FROM candidate_preferences
            WHERE user_id = :user_id
            LIMIT 1
        ");

        $stmt->execute(['user_id' => $userId]);

        jsonResponse([
            'success' => true,
            'preferences' => $stmt->fetch() ?: null
        ]);

    } catch (PDOException $e) {
        error_log('Preferences GET error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer vos préférences.'
        ], 500);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        jsonResponse([
            'success' => false,
            'message' => 'Jeton de sécurité invalide.'
        ], 403);
    }

    $desiredPosition = trim($_POST['desired_position'] ?? '');
    $employmentStatus = trim($_POST['employment_status'] ?? '');
    $preferredProvince = trim($_POST['preferred_province'] ?? '');
    $preferredCity = trim($_POST['preferred_city'] ?? '');
    $preferredContractType = trim($_POST['preferred_contract_type'] ?? '');

    $allowedEmploymentStatuses = [
        'Employed',
        'Unemployed',
        'Self-employed',
        'Student'
    ];

    $allowedContractTypes = [
        'Full-time',
        'Part-time',
        'Temporary',
        'Internship',
        'Freelance'
    ];

    if ($desiredPosition === '' || mb_strlen($desiredPosition) > 150) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez indiquer le poste recherché (150 caractères maximum).'
        ], 422);
    }

    if (!in_array($employmentStatus, $allowedEmploymentStatuses, true)) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez sélectionner votre situation professionnelle.'
        ], 422);
    }

    if ($preferredProvince !== '' && mb_strlen($preferredProvince) > 100) {
        jsonResponse([
            'success' => false,
            'message' => 'Le nom de la province est trop long.'
        ], 422);
    }

    if ($preferredCity !== '' && mb_strlen($preferredCity) > 100) {
        jsonResponse([
            'success' => false,
            'message' => 'Le nom de la ville est trop long.'
        ], 422);
    }

    if (!in_array($preferredContractType, $allowedContractTypes, true)) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez sélectionner un type de contrat.'
        ], 422);
    }

    try {
        $stmt = $pdo->prepare("
            INSERT INTO candidate_preferences (
                user_id,
                desired_position,
                employment_status,
                preferred_province,
                preferred_city,
                preferred_contract_type
            ) VALUES (
                :user_id,
                :desired_position,
                :employment_status,
                :preferred_province,
                :preferred_city,
                :preferred_contract_type
            )
            ON DUPLICATE KEY UPDATE
                desired_position = VALUES(desired_position),
                employment_status = VALUES(employment_status),
                preferred_province = VALUES(preferred_province),
                preferred_city = VALUES(preferred_city),
                preferred_contract_type = VALUES(preferred_contract_type)
        ");

        $stmt->execute([
            'user_id' => $userId,
            'desired_position' => $desiredPosition,
            'employment_status' => $employmentStatus,
            'preferred_province' => $preferredProvince !== '' ? $preferredProvince : null,
            'preferred_city' => $preferredCity !== '' ? $preferredCity : null,
            'preferred_contract_type' => $preferredContractType
        ]);

        // Queue matching recalculation after successful update.
        try {
            enqueueCandidateMatching($pdo, (int) $userId);
        } catch (Throwable $queueError) {
            error_log(
                'Candidate preferences matching queue error: ' .
                $queueError->getMessage()
            );
        }

        jsonResponse([
            'success' => true,
            'message' => 'Vos préférences ont été enregistrées avec succès.'
        ]);

    } catch (PDOException $e) {
        error_log('Preferences POST error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible d’enregistrer vos préférences.'
        ], 500);
    }
}

jsonResponse([
    'success' => false,
    'message' => 'Méthode HTTP non autorisée.'
], 405);
