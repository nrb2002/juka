<?php

require_once __DIR__ . '/../includes/bootstrap.php';

requireRole('candidate');

require_once __DIR__ . '/../vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$userId = currentUserId();

/*
|--------------------------------------------------------------------------
| Retrieve candidate profile
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        u.first_name,
        u.last_name,
        u.email,
        cp.professional_title,
        cp.province,
        cp.city,
        cp.professional_summary,
        cp.years_experience,
        cp.availability
    FROM users u
    LEFT JOIN candidate_profiles cp ON cp.user_id = u.id
    WHERE u.id = :user_id
    LIMIT 1
");

$stmt->execute(['user_id' => $userId]);

$profile = $stmt->fetch();

if (!$profile) {
    exit('Profil introuvable.');
}

/*
|--------------------------------------------------------------------------
| Education
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT institution, degree, field_of_study,
           start_date, end_date, description
    FROM candidate_education
    WHERE user_id = :user_id
    ORDER BY start_date DESC
");

$stmt->execute(['user_id' => $userId]);

$education = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Experience
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT company_name, job_title, location,
           start_date, end_date, is_current, description
    FROM candidate_experience
    WHERE user_id = :user_id
    ORDER BY start_date DESC
");

$stmt->execute(['user_id' => $userId]);

$experiences = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Skills
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT skill_name, proficiency
    FROM candidate_skills
    WHERE user_id = :user_id
    ORDER BY skill_name ASC
");

$stmt->execute(['user_id' => $userId]);

$skills = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Languages
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT language_name, proficiency
    FROM candidate_languages
    WHERE user_id = :user_id
    ORDER BY language_name ASC
");

$stmt->execute(['user_id' => $userId]);

$languages = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Helpers
|--------------------------------------------------------------------------
*/

function pdfEscape($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function pdfDate($date): string
{
    if (!$date) {
        return '';
    }

    return date('m/Y', strtotime($date));
}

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

<h1>' . pdfEscape($fullName) . '</h1>

<div class="subtitle">' .
    pdfEscape($profile['professional_title'] ?? '') .
    '</div>

<p class="muted">' .
    pdfEscape($profile['email'] ?? '') .
    ($location ? ' | ' . pdfEscape($location) : '') .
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
        nl2br(pdfEscape($profile['professional_summary'])) .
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

        $dateRange = pdfDate($item['start_date']) . ' - ';

        $dateRange .= $item['is_current']
            ? 'Présent'
            : pdfDate($item['end_date']);

        $html .= '
        <div class="item">
            <h3>' . pdfEscape($item['job_title']) . '</h3>

            <strong>' . pdfEscape($item['company_name']) . '</strong>

            <div class="date">' .
            pdfEscape($dateRange) .
            (!empty($item['location'])
                ? ' | ' . pdfEscape($item['location'])
                : '') .
            '</div>

            <div>' . nl2br(pdfEscape($item['description'])) . '</div>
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

        $dateRange = pdfDate($item['start_date']);

        if (!empty($item['end_date'])) {
            $dateRange .= ' - ' . pdfDate($item['end_date']);
        }

        $html .= '
        <div class="item">
            <h3>' . pdfEscape($item['degree']) . '</h3>

            <strong>' . pdfEscape($item['institution']) . '</strong>

            <div>' . pdfEscape($item['field_of_study']) . '</div>

            <div class="date">' . pdfEscape($dateRange) . '</div>

            <div>' . nl2br(pdfEscape($item['description'])) . '</div>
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
            pdfEscape($skill['skill_name']) .
            ' — ' .
            pdfEscape($skill['proficiency']) .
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
            <strong>' . pdfEscape($language['language_name']) . '</strong>
            — ' . pdfEscape($level) . '
        </div>';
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

$fileName = 'CV-' .
    preg_replace('/[^A-Za-z0-9_-]/', '-', $fullName) .
    '.pdf';

$dompdf->stream($fileName, [
    'Attachment' => true
]);

exit;
