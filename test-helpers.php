<?php

require_once __DIR__ . '/includes/bootstrap.php';

echo 'Bootstrap: OK<br>';

echo 'Database: ';
echo ($pdo instanceof PDO) ? 'Connected<br>' : 'Failed<br>';

echo 'Authentication helper: ';
echo function_exists('isLoggedIn') ? 'Loaded<br>' : 'Missing<br>';

echo 'CSRF helper: ';
echo function_exists('csrfToken') ? 'Loaded<br>' : 'Missing<br>';

echo 'Functions helper: ';
echo function_exists('jsonResponse') ? 'Loaded<br>' : 'Missing<br>';

echo 'Session: ';
echo (session_status() === PHP_SESSION_ACTIVE) ? 'Active<br>' : 'Inactive<br>';