<?php

// Application configuration

define('APP_NAME', 'Juka');

define('APP_ENV', 'development');

define('APP_DEBUG', true);

// Application URL
define('BASE_URL', '/myJobs');

// Server timezone
date_default_timezone_set('Africa/Kinshasa');

// Session configuration
define('SESSION_NAME', 'JUKA_SESSION');

define('SESSION_LIFETIME', 0);

// Application settings
define('APP_VERSION', '1.0.0');

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
