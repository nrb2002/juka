<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}

$jobId = filter_input(INPUT_GET, 'job_id', FILTER_VALIDATE_INT);

if (!$jobId || $jobId < 1) {
    jsonResponse([
        'success' => false,
        'message' => 'Identifiant de l’offre invalide.'
    ], 422);
}

$stmt = $pdo->prepare("
    SELECT
        j.*,
        ep.company_name,
        ep.company_logo,
        ep.company_description,
        ep.industry,
        ep.province AS company_province,
        ep.city AS company_city,
        ep.website
    FROM jobs j
    INNER JOIN employer_profiles ep
        ON ep.id = j.employer_profile_id
    WHERE j.id = ?
    AND j.status = 'published'
    AND (
        j.application_deadline IS NULL
        OR j.application_deadline >= CURDATE()
    )
    LIMIT 1
");

$stmt->execute([$jobId]);

$job = $stmt->fetch();

if (!$job) {
    jsonResponse([
        'success' => false,
        'message' => 'Cette offre n’est plus disponible.'
    ], 404);
}


// Required skills.
$stmt = $pdo->prepare("
    SELECT skill_name
    FROM job_skills
    WHERE job_id = ?
    ORDER BY skill_name
");

$stmt->execute([$jobId]);

$job['skills'] = array_column(
    $stmt->fetchAll(),
    'skill_name'
);


// Required languages.
$stmt = $pdo->prepare("
    SELECT language_name, proficiency
    FROM job_languages
    WHERE job_id = ?
    ORDER BY language_name
");

$stmt->execute([$jobId]);

$job['languages'] = $stmt->fetchAll();

jsonResponse([
    'success' => true,
    'job' => $job
]);
