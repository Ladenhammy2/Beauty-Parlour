<?php
// Environment: 'development' displays errors, 'production' logs them.
// Set APP_ENV in Apache config or .htaccess (e.g. SetEnv APP_ENV production).
if (!defined('APP_ENV')) {
    define('APP_ENV', getenv('APP_ENV') ?: 'development');
}

error_reporting(E_ALL);
if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/../logs/php-errors.log');
} else {
    ini_set('display_errors', '1');
}
