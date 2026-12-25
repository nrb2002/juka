<?php

require_once __DIR__ . '/includes/bootstrap.php';

echo 'Juka bootstrap initialized successfully!';
echo '<br>';

echo 'Database connection: ';
echo ($pdo instanceof PDO) ? 'Connected' : 'Failed';

echo '<br>';

echo 'Session status: ';
echo (session_status() === PHP_SESSION_ACTIVE) ? 'Active' : 'Inactive';
