<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

requireRole('candidate');

$userId = currentUserId();

if (!$userId) {
    jsonResponse([
        'success' => false,
        'message' => 'Session invalide.'
    ], 401);
}

// GET: Retrieve professional experiences
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT
                id,
                company_name,
                job_title,
                location,
                start_date,
                end_date,
                is_current,
                description
            FROM candidate_experience
            WHERE user_id = :user_id
            ORDER BY start_date DESC, id DESC
        ");

        $stmt->execute(['user_id' => $userId]);

        jsonResponse([
            'success' => true,
            'experiences' => $stmt->fetchAll()
        ]);

    } catch (PDOException $e) {
        error_log('Experience GET error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer les expériences professionnelles.'
        ], 500);
    }
}

// POST: Create, update or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        jsonResponse([
            'success' => false,
            'message' => 'Jeton de sécurité invalide.'
        ], 403);
    }

    $action = $_POST['action'] ?? 'save';

    // DELETE
    if ($action === 'delete') {
        $experienceId = filter_var(
            $_POST['experience_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$experienceId || $experienceId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Expérience invalide.'
            ], 422);
        }

        try {
            $stmt = $pdo->prepare("
                DELETE FROM candidate_experience
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'id' => $experienceId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Expérience introuvable.'
                ], 404);
            }

            // Queue matching recalculation after deletion.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Experience DELETE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Expérience supprimée avec succès.'
            ]);

        } catch (PDOException $e) {
            error_log('Experience DELETE error: ' . $e->getMessage());

            jsonResponse([
                'success' => false,
                'message' => 'Impossible de supprimer cette expérience.'
            ], 500);
        }
    }

    // SAVE: Create or update
    $experienceId = null;

    if (!empty($_POST['experience_id'])) {
        $experienceId = filter_var(
            $_POST['experience_id'],
            FILTER_VALIDATE_INT
        );

        if (!$experienceId || $experienceId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant d’expérience invalide.'
            ], 422);
        }
    }

    $companyName = trim($_POST['company_name'] ?? '');
    $jobTitle = trim($_POST['job_title'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $startDate = trim($_POST['start_date'] ?? '');
    $endDate = trim($_POST['end_date'] ?? '');
    $isCurrentRaw = $_POST['is_current'] ?? '0';
    $description = trim($_POST['description'] ?? '');

    // Validate required fields
    if (
        $companyName === '' ||
        $jobTitle === '' ||
        $startDate === ''
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez remplir les champs obligatoires.'
        ], 422);
    }

    if (
        mb_strlen($companyName) > 190 ||
        mb_strlen($jobTitle) > 150 ||
        mb_strlen($location) > 190
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Certains champs dépassent la longueur autorisée.'
        ], 422);
    }

    // Validate current position value
    if (!in_array((string) $isCurrentRaw, ['0', '1'], true)) {
        jsonResponse([
            'success' => false,
            'message' => 'Valeur du poste actuel invalide.'
        ], 422);
    }

    $isCurrent = (int) $isCurrentRaw;

    // Validate dates
    $validDate = static function (string $date): bool {
        $parsed = DateTime::createFromFormat('!Y-m-d', $date);

        return $parsed && $parsed->format('Y-m-d') === $date;
    };

    if (!$validDate($startDate)) {
        jsonResponse([
            'success' => false,
            'message' => 'La date de début est invalide.'
        ], 422);
    }

    if ($isCurrent === 1) {
        // An ongoing position cannot have an end date
        $endDate = null;
    } else {
        if ($endDate === '') {
            $endDate = null;
        } elseif (!$validDate($endDate)) {
            jsonResponse([
                'success' => false,
                'message' => 'La date de fin est invalide.'
            ], 422);
        }

        if ($endDate !== null && $endDate < $startDate) {
            jsonResponse([
                'success' => false,
                'message' => 'La date de fin doit être postérieure à la date de début.'
            ], 422);
        }
    }

    try {
        if ($experienceId) {
            // Update only the connected candidate's experience
            $stmt = $pdo->prepare("
                UPDATE candidate_experience
                SET
                    company_name = :company_name,
                    job_title = :job_title,
                    location = :location,
                    start_date = :start_date,
                    end_date = :end_date,
                    is_current = :is_current,
                    description = :description
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'company_name' => $companyName,
                'job_title' => $jobTitle,
                'location' => $location,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_current' => $isCurrent,
                'description' => $description,
                'id' => $experienceId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {
                $check = $pdo->prepare("
                    SELECT id
                    FROM candidate_experience
                    WHERE id = :id AND user_id = :user_id
                ");

                $check->execute([
                    'id' => $experienceId,
                    'user_id' => $userId
                ]);

                if (!$check->fetch()) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'Expérience introuvable.'
                    ], 404);
                }
            }

            // Queue matching recalculation after update.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Experience UPDATE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Expérience mise à jour avec succès.'
            ]);

        } else {
            // Create new experience
            $stmt = $pdo->prepare("
                INSERT INTO candidate_experience (
                    user_id,
                    company_name,
                    job_title,
                    location,
                    start_date,
                    end_date,
                    is_current,
                    description
                ) VALUES (
                    :user_id,
                    :company_name,
                    :job_title,
                    :location,
                    :start_date,
                    :end_date,
                    :is_current,
                    :description
                )
            ");

            $stmt->execute([
                'user_id' => $userId,
                'company_name' => $companyName,
                'job_title' => $jobTitle,
                'location' => $location,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'is_current' => $isCurrent,
                'description' => $description
            ]);

            // Queue matching recalculation after insertion.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Experience INSERT matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Expérience ajoutée avec succès.',
                'experience_id' => (int) $pdo->lastInsertId()
            ], 201);
        }

    } catch (PDOException $e) {
        error_log('Experience SAVE error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Une erreur est survenue lors de l’enregistrement.'
        ], 500);
    }
}

jsonResponse([
    'success' => false,
    'message' => 'Méthode HTTP non autorisée.'
], 405);
