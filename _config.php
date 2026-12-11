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

// Temporary, value-free diagnostics: identify which PHP environment source exposes DB settings.
$databaseEnvSources = static function ($key) {
    return [
        'getenv' => (getenv($key) !== false && getenv($key) !== ''),
        '_ENV' => (isset($_ENV[$key]) && $_ENV[$key] !== ''),
        '_SERVER' => (isset($_SERVER[$key]) && $_SERVER[$key] !== ''),
    ];
};

$databaseHost = $databaseEnv('DB_HOST');
$databaseName = $databaseEnv('DB_DATABASE');
$databaseUser = $databaseEnv('DB_USERNAME');
$databasePassword = $databaseEnv('DB_PASSWORD');

if ($databaseHost === '' || $databaseName === '' || $databaseUser === '') {
    $diagnosticKeys = ['DB_HOST', 'DB_DATABASE', 'DB_USERNAME', 'DB_PASSWORD', 'DATABASE_URL'];
    $diagnosticSources = [];
    foreach ($diagnosticKeys as $key) {
        $diagnosticSources[$key] = $databaseEnvSources($key);
    }
    error_log('Database environment diagnostic (presence only): ' . json_encode([
        'sapi' => PHP_SAPI,
        'sources' => $diagnosticSources,
    ]));
}

define('server', $databaseHost);
define('dbport', (int) $databaseEnv('DB_PORT', '3306'));
define('dbname', $databaseName);
define('username', $databaseUser);
define('password', $databasePassword);