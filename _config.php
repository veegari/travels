<?php

use Medoo\Medoo;
define('DEBUG', false);

// EXECUTE ONLY ON LOCALHOST
$whitelist = array('127.0.0.1', '::1');
if (in_array($_SERVER['REMOTE_ADDR'] ?? '', $whitelist, true)) {
    error_reporting(E_ALL);
    ini_set('display_errors', DEBUG ? 'On' : 'Off');
}

// API KEY
define('api_key', 'api_key001');
define('api_url', 'api/'); // ADD SLASH IN THE END OF STRING
define('api_modules', 'https://api.phptravels.com'); // ADD Modules Path

// Read the deployment-generated .env file for PHP-FPM compatibility.
// Platform environment variables take precedence when PHP can see them.
$dotenvValues = [];
$dotenvPath = __DIR__ . '/.env';
if (is_file($dotenvPath) && is_readable($dotenvPath)) {
    $dotenvLines = file($dotenvPath, FILE_IGNORE_NEW_LINES);
    foreach ($dotenvLines ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (!preg_match('/^([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(.*)$/', $line, $matches)) {
            continue;
        }

        $key = $matches[1];
        $rawValue = trim($matches[2]);
        if (strlen($rawValue) >= 2 && $rawValue[0] === '"' && substr($rawValue, -1) === '"') {
            $decoded = json_decode($rawValue, true);
            $dotenvValues[$key] = is_string($decoded) ? $decoded : substr($rawValue, 1, -1);
        } elseif (strlen($rawValue) >= 2 && $rawValue[0] === "'" && substr($rawValue, -1) === "'") {
            $dotenvValues[$key] = substr($rawValue, 1, -1);
        } else {
            $dotenvValues[$key] = preg_replace('/\s+#.*$/', '', $rawValue);
        }
    }
}

$databaseEnv = static function ($key, $default = '') use (&$dotenvValues) {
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
    if (isset($dotenvValues[$key]) && $dotenvValues[$key] !== '') {
        return $dotenvValues[$key];
    }
    return $default;
};

// Keep legacy constants so the existing PHPTravel code remains compatible.
define('server', $databaseEnv('DB_HOST'));
define('dbport', (int) $databaseEnv('DB_PORT', '3306'));
define('dbname', $databaseEnv('DB_DATABASE'));
define('username', $databaseEnv('DB_USERNAME'));
define('password', $databaseEnv('DB_PASSWORD'));


// Optional MySQL TLS configuration for the legacy PHPTravel PDO/Medoo
// connections. Use the CA bundle supplied by the database provider.
define('dbsslca', $databaseEnv('DB_SSL_CA', $databaseEnv('MYSQL_ATTR_SSL_CA')));

function legacyMysqlPdoOptions(): array
{
    $options = [];
    if (defined('PDO::MYSQL_ATTR_SSL_CA') && defined('dbsslca') && dbsslca !== '') {
        if (!is_file(dbsslca) || !is_readable(dbsslca)) {
            throw new RuntimeException('The configured MySQL SSL CA file is missing or unreadable.');
        }

        $options[PDO::MYSQL_ATTR_SSL_CA] = dbsslca;
        if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }
    }

    return $options;
}
