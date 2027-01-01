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

// GET: Retrieve candidate education records
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT id, institution, degree, field_of_study,
                   start_date, end_date, description
            FROM candidate_education
            WHERE user_id = :user_id
            ORDER BY start_date DESC, id DESC
        ");

        $stmt->execute(['user_id' => $userId]);

        jsonResponse([
            'success' => true,
            'education' => $stmt->fetchAll()
        ]);

    } catch (PDOException $e) {
        error_log('Education GET error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer les formations.'
        ], 500);
    }
}

// POST: Create, update or delete an education record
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
        $educationId = filter_var(
            $_POST['education_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$educationId || $educationId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Formation invalide.'
            ], 422);
        }

        try {
            $stmt = $pdo->prepare("
                DELETE FROM candidate_education
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'id' => $educationId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Formation introuvable.'
                ], 404);
            }

            // Queue matching recalculation after deletion.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Education DELETE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Formation supprimée.'
            ]);

        } catch (PDOException $e) {
            error_log('Education DELETE error: ' . $e->getMessage());

            jsonResponse([
                'success' => false,
                'message' => 'Impossible de supprimer cette formation.'
            ], 500);
        }
    }

    // SAVE: Create or update
    $educationId = null;

    if (!empty($_POST['education_id'])) {
        $educationId = filter_var(
            $_POST['education_id'],
            FILTER_VALIDATE_INT
        );

        if (!$educationId || $educationId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant de formation invalide.'
            ], 422);
        }
    }

    $institution = trim($_POST['institution'] ?? '');
    $degree = trim($_POST['degree'] ?? '');
    $fieldOfStudy = trim($_POST['field_of_study'] ?? '');
    $startDate = trim($_POST['start_date'] ?? '');
    $endDate = trim($_POST['end_date'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (
        $institution === '' ||
        $degree === '' ||
        $fieldOfStudy === '' ||
        $startDate === ''
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez remplir les champs obligatoires.'
        ], 422);
    }

    if (
        mb_strlen($institution) > 190 ||
        mb_strlen($degree) > 150 ||
        mb_strlen($fieldOfStudy) > 150
    ) {
        jsonResponse([
            'success' => false,
            'message' => 'Certains champs dépassent la longueur autorisée.'
        ], 422);
    }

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

    if ($endDate !== '' && !$validDate($endDate)) {
        jsonResponse([
            'success' => false,
            'message' => 'La date de fin est invalide.'
        ], 422);
    }

    if ($endDate !== '' && $endDate < $startDate) {
        jsonResponse([
            'success' => false,
            'message' => 'La date de fin doit être postérieure à la date de début.'
        ], 422);
    }

    try {
        if ($educationId) {
            // Update only the connected candidate's record
            $stmt = $pdo->prepare("
                UPDATE candidate_education
                SET institution = :institution,
                    degree = :degree,
                    field_of_study = :field_of_study,
                    start_date = :start_date,
                    end_date = :end_date,
                    description = :description
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'institution' => $institution,
                'degree' => $degree,
                'field_of_study' => $fieldOfStudy,
                'start_date' => $startDate,
                'end_date' => $endDate !== '' ? $endDate : null,
                'description' => $description,
                'id' => $educationId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {
                $check = $pdo->prepare("
                    SELECT id FROM candidate_education
                    WHERE id = :id AND user_id = :user_id
                ");

                $check->execute([
                    'id' => $educationId,
                    'user_id' => $userId
                ]);

                if (!$check->fetch()) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'Formation introuvable.'
                    ], 404);
                }
            }

            // Queue matching recalculation after update.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Education UPDATE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Formation mise à jour.'
            ]);

        } else {
            // Create a new education record
            $stmt = $pdo->prepare("
                INSERT INTO candidate_education (
                    user_id,
                    institution,
                    degree,
                    field_of_study,
                    start_date,
                    end_date,
                    description
                ) VALUES (
                    :user_id,
                    :institution,
                    :degree,
                    :field_of_study,
                    :start_date,
                    :end_date,
                    :description
                )
            ");

            $stmt->execute([
                'user_id' => $userId,
                'institution' => $institution,
                'degree' => $degree,
                'field_of_study' => $fieldOfStudy,
                'start_date' => $startDate,
                'end_date' => $endDate !== '' ? $endDate : null,
                'description' => $description
            ]);

            // Queue matching recalculation after insertion.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Education INSERT matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Formation ajoutée avec succès.',
                'education_id' => (int) $pdo->lastInsertId()
            ], 201);
        }

    } catch (PDOException $e) {
        error_log('Education SAVE error: ' . $e->getMessage());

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
