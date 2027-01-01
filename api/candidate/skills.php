<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

requireRole('candidate');

$userId = currentUserId();

/*
|--------------------------------------------------------------------------
| GET — Retrieve candidate skills
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    try {
        $stmt = $pdo->prepare("
            SELECT
                id,
                skill_name,
                proficiency
            FROM candidate_skills
            WHERE user_id = :user_id
            ORDER BY skill_name ASC
        ");

        $stmt->execute([
            'user_id' => $userId
        ]);

        $skills = $stmt->fetchAll();

        jsonResponse([
            'success' => true,
            'skills' => $skills
        ]);

    } catch (PDOException $e) {
        error_log('Skills GET error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer les compétences.'
        ], 500);
    }
}

/*
|--------------------------------------------------------------------------
| POST — Create, update or delete a skill
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
        jsonResponse([
            'success' => false,
            'message' => 'Jeton de sécurité invalide. Veuillez actualiser la page.'
        ], 403);
    }

    $action = $_POST['action'] ?? '';

    /*
    |--------------------------------------------------------------------------
    | DELETE — Remove a skill
    |--------------------------------------------------------------------------
    */

    if ($action === 'delete') {

        $skillId = filter_var(
            $_POST['skill_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$skillId || $skillId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Compétence invalide.'
            ], 422);
        }

        try {
            $stmt = $pdo->prepare("
                DELETE FROM candidate_skills
                WHERE id = :id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'id' => $skillId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Compétence introuvable.'
                ], 404);
            }

            // Queue matching recalculation after deletion.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Skills DELETE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Compétence supprimée avec succès.'
            ]);

        } catch (PDOException $e) {
            error_log('Skills DELETE error: ' . $e->getMessage());

            jsonResponse([
                'success' => false,
                'message' => 'Impossible de supprimer cette compétence.'
            ], 500);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE / UPDATE — Validate skill data
    |--------------------------------------------------------------------------
    */

    $skillId = null;

    if (!empty($_POST['skill_id'])) {
        $skillId = filter_var(
            $_POST['skill_id'],
            FILTER_VALIDATE_INT
        );

        if (!$skillId || $skillId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant de compétence invalide.'
            ], 422);
        }
    }

    $skillName = trim($_POST['skill_name'] ?? '');
    $proficiency = trim($_POST['proficiency'] ?? '');

    if ($skillName === '') {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez saisir une compétence.'
        ], 422);
    }

    if (mb_strlen($skillName) > 150) {
        jsonResponse([
            'success' => false,
            'message' => 'Le nom de la compétence ne doit pas dépasser 150 caractères.'
        ], 422);
    }

    $allowedProficiency = [
        'Débutant',
        'Intermédiaire',
        'Avancé',
        'Expert'
    ];

    if (!in_array($proficiency, $allowedProficiency, true)) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez sélectionner un niveau de maîtrise valide.'
        ], 422);
    }

    try {

        /*
        |--------------------------------------------------------------------------
        | UPDATE — Modify an existing skill
        |--------------------------------------------------------------------------
        */

        if ($skillId) {

            $stmt = $pdo->prepare("
                UPDATE candidate_skills
                SET
                    skill_name = :skill_name,
                    proficiency = :proficiency
                WHERE id = :id
                AND user_id = :user_id
            ");

            $stmt->execute([
                'skill_name' => $skillName,
                'proficiency' => $proficiency,
                'id' => $skillId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {

                $check = $pdo->prepare("
                    SELECT id
                    FROM candidate_skills
                    WHERE id = :id
                    AND user_id = :user_id
                ");

                $check->execute([
                    'id' => $skillId,
                    'user_id' => $userId
                ]);

                if (!$check->fetch()) {
                    jsonResponse([
                        'success' => false,
                        'message' => 'Compétence introuvable.'
                    ], 404);
                }
            }

            // Queue matching recalculation after update.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Skills UPDATE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Compétence modifiée avec succès.'
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CREATE — Add a new skill
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            INSERT INTO candidate_skills (
                user_id,
                skill_name,
                proficiency
            ) VALUES (
                :user_id,
                :skill_name,
                :proficiency
            )
        ");

        $stmt->execute([
            'user_id' => $userId,
            'skill_name' => $skillName,
            'proficiency' => $proficiency
        ]);

        // Queue matching recalculation after insertion.
        try {
            enqueueCandidateMatching($pdo, (int) $userId);
        } catch (Throwable $queueError) {
            error_log(
                'Skills INSERT matching queue error: ' .
                $queueError->getMessage()
            );
        }

        jsonResponse([
            'success' => true,
            'message' => 'Compétence ajoutée avec succès.',
            'skill_id' => (int) $pdo->lastInsertId()
        ]);

    } catch (PDOException $e) {

        error_log('Skills POST error: ' . $e->getMessage());

        if ($e->getCode() === '23000') {
            jsonResponse([
                'success' => false,
                'message' => 'Cette compétence existe déjà dans votre profil.'
            ], 409);
        }

        jsonResponse([
            'success' => false,
            'message' => 'Une erreur est survenue lors de l’enregistrement de la compétence.'
        ], 500);
    }
}

/*
|--------------------------------------------------------------------------
| Unsupported HTTP method
|--------------------------------------------------------------------------
*/

jsonResponse([
    'success' => false,
    'message' => 'Méthode HTTP non autorisée.'
], 405);
