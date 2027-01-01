<?php

require_once __DIR__ . '/../../includes/bootstrap.php';
require_once __DIR__ . '/../../includes/matching-queue.php';

requireRole('employer');

$userId = (int) currentUserId();

// Retrieve employer profile.
$stmt = $pdo->prepare("
    SELECT id
    FROM employer_profiles
    WHERE user_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);

$employerProfileId = $stmt->fetchColumn();

if (!$employerProfileId) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez d’abord créer votre profil employeur.'
    ], 422);
}

$employerProfileId = (int) $employerProfileId;


// Retrieve a job belonging to the current employer.
function getEmployerJob(
    PDO $pdo,
    int $jobId,
    int $employerProfileId
): ?array {

    $stmt = $pdo->prepare("
        SELECT *
        FROM jobs
        WHERE id = ?
          AND employer_profile_id = ?
        LIMIT 1
    ");

    $stmt->execute([$jobId, $employerProfileId]);

    $job = $stmt->fetch();

    return $job ?: null;
}


// Decode JSON lists received from the form.
function decodeJobList(string $value, string $field): array
{
    if (trim($value) === '') {
        return [];
    }

    $decoded = json_decode($value, true);

    if (!is_array($decoded)) {
        throw new InvalidArgumentException(
            'Format invalide pour ' . $field . '.'
        );
    }

    return $decoded;
}


// Validate application deadline.
function validateJobDate(?string $date): bool
{
    if ($date === null || $date === '') {
        return true;
    }

    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    return $parsed !== false &&
        $parsed->format('Y-m-d') === $date;
}


// Add a job to the matching queue without interrupting job operations.
function queueJobMatchingSafely(PDO $pdo, int $jobId, string $context): void
{
    try {
        enqueueJobMatching($pdo, $jobId);

    } catch (Throwable $queueError) {
        error_log(
            $context . ': ' . $queueError->getMessage()
        );
    }
}


// GET: list jobs or retrieve one job.
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $requestedJobId = $_GET['job_id'] ?? null;

    if ($requestedJobId !== null && $requestedJobId !== '') {

        $jobId = filter_var(
            $requestedJobId,
            FILTER_VALIDATE_INT
        );

        if (!$jobId || $jobId < 1) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant de l’offre invalide.'
            ], 422);
        }

        $job = getEmployerJob(
            $pdo,
            (int) $jobId,
            $employerProfileId
        );

        if (!$job) {
            jsonResponse([
                'success' => false,
                'message' => 'Offre introuvable.'
            ], 404);
        }

        // Retrieve required skills.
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

        // Retrieve required languages.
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
    }

    // Retrieve all employer jobs.
    $stmt = $pdo->prepare("
        SELECT
            j.*,
            (
                SELECT COUNT(*)
                FROM job_skills js
                WHERE js.job_id = j.id
            ) AS skills_count,
            (
                SELECT COUNT(*)
                FROM job_languages jl
                WHERE jl.job_id = j.id
            ) AS languages_count
        FROM jobs j
        WHERE j.employer_profile_id = ?
        ORDER BY j.created_at DESC
    ");

    $stmt->execute([$employerProfileId]);

    jsonResponse([
        'success' => true,
        'jobs' => $stmt->fetchAll()
    ]);
}


// All other operations require POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}


// CSRF validation.
$csrfToken = $_POST['csrf_token'] ?? null;

if (!$csrfToken) {
    $input = json_decode(
        file_get_contents('php://input'),
        true
    );

    $csrfToken = $input['csrf_token'] ?? null;
}

if (!verifyCsrfToken($csrfToken)) {
    jsonResponse([
        'success' => false,
        'message' => 'Jeton de sécurité invalide.'
    ], 403);
}


$action = $_POST['action'] ?? 'save';

$rawJobId = $_POST['job_id'] ?? null;
$jobId = null;

if ($rawJobId !== null && $rawJobId !== '') {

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
}


