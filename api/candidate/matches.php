<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('candidate');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode non autorisée.'
    ], 405);
}

try {

    $candidateUserId = (int) currentUserId();

    $stmt = $pdo->prepare("
        SELECT
            jm.id AS match_id,
            jm.job_id,
            jm.match_score,
            jm.skills_score,
            jm.experience_score,
            jm.education_score,
            jm.field_score,
            jm.languages_score,
            jm.location_score,
            jm.calculated_at,

            j.job_title,
            j.province,
            j.city,

            ep.company_name

        FROM job_matches jm

        INNER JOIN jobs j
            ON j.id = jm.job_id

        INNER JOIN employer_profiles ep
            ON ep.id = j.employer_profile_id

        WHERE jm.candidate_user_id = :candidate_id
          AND jm.match_status = 'qualified'
          AND jm.match_score >= 60
          AND j.status = 'published'

        ORDER BY
            jm.match_score DESC,
            jm.calculated_at DESC
    ");

    $stmt->execute([
        'candidate_id' => $candidateUserId
    ]);

    $matches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($matches as &$match) {

        $match['match_score'] = (float) $match['match_score'];

        $match['skills_score'] = (float) $match['skills_score'];
        $match['experience_score'] = (float) $match['experience_score'];
        $match['education_score'] = (float) $match['education_score'];
        $match['field_score'] = (float) $match['field_score'];
        $match['languages_score'] = (float) $match['languages_score'];
        $match['location_score'] = (float) $match['location_score'];

    }

    unset($match);

    jsonResponse([
        'success' => true,
        'total' => count($matches),
        'matches' => $matches
    ]);

} catch (Throwable $exception) {

    error_log(
        '[Juka Candidate Matches] ' .
        $exception->getMessage()
    );

    jsonResponse([
        'success' => false,
        'message' => 'Impossible de récupérer les offres correspondantes.'
    ], 500);
}
