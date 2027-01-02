<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('candidate');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}

$candidateUserId = (int) currentUserId();

$rawJobId = $_GET['job_id'] ?? null;

$jobId = filter_var(
    $rawJobId,
    FILTER_VALIDATE_INT
);

if (!$jobId || $jobId < 1) {
    jsonResponse([
        'success' => false,
        'message' => 'Identifiant de l’offre invalide.'
    ], 422);
}

try {

    // Retrieve the published job only if it matches the candidate.
    $stmt = $pdo->prepare("
        SELECT
            j.id,
            j.job_title,
            j.job_description,
            j.responsibilities,
            j.qualifications,
            j.education_level,
            j.minimum_experience,
            j.province,
            j.city,
            j.employment_type,
            j.work_mode,
            j.salary_min,
            j.salary_max,
            j.salary_currency,
            j.application_deadline,
            j.published_at,
            ep.company_name,
            jm.match_score,
            jm.skills_score,
            jm.experience_score,
            jm.education_score,
            jm.field_score,
            jm.languages_score,
            jm.location_score,
            jm.calculated_at

        FROM jobs j

        INNER JOIN employer_profiles ep
            ON ep.id = j.employer_profile_id

        INNER JOIN job_matches jm
            ON jm.job_id = j.id

        WHERE j.id = ?
          AND j.status = 'published'
          AND jm.candidate_user_id = ?
          AND jm.match_status = 'qualified'
          AND jm.match_score >= 60

        LIMIT 1
    ");

    $stmt->execute([
        (int) $jobId,
        $candidateUserId
    ]);

    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        jsonResponse([
            'success' => false,
            'message' => 'Cette offre est introuvable ou ne fait pas partie de vos offres correspondantes.'
        ], 404);
    }


    // Retrieve required skills.
    $stmt = $pdo->prepare("
        SELECT skill_name
        FROM job_skills
        WHERE job_id = ?
        ORDER BY skill_name
    ");

    $stmt->execute([(int) $jobId]);

    $job['skills'] = array_column(
        $stmt->fetchAll(PDO::FETCH_ASSOC),
        'skill_name'
    );


    // Retrieve required languages.
    $stmt = $pdo->prepare("
        SELECT language_name, proficiency
        FROM job_languages
        WHERE job_id = ?
        ORDER BY language_name
    ");

    $stmt->execute([(int) $jobId]);

    $job['languages'] = $stmt->fetchAll(PDO::FETCH_ASSOC);


    jsonResponse([
        'success' => true,
        'job' => $job
    ]);

} catch (Throwable $e) {

    error_log(
        'Candidate job details error: ' . $e->getMessage()
    );

    jsonResponse([
        'success' => false,
        'message' => 'Impossible de charger les détails de cette offre.'
    ], 500);
}