// DELETE: remove a job.
if ($action === 'delete') {

    if (!$jobId) {
        jsonResponse([
            'success' => false,
            'message' => 'Identifiant de l’offre invalide.'
        ], 422);
    }

    try {
        $stmt = $pdo->prepare("
            DELETE FROM jobs
            WHERE id = ?
              AND employer_profile_id = ?
        ");

        $stmt->execute([
            $jobId,
            $employerProfileId
        ]);

        if ($stmt->rowCount() === 0) {
            jsonResponse([
                'success' => false,
                'message' => 'Offre introuvable ou accès refusé.'
            ], 404);
        }

        jsonResponse([
            'success' => true,
            'message' => 'Offre supprimée avec succès.'
        ]);

    } catch (PDOException $e) {
        error_log('Employer job DELETE error: ' . $e->getMessage());

        jsonResponse([
            'success' => false,
            'message' => 'Impossible de supprimer cette offre.'
        ], 500);
    }
}


// PUBLISH or CLOSE a job.
if (in_array($action, ['publish', 'close'], true)) {

    if (!$jobId) {
        jsonResponse([
            'success' => false,
            'message' => 'Identifiant de l’offre invalide.'
        ], 422);
    }

    $job = getEmployerJob(
        $pdo,
        (int) $jobId,
        $employerProfileId
    );

    if (!$job) {
        jsonResponse([
            'success' => false,
            'message' => 'Offre introuvable.'
        ], 404);
    }

    if ($action === 'publish') {

        $stmt = $pdo->prepare("
            UPDATE jobs
            SET status = 'published',
                published_at = COALESCE(published_at, NOW()),
                closed_at = NULL
            WHERE id = ?
              AND employer_profile_id = ?
        ");

        $stmt->execute([
            $jobId,
            $employerProfileId
        ]);

        queueJobMatchingSafely(
            $pdo,
            (int) $jobId,
            'Job publication matching queue error'
        );

        jsonResponse([
            'success' => true,
            'message' => 'Offre publiée avec succès.'
        ]);
    }

    // Close the job.
    $stmt = $pdo->prepare("
        UPDATE jobs
        SET status = 'closed',
            closed_at = NOW()
        WHERE id = ?
          AND employer_profile_id = ?
    ");

    $stmt->execute([
        $jobId,
        $employerProfileId
    ]);

    queueJobMatchingSafely(
        $pdo,
        (int) $jobId,
        'Job closure matching queue error'
    );

    jsonResponse([
        'success' => true,
        'message' => 'Offre clôturée avec succès.'
    ]);
}


// SAVE: create a new job or update an existing one.
if ($action !== 'save') {
    jsonResponse([
        'success' => false,
        'message' => 'Action non reconnue.'
    ], 422);
}


// Collect form data.
$jobTitle = trim($_POST['job_title'] ?? '');
$description = trim($_POST['job_description'] ?? '');
$responsibilities = trim($_POST['responsibilities'] ?? '');
$qualifications = trim($_POST['qualifications'] ?? '');
$educationLevel = trim($_POST['education_level'] ?? '');

$minimumExperience = filter_var(
    $_POST['minimum_experience'] ?? 0,
    FILTER_VALIDATE_INT
);

$province = trim($_POST['province'] ?? '');
$city = trim($_POST['city'] ?? '');

$employmentType = $_POST['employment_type'] ?? '';
$workMode = $_POST['work_mode'] ?? 'On-site';

$salaryMinInput = $_POST['salary_min'] ?? '';
$salaryMaxInput = $_POST['salary_max'] ?? '';

$salaryCurrency = strtoupper(
    trim($_POST['salary_currency'] ?? 'USD')
);

$deadline = trim($_POST['application_deadline'] ?? '');

$status = $_POST['status'] ?? 'draft';


// Allowed employment types.
$allowedEmploymentTypes = [
    'Full-time',
    'Part-time',
    'Contract',
    'Internship',
    'Temporary'
];


// Allowed work modes.
$allowedWorkModes = [
    'On-site',
    'Hybrid',
    'Remote'
];


// Required fields.
if (
    $jobTitle === '' ||
    $description === '' ||
    $province === '' ||
    $city === ''
) {
    jsonResponse([
        'success' => false,
        'message' => 'Veuillez remplir les champs obligatoires.'
    ], 422);
}


// Length validation.
if (
    mb_strlen($jobTitle) > 190 ||
    mb_strlen($province) > 100 ||
    mb_strlen($city) > 100
) {
    jsonResponse([
        'success' => false,
        'message' => 'Un ou plusieurs champs dépassent la longueur autorisée.'
    ], 422);
}


// Employment type validation.
if (!in_array($employmentType, $allowedEmploymentTypes, true)) {
    jsonResponse([
        'success' => false,
        'message' => 'Type de contrat invalide.'
    ], 422);
}


// Work mode validation.
if (!in_array($workMode, $allowedWorkModes, true)) {
    jsonResponse([
        'success' => false,
        'message' => 'Mode de travail invalide.'
    ], 422);
}


// Publication status validation.
if (!in_array($status, ['draft', 'published'], true)) {
    jsonResponse([
        'success' => false,
        'message' => 'Statut de publication invalide.'
    ], 422);
}


// Experience validation.
if (
    $minimumExperience === false ||
    $minimumExperience < 0 ||
    $minimumExperience > 99
) {
    jsonResponse([
        'success' => false,
        'message' => 'Années d’expérience invalides.'
    ], 422);
}


// Application deadline validation.
if (!validateJobDate($deadline === '' ? null : $deadline)) {
    jsonResponse([
        'success' => false,
        'message' => 'Date limite de candidature invalide.'
    ], 422);
}


// Salary validation.
$salaryMin = $salaryMinInput === ''
    ? null
    : filter_var($salaryMinInput, FILTER_VALIDATE_FLOAT);

$salaryMax = $salaryMaxInput === ''
    ? null
    : filter_var($salaryMaxInput, FILTER_VALIDATE_FLOAT);

if (
    ($salaryMin !== null &&
        ($salaryMin === false || $salaryMin < 0)) ||
    ($salaryMax !== null &&
        ($salaryMax === false || $salaryMax < 0))
) {
    jsonResponse([
        'success' => false,
        'message' => 'Montant du salaire invalide.'
    ], 422);
}

if (
    $salaryMin !== null &&
    $salaryMax !== null &&
    $salaryMax < $salaryMin
) {
    jsonResponse([
        'success' => false,
        'message' => 'Le salaire maximum doit être supérieur au salaire minimum.'
    ], 422);
}


// Currency validation.
if (!preg_match('/^[A-Z]{3}$/', $salaryCurrency)) {
    jsonResponse([
        'success' => false,
        'message' => 'Devise salariale invalide.'
    ], 422);
}


try {

    // Decode skills and languages.
    $skills = decodeJobList(
        $_POST['skills'] ?? '[]',
        'skills'
    );

    $languages = decodeJobList(
        $_POST['languages'] ?? '[]',
        'languages'
    );


    // Clean skills.
    $cleanSkills = [];

    foreach ($skills as $skill) {

        if (!is_string($skill)) {
            continue;
        }

        $skill = trim($skill);

        if ($skill !== '' && mb_strlen($skill) <= 150) {
            $cleanSkills[] = $skill;
        }
    }

    $cleanSkills = array_values(
        array_unique($cleanSkills)
    );


    // Clean languages.
    $cleanLanguages = [];

    $allowedLanguageLevels = [
        'Basic',
        'Intermediate',
        'Advanced',
        'Fluent',
        'Native'
    ];

    foreach ($languages as $language) {

        if (!is_array($language)) {
            continue;
        }

        $name = trim($language['language_name'] ?? '');
        $level = trim($language['proficiency'] ?? '');

        if ($name === '' || mb_strlen($name) > 100) {
            continue;
        }

        if (
            $level !== '' &&
            !in_array($level, $allowedLanguageLevels, true)
        ) {
            throw new InvalidArgumentException(
                'Niveau de langue invalide pour ' . $name . '.'
            );
        }

        $cleanLanguages[$name] = [
            'language_name' => $name,
            'proficiency' => $level !== '' ? $level : null
        ];
    }


    // Begin database transaction.
    $pdo->beginTransaction();


    // UPDATE an existing job.
    if ($jobId) {

        $existingJob = getEmployerJob(
            $pdo,
            (int) $jobId,
            $employerProfileId
        );

        if (!$existingJob) {
            $pdo->rollBack();

            jsonResponse([
                'success' => false,
                'message' => 'Offre introuvable ou accès refusé.'
            ], 404);
        }

        $stmt = $pdo->prepare("
            UPDATE jobs SET
                job_title = ?,
                job_description = ?,
                responsibilities = ?,
                qualifications = ?,
                education_level = ?,
                minimum_experience = ?,
                province = ?,
                city = ?,
                employment_type = ?,
                work_mode = ?,
                salary_min = ?,
                salary_max = ?,
                salary_currency = ?,
                application_deadline = ?,
                status = ?,
                published_at = CASE
                    WHEN ? = 'published'
                    THEN COALESCE(published_at, NOW())
                    ELSE published_at
                END,
                closed_at = CASE
                    WHEN ? = 'published'
                    THEN NULL
                    ELSE closed_at
                END
            WHERE id = ?
              AND employer_profile_id = ?
        ");

        $stmt->execute([
            $jobTitle,
            $description,
            $responsibilities ?: null,
            $qualifications ?: null,
            $educationLevel ?: null,
            $minimumExperience,
            $province,
            $city,
            $employmentType,
            $workMode,
            $salaryMin,
            $salaryMax,
            $salaryCurrency,
            $deadline ?: null,
            $status,
            $status,
            $status,
            $jobId,
            $employerProfileId
        ]);

        $currentJobId = (int) $jobId;

    } else {

        // INSERT a new job.
        $stmt = $pdo->prepare("
            INSERT INTO jobs (
                employer_profile_id,
                job_title,
                job_description,
                responsibilities,
                qualifications,
                education_level,
                minimum_experience,
                province,
                city,
                employment_type,
                work_mode,
                salary_min,
                salary_max,
                salary_currency,
                application_deadline,
                status,
                published_at
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                CASE
                    WHEN ? = 'published'
                    THEN NOW()
                    ELSE NULL
                END
            )
        ");

        $stmt->execute([
            $employerProfileId,
            $jobTitle,
            $description,
            $responsibilities ?: null,
            $qualifications ?: null,
            $educationLevel ?: null,
            $minimumExperience,
            $province,
            $city,
            $employmentType,
            $workMode,
            $salaryMin,
            $salaryMax,
            $salaryCurrency,
            $deadline ?: null,
            $status,
            $status
        ]);

        $currentJobId = (int) $pdo->lastInsertId();
    }


    // Replace existing skills.
    $stmt = $pdo->prepare("
        DELETE FROM job_skills
        WHERE job_id = ?
    ");

    $stmt->execute([$currentJobId]);


    $stmt = $pdo->prepare("
        INSERT INTO job_skills (job_id, skill_name)
        VALUES (?, ?)
    ");

    foreach ($cleanSkills as $skill) {
        $stmt->execute([
            $currentJobId,
            $skill
        ]);
    }


    // Replace existing languages.
    $stmt = $pdo->prepare("
        DELETE FROM job_languages
        WHERE job_id = ?
    ");

    $stmt->execute([$currentJobId]);


    $stmt = $pdo->prepare("
        INSERT INTO job_languages (
            job_id,
            language_name,
            proficiency
        ) VALUES (?, ?, ?)
    ");

    foreach ($cleanLanguages as $language) {
        $stmt->execute([
            $currentJobId,
            $language['language_name'],
            $language['proficiency']
        ]);
    }


    // Commit all job changes.
    $pdo->commit();


    // Queue matching recalculation after successful save.
    queueJobMatchingSafely(
        $pdo,
        $currentJobId,
        'Job save matching queue error'
    );


    jsonResponse([
        'success' => true,
        'message' => $jobId
            ? 'Offre modifiée avec succès.'
            : 'Offre créée avec succès.',
        'job_id' => $currentJobId
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('Employer job error: ' . $e->getMessage());

    $message = $e instanceof InvalidArgumentException
        ? $e->getMessage()
        : 'Impossible d’enregistrer cette offre.';

    jsonResponse([
        'success' => false,
        'message' => $message
    ], 500);
}
