<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('employer');

$userId = currentUserId();

$stmt = $pdo->prepare("
    SELECT *
    FROM employer_profiles
    WHERE user_id = ?
    LIMIT 1
");

$stmt->execute([$userId]);

$profile = $stmt->fetch();

if (!$profile) {
    jsonResponse([
        'success' => true,
        'profile_exists' => false,
        'profile_completion' => 0,
        'statistics' => [
            'total_jobs' => 0,
            'active_jobs' => 0,
            'draft_jobs' => 0,
            'closed_jobs' => 0
        ]
    ]);
}

$requiredFields = [
    'company_name',
    'industry',
    'province',
    'city',
    'contact_email',
    'contact_phone'
];

$completedFields = 0;

foreach ($requiredFields as $field) {
    if (!empty($profile[$field])) {
        $completedFields++;
    }
}

$profileCompletion = (int) round(
    ($completedFields / count($requiredFields)) * 100
);

$stmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_jobs,
        COALESCE(SUM(status = 'published'), 0) AS active_jobs,
        COALESCE(SUM(status = 'draft'), 0) AS draft_jobs,
        COALESCE(SUM(status = 'closed'), 0) AS closed_jobs
    FROM jobs
    WHERE employer_profile_id = ?
");

$stmt->execute([$profile['id']]);

$statistics = $stmt->fetch();

jsonResponse([
    'success' => true,
    'profile_exists' => true,
    'profile_completion' => $profileCompletion,
    'statistics' => [
        'total_jobs' => (int) $statistics['total_jobs'],
        'active_jobs' => (int) $statistics['active_jobs'],
        'draft_jobs' => (int) $statistics['draft_jobs'],
        'closed_jobs' => (int) $statistics['closed_jobs']
    ]
]);
