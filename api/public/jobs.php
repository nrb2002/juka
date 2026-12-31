<?php

require_once __DIR__ . '/../../includes/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse([
        'success' => false,
        'message' => 'Méthode HTTP non autorisée.'
    ], 405);
}

$keyword = trim($_GET['keyword'] ?? '');
$province = trim($_GET['province'] ?? '');
$city = trim($_GET['city'] ?? '');
$industry = trim($_GET['industry'] ?? '');
$employmentType = trim($_GET['employment_type'] ?? '');

$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = min(50, max(1, (int) ($_GET['limit'] ?? 20)));
$offset = ($page - 1) * $limit;

$where = [
    "j.status = 'published'",
    "(j.application_deadline IS NULL OR j.application_deadline >= CURDATE())"
];

$params = [];

if ($keyword !== '') {

    $where[] = "(
        j.job_title LIKE ?
        OR j.job_description LIKE ?
        OR j.responsibilities LIKE ?
        OR j.qualifications LIKE ?
        OR ep.company_name LIKE ?
    )";

    $search = '%' . $keyword . '%';

    array_push(
        $params,
        $search,
        $search,
        $search,
        $search,
        $search
    );
}

if ($province !== '') {
    $where[] = 'j.province = ?';
    $params[] = $province;
}

if ($city !== '') {
    $where[] = 'j.city = ?';
    $params[] = $city;
}

if ($industry !== '') {
    $where[] = 'ep.industry = ?';
    $params[] = $industry;
}

$allowedEmploymentTypes = [
    'Full-time',
    'Part-time',
    'Contract',
    'Internship',
    'Temporary'
];

if ($employmentType !== '') {

    if (!in_array($employmentType, $allowedEmploymentTypes, true)) {
        jsonResponse([
            'success' => false,
            'message' => 'Type de contrat invalide.'
        ], 422);
    }

    $where[] = 'j.employment_type = ?';
    $params[] = $employmentType;
}

$whereSql = implode(' AND ', $where);


// Total results.
$countSql = "
    SELECT COUNT(*)
    FROM jobs j
    INNER JOIN employer_profiles ep
        ON ep.id = j.employer_profile_id
    WHERE {$whereSql}
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$total = (int) $countStmt->fetchColumn();


// Retrieve jobs.
$sql = "
    SELECT
        j.id,
        j.job_title,
        j.job_description,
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
        ep.company_logo,
        ep.industry
    FROM jobs j
    INNER JOIN employer_profiles ep
        ON ep.id = j.employer_profile_id
    WHERE {$whereSql}
    ORDER BY j.published_at DESC, j.created_at DESC
    LIMIT {$limit} OFFSET {$offset}
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$jobs = $stmt->fetchAll();

jsonResponse([
    'success' => true,
    'jobs' => $jobs,
    'pagination' => [
        'page' => $page,
        'limit' => $limit,
        'total' => $total,
        'total_pages' => (int) ceil($total / $limit)
    ]
]);
