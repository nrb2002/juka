<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

requireRole('candidate');

$userId = currentUserId();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT id, language_name, proficiency
            FROM candidate_languages
            WHERE user_id = :user_id
            ORDER BY language_name ASC
        ");

        $stmt->execute(['user_id' => $userId]);

        jsonResponse([
            'success' => true,
            'languages' => $stmt->fetchAll()
        ]);

    } catch (PDOException $e) {
        error_log('Languages GET error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de récupérer les langues.'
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

    $action = $_POST['action'] ?? '';

    // DELETE
    if ($action === 'delete') {
        $languageId = filter_var(
            $_POST['language_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$languageId || $languageId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant de langue invalide.'
            ], 422);
        }

        try {
            $stmt = $pdo->prepare("
                DELETE FROM candidate_languages
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'id' => $languageId,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() === 0) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Langue introuvable.'
                ], 404);
            }

            // Queue matching recalculation after deletion.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Languages DELETE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Langue supprimée avec succès.'
            ]);

        } catch (PDOException $e) {
            error_log('Languages DELETE error: ' . $e->getMessage());

            jsonResponse([
                'success' => false,
                'message' => 'Impossible de supprimer cette langue.'
            ], 500);
        }
    }

    // CREATE / UPDATE
    $languageId = null;

    if (!empty($_POST['language_id'])) {
        $languageId = filter_var(
            $_POST['language_id'],
            FILTER_VALIDATE_INT
        );

        if (!$languageId || $languageId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant de langue invalide.'
            ], 422);
        }
    }

    $languageName = trim($_POST['language_name'] ?? '');
    $proficiency = trim($_POST['proficiency'] ?? '');

    if ($languageName === '' || mb_strlen($languageName) > 100) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez saisir une langue valide (100 caractères maximum).'
        ], 422);
    }

    $allowedLevels = [
        'Basic',
        'Intermediate',
        'Advanced',
        'Fluent',
        'Native'
    ];

    if (!in_array($proficiency, $allowedLevels, true)) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez sélectionner un niveau valide.'
        ], 422);
    }

    try {
        if ($languageId) {
            $stmt = $pdo->prepare("
                UPDATE candidate_languages
                SET language_name = :language_name,
                    proficiency = :proficiency
                WHERE id = :id AND user_id = :user_id
            ");

            $stmt->execute([
                'language_name' => $languageName,
                'proficiency' => $proficiency,
                'id' => $languageId,
                'user_id' => $userId
            ]);

            $check = $pdo->prepare("
                SELECT id FROM candidate_languages
                WHERE id = :id AND user_id = :user_id
            ");

            $check->execute([
                'id' => $languageId,
                'user_id' => $userId
            ]);

            if (!$check->fetch()) {
                jsonResponse([
                    'success' => false,
                    'message' => 'Langue introuvable.'
                ], 404);
            }

            // Queue matching recalculation after update.
            try {
                enqueueCandidateMatching($pdo, (int) $userId);
            } catch (Throwable $queueError) {
                error_log(
                    'Languages UPDATE matching queue error: ' .
                    $queueError->getMessage()
                );
            }

            jsonResponse([
                'success' => true,
                'message' => 'Langue modifiée avec succès.'
            ]);
        }

        $stmt = $pdo->prepare("
            INSERT INTO candidate_languages
                (user_id, language_name, proficiency)
            VALUES
                (:user_id, :language_name, :proficiency)
        ");

        $stmt->execute([
            'user_id' => $userId,
            'language_name' => $languageName,
            'proficiency' => $proficiency
        ]);

        // Queue matching recalculation after insertion.
        try {
            enqueueCandidateMatching($pdo, (int) $userId);
        } catch (Throwable $queueError) {
            error_log(
                'Languages INSERT matching queue error: ' .
                $queueError->getMessage()
            );
        }

        jsonResponse([
            'success' => true,
            'message' => 'Langue ajoutée avec succès.',
            'language_id' => (int) $pdo->lastInsertId()
        ]);

    } catch (PDOException $e) {
        error_log('Languages POST error: ' . $e->getMessage());

        if ($e->getCode() === '23000') {
            jsonResponse([
                'success' => false,
                'message' => 'Cette langue existe déjà dans votre profil.'
            ], 409);
        }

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
