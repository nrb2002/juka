<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if (!isLoggedIn()) {
    http_response_code(401);
    exit('Authentification requise.');
}

require_once __DIR__ . '/../../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

/*
|--------------------------------------------------------------------------
| Determine access type
|--------------------------------------------------------------------------
*/

$currentUserId = (int) currentUserId();

$isCandidate = hasRole('candidate');
$isEmployer = hasRole('employer');

if (!$isCandidate && !$isEmployer) {
    http_response_code(403);
    exit('Accès non autorisé.');
}

$targetUserId = $currentUserId;
$isOwnCv = true;
$employerProfileId = null;

/*
|--------------------------------------------------------------------------
| Employer access authorization
|--------------------------------------------------------------------------
*/

if (isset($_GET['candidate_id'])) {

    if (!$isEmployer) {
        http_response_code(403);
        exit('Accès réservé aux employeurs.');
    }

    $targetUserId = filter_var(
        $_GET['candidate_id'],
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($targetUserId === false) {
        http_response_code(422);
        exit('Identifiant candidat invalide.');
    }

    $targetUserId = (int) $targetUserId;
    $isOwnCv = false;

    $stmt = $pdo->prepare("
        SELECT id
        FROM employer_profiles
        WHERE user_id = ?
        LIMIT 1
    ");

    $stmt->execute([$currentUserId]);

    $employerProfileId = $stmt->fetchColumn();

    if (!$employerProfileId) {
        http_response_code(403);
        exit('Profil employeur introuvable.');
    }

    /*
     * Candidate must have explicitly authorized CV visibility.
     * The employer must also own a published job.
     *
     * matched_employers:
     * requires a qualified match for one of the employer's jobs.
     *
     * all_employers:
     * permits access to employers with a published job.
     */

    $stmt = $pdo->prepare("
        SELECT cp.user_id

        FROM candidate_profiles cp

        WHERE cp.user_id = ?

        AND cp.cv_visibility IN (
            'matched_employers',
            'all_employers'
        )

        AND EXISTS (
            SELECT 1
            FROM jobs j

            WHERE j.employer_profile_id = ?
            AND j.status = 'published'

            AND (
                cp.cv_visibility = 'all_employers'

                OR EXISTS (
                    SELECT 1
                    FROM job_matches jm

                    WHERE jm.job_id = j.id
                    AND jm.candidate_user_id = cp.user_id
                    AND jm.match_status = 'qualified'
                    AND jm.match_score >= 60
                )
            )
        )

        LIMIT 1
    ");

    $stmt->execute([
        $targetUserId,
        (int) $employerProfileId
    ]);

    if (!$stmt->fetchColumn()) {
        http_response_code(403);
        exit('Vous n’êtes pas autorisé à consulter ce CV.');
    }
}

/*
|--------------------------------------------------------------------------
| Retrieve candidate profile
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        u.first_name,
        u.last_name,

        CASE
            WHEN ? = 1
                OR cp.email_visibility IN (
                    'matched_employers',
                    'all_employers'
                )
            THEN u.email
            ELSE NULL
        END AS email,

        cp.professional_title,
        cp.province,
        cp.city,
        cp.professional_summary,
        cp.years_experience,
        cp.availability

    FROM users u

    LEFT JOIN candidate_profiles cp
        ON cp.user_id = u.id

    WHERE u.id = ?
    LIMIT 1
");

$stmt->execute([
    $isOwnCv ? 1 : 0,
    $targetUserId
]);

$profile = $stmt->fetch();

if (!$profile) {
    http_response_code(404);
    exit('Profil candidat introuvable.');
}

/*
|--------------------------------------------------------------------------
| Education
|--------------------------------------------------------------------------
*/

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

    ORDER BY start_date DESC
");

$stmt->execute([$targetUserId]);

$education = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Experience
|--------------------------------------------------------------------------
*/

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

    ORDER BY start_date DESC
");

$stmt->execute([$targetUserId]);

$experiences = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Skills
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        skill_name,
        proficiency

    FROM candidate_skills

    WHERE user_id = ?

    ORDER BY skill_name ASC
");

$stmt->execute([$targetUserId]);

$skills = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Languages
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        language_name,
        proficiency

    FROM candidate_languages

    WHERE user_id = ?

    ORDER BY language_name ASC
");

$stmt->execute([$targetUserId]);

$languages = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function jukaPdfEscape($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function jukaPdfDate($date): string
{
    if (!$date) {
        return '';
    }

    $timestamp = strtotime($date);

    return $timestamp !== false
        ? date('m/Y', $timestamp)
        : '';
}

/*
|--------------------------------------------------------------------------
| Prepare candidate information
|--------------------------------------------------------------------------
*/

$fullName = trim(
    ($profile['first_name'] ?? '') . ' ' .
    ($profile['last_name'] ?? '')
);

$location = implode(', ', array_filter([
    $profile['city'] ?? '',
    $profile['province'] ?? ''
]));

/*
|--------------------------------------------------------------------------
| Build CV HTML
|--------------------------------------------------------------------------
*/

$html = '
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">

<style>

    body {
        font-family: DejaVu Sans, sans-serif;
        font-size: 11px;
        color: #243B53;
        line-height: 1.5;
    }

    h1 {
        color: #07558F;
        font-size: 25px;
        margin-bottom: 3px;
    }

    h2 {
        color: #07558F;
        font-size: 14px;
        border-bottom: 1px solid #DCEEF7;
        padding-bottom: 5px;
        margin-top: 22px;
    }

    h3 {
        font-size: 12px;
        margin-bottom: 2px;
    }

    .subtitle {
        color: #078ACB;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .muted {
        color: #718096;
    }

    .item {
        margin-bottom: 12px;
    }

    .date {
        color: #718096;
        font-size: 10px;
    }

    .skill {
        display: inline-block;
        padding: 4px 7px;
        margin: 3px;
        border: 1px solid #DCEEF7;
        border-radius: 4px;
    }

    .section-text {
        white-space: pre-line;
    }

</style>

</head>

<body>

<h1>' . jukaPdfEscape($fullName) . '</h1>

<div class="subtitle">' .
    jukaPdfEscape($profile['professional_title'] ?? '') .
'</div>

<p class="muted">' .
    jukaPdfEscape($profile['email'] ?? '') .
    ($location ? ' | ' . jukaPdfEscape($location) : '') .
'</p>
';

/*
|--------------------------------------------------------------------------
| Professional summary
|--------------------------------------------------------------------------
*/

if (!empty($profile['professional_summary'])) {

    $html .= '
    <h2>Profil professionnel</h2>

    <div class="section-text">' .
        nl2br(jukaPdfEscape($profile['professional_summary'])) .
    '</div>';
}

/*
|--------------------------------------------------------------------------
| Professional experience
|--------------------------------------------------------------------------
*/

if ($experiences) {

    $html .= '<h2>Expérience professionnelle</h2>';

    foreach ($experiences as $item) {

        $dateRange = jukaPdfDate($item['start_date']) . ' - ';

        $dateRange .= !empty($item['is_current'])
            ? 'Présent'
            : jukaPdfDate($item['end_date']);

        $html .= '
        <div class="item">

            <h3>' .
                jukaPdfEscape($item['job_title']) .
            '</h3>

            <strong>' .
                jukaPdfEscape($item['company_name']) .
            '</strong>

            <div class="date">' .
                jukaPdfEscape($dateRange) .
                (!empty($item['location'])
                    ? ' | ' . jukaPdfEscape($item['location'])
                    : '') .
            '</div>

            <div>' .
                nl2br(jukaPdfEscape($item['description'])) .
            '</div>

        </div>';
    }
}

/*
|--------------------------------------------------------------------------
| Education
|--------------------------------------------------------------------------
*/

if ($education) {

    $html .= '<h2>Formation</h2>';

    foreach ($education as $item) {

        $dateRange = jukaPdfDate($item['start_date']);

        if (!empty($item['end_date'])) {
            $dateRange .= ' - ' . jukaPdfDate($item['end_date']);
        }

        $html .= '
        <div class="item">

            <h3>' .
                jukaPdfEscape($item['degree']) .
            '</h3>

            <strong>' .
                jukaPdfEscape($item['institution']) .
            '</strong>

            <div>' .
                jukaPdfEscape($item['field_of_study']) .
            '</div>

            <div class="date">' .
                jukaPdfEscape($dateRange) .
            '</div>

            <div>' .
                nl2br(jukaPdfEscape($item['description'])) .
            '</div>

        </div>';
    }
}

/*
|--------------------------------------------------------------------------
| Skills
|--------------------------------------------------------------------------
*/

if ($skills) {

    $html .= '<h2>Compétences</h2>';

    foreach ($skills as $skill) {

        $html .= '
        <span class="skill">' .
            jukaPdfEscape($skill['skill_name']) .
            ' — ' .
            jukaPdfEscape($skill['proficiency']) .
        '</span>';
    }
}

/*
|--------------------------------------------------------------------------
| Languages
|--------------------------------------------------------------------------
*/

if ($languages) {

    $levelLabels = [
        'Basic' => 'Notions',
        'Intermediate' => 'Intermédiaire',
        'Advanced' => 'Avancé',
        'Fluent' => 'Courant',
        'Native' => 'Langue maternelle'
    ];

    $html .= '<h2>Langues</h2>';

    foreach ($languages as $language) {

        $level = $levelLabels[$language['proficiency']]
            ?? $language['proficiency'];

        $html .= '
        <div class="item">

            <strong>' .
                jukaPdfEscape($language['language_name']) .
            '</strong>

            — ' .
                jukaPdfEscape($level) .
        '</div>';
    }
}

$html .= '
</body>
</html>
';

/*
|--------------------------------------------------------------------------
| Generate PDF
|--------------------------------------------------------------------------
*/

$options = new Options();

$options->set('isRemoteEnabled', false);
$options->set('defaultFont', 'DejaVu Sans');

$dompdf = new Dompdf($options);

$dompdf->loadHtml($html, 'UTF-8');

$dompdf->setPaper('A4', 'portrait');

$dompdf->render();

/*
|--------------------------------------------------------------------------
| Download
|--------------------------------------------------------------------------
*/

$safeName = preg_replace(
    '/[^A-Za-z0-9_-]/',
    '-',
    $fullName
);

$fileName = 'CV-' . trim($safeName, '-') . '.pdf';

$dompdf->stream($fileName, [
    'Attachment' => true
]);

exit;
