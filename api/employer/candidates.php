<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('employer');

// This endpoint is read-only.
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}

try {

    $employerUserId = (int) currentUserId();

    // --------------------------------------------------
    // 1. Retrieve the employer profile
    // --------------------------------------------------

    $stmt = $pdo->prepare("
        SELECT id
        FROM employer_profiles
        WHERE user_id = ?
        LIMIT 1
    ");

    $stmt->execute([$employerUserId]);

    $employerProfile = $stmt->fetch();

    if (!$employerProfile) {
        jsonResponse([
            'success' => false,
            'message' => 'Veuillez compléter votre profil employeur.'
        ], 404);
    }

    $employerProfileId = (int) $employerProfile['id'];

    // --------------------------------------------------
    // 2. Validate optional filters
    // --------------------------------------------------

    $jobId = null;

    if (isset($_GET['job_id']) && $_GET['job_id'] !== '') {

        $jobId = filter_var(
            $_GET['job_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        if ($jobId === false) {
            jsonResponse([
                'success' => false,
                'message' => 'Identifiant d’offre invalide.'
            ], 422);
        }

        $jobId = (int) $jobId;
    }

    $search = trim((string) ($_GET['search'] ?? ''));

    if (strlen($search) > 100) {
        $search = substr($search, 0, 100);
    }

    // --------------------------------------------------
    // 3. Retrieve matching candidates
    // --------------------------------------------------

    $sql = "
        SELECT
            u.id AS candidate_user_id,
            u.first_name,
            u.last_name,

            CASE
                WHEN cp.email_visibility IN (
                    'matched_employers',
                    'all_employers'
                )
                THEN u.email
                ELSE NULL
            END AS email,

            CASE
                WHEN cp.phone_visibility IN (
                    'matched_employers',
                    'all_employers'
                )
                THEN u.phone
                ELSE NULL
            END AS phone,

            cp.email_visibility,
            cp.phone_visibility,
            cp.cv_visibility,

            cp.professional_title,
            cp.profile_photo,
            cp.province,
            cp.city,
            cp.professional_summary,
            cp.years_experience,
            cp.availability,

            jm.match_score,
            jm.match_status,
            jm.calculated_at,

            j.id AS job_id,
            j.job_title,
            j.province AS job_province,
            j.city AS job_city,
            j.employment_type,
            j.work_mode,
            j.published_at

        FROM jobs j

        INNER JOIN job_matches jm
            ON jm.job_id = j.id

        INNER JOIN candidate_profiles cp
            ON cp.user_id = jm.candidate_user_id

        INNER JOIN users u
            ON u.id = jm.candidate_user_id

        WHERE
            j.employer_profile_id = ?
            AND j.status = 'published'
            AND jm.match_status = 'qualified'
            AND jm.match_score >= 60

    ";

    $params = [$employerProfileId];

    if ($jobId !== null) {
        $sql .= " AND j.id = ? ";
        $params[] = $jobId;
    }

    if ($search !== '') {

        $sql .= "
            AND (
                u.first_name LIKE ?
                OR u.last_name LIKE ?
                OR cp.professional_title LIKE ?
                OR cp.city LIKE ?
                OR cp.province LIKE ?
            )
        ";

        $searchTerm = '%' . $search . '%';

        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
        $params[] = $searchTerm;
    }

    $sql .= "
        ORDER BY
            jm.match_score DESC,
            jm.calculated_at DESC
        LIMIT 100
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $matchingRows = $stmt->fetchAll();

    // --------------------------------------------------
    // 4. Group results by candidate
    // --------------------------------------------------

    $candidates = [];

    foreach ($matchingRows as $row) {

        $candidateId = (int) $row['candidate_user_id'];

        if (!isset($candidates[$candidateId])) {

            $emailVisible = $row['email_visibility'] !== 'hidden'
                && $row['email'] !== null;

            $phoneVisible = $row['phone_visibility'] !== 'hidden'
                && $row['phone'] !== null;

            $cvVisible = in_array(
                $row['cv_visibility'],
                ['matched_employers', 'all_employers'],
                true
            );

            $fullName = trim(
                ($row['first_name'] ?? '') . ' ' .
                ($row['last_name'] ?? '')
            );

            $candidates[$candidateId] = [

                'candidate_user_id' => $candidateId,

                'full_name' => $fullName,

                'professional_title' =>
                    $row['professional_title'],

                'profile_photo' =>
                    $row['profile_photo'],

                'professional_summary' =>
                    $row['professional_summary'],

                'years_experience' =>
                    $row['years_experience'],

                'availability' =>
                    $row['availability'],

                'province' =>
                    $row['province'],

                'city' =>
                    $row['city'],

                'contact' => [
                    'email' => $emailVisible ? $row['email'] : null,
                    'phone' => $phoneVisible ? $row['phone'] : null,
                    'email_visible' => $emailVisible,
                    'phone_visible' => $phoneVisible
                ],

                'cv' => [
                    'available' => $cvVisible,
                    'authorized' => $cvVisible
                ],

                'skills' => [],
                'education' => [],
                'experience' => [],
                'languages' => [],

                'matches' => [],

                'best_match_score' => 0
            ];
        }

        $score = (float) $row['match_score'];

        $candidates[$candidateId]['matches'][] = [

            'job_id' => (int) $row['job_id'],

            'job_title' => $row['job_title'],

            'match_score' => $score,

            'match_status' => $row['match_status'],

            'calculated_at' => $row['calculated_at'],

            'location' => trim(
                ($row['job_city'] ?? '') . ', ' .
                ($row['job_province'] ?? ''),
                ', '
            ),

            'employment_type' => $row['employment_type'],

            'work_mode' => $row['work_mode'],

            'published_at' => $row['published_at']
        ];

        if (
            $score >
            $candidates[$candidateId]['best_match_score']
        ) {
            $candidates[$candidateId]['best_match_score'] = $score;
        }
    }

    // --------------------------------------------------
    // 5. Retrieve candidate profile details
    // --------------------------------------------------

    foreach ($candidates as $candidateId => &$candidate) {

        // Skills
        $stmt = $pdo->prepare("
            SELECT
                skill_name,
                proficiency
            FROM candidate_skills
            WHERE user_id = ?
            ORDER BY skill_name ASC
        ");

        $stmt->execute([$candidateId]);

        $candidate['skills'] = $stmt->fetchAll();

        // Education
        $stmt = $pdo->prepare("
            SELECT
                institution,
                degree,
                field_of_study,
                start_date,
                end_date,
                description
            FROM candidate_education
            WHERE user_id = ?
            ORDER BY end_date DESC, start_date DESC
        ");

        $stmt->execute([$candidateId]);

        $candidate['education'] = $stmt->fetchAll();

        // Professional experience
        $stmt = $pdo->prepare("
            SELECT
                company_name,
                job_title,
                location,
                start_date,
                end_date,
                is_current,
                description
            FROM candidate_experience
            WHERE user_id = ?
            ORDER BY is_current DESC, end_date DESC, start_date DESC
        ");

        $stmt->execute([$candidateId]);

        $candidate['experience'] = $stmt->fetchAll();

        // Languages
        $stmt = $pdo->prepare("
            SELECT
                language_name,
                proficiency
            FROM candidate_languages
            WHERE user_id = ?
            ORDER BY language_name ASC
        ");

        $stmt->execute([$candidateId]);

        $candidate['languages'] = $stmt->fetchAll();
    }

    unset($candidate);

    // --------------------------------------------------
    // 6. Return response
    // --------------------------------------------------

    jsonResponse([
        'success' => true,
        'message' => 'Candidats compatibles récupérés avec succès.',
        'total' => count($candidates),
        'candidates' => array_values($candidates)
    ]);

} catch (Throwable $e) {

    error_log(
        'Employer candidates API error: ' . $e->getMessage()
    );

    jsonResponse([
        'success' => false,
        'message' => 'Une erreur est survenue lors du chargement des candidats.'
    ], 500);
}
