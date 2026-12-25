<?php

// Prevent direct output
ob_start();

// Load application configuration
require_once __DIR__ . '/../config/app.php';

// Configure secure session
if (session_status() === PHP_SESSION_NONE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name(SESSION_NAME);

    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME,
        'path' => '/myJobs/',
        'domain' => '',
 
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Load database connection
require_once __DIR__ . '/../config/database.php';

// Set application encoding
mb_internal_encoding('UTF-8');

// Load application helper functions
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/csrf.php';