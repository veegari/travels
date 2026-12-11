<?php

use Medoo\Medoo;
define('DEBUG', false);

// EXECUTE ONLY ON LOCALHOST
$whitelist = array( '127.0.0.1', '::1' );
if(in_array($_SERVER['REMOTE_ADDR'], $whitelist)){

// DEVELOPMENT MODE
error_reporting(E_ALL);
ini_set('display_errors', DEBUG ? 'On' : 'Off');
}

// API KEY
define('api_key','api_key001');
define('api_url', "api/"); // ADD SLASH IN THE END OF STRING
define('api_modules', "https://api.phptravels.com"); // ADD Modules Path

// Database credentials are supplied by the hosting environment.
// Keep the legacy constants so existing application code remains compatible.
$databaseEnv = static function ($key, $default = '') {
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return $value;
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return $_SERVER[$key];
    }
    return $default;
};

define('server', $databaseEnv('DB_HOST'));
define('dbport', (int) $databaseEnv('DB_PORT', '3306'));
define('dbname', $databaseEnv('DB_DATABASE'));
define('username', $databaseEnv('DB_USERNAME'));
define('password', $databaseEnv('DB_PASSWORD'));