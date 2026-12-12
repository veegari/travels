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


// Negotiate encrypted MySQL connections automatically for legacy PHPTravel.
// Prefer a system-trusted CA bundle when one is available; no extra Laravel
// Cloud environment variable is required. If the runtime has no CA bundle,
// request TLS without certificate verification as a compatibility fallback.
function legacyMysqlPdoOptions(): array
{
    $options = [];

    if (!defined('PDO::MYSQL_ATTR_SSL_CA')) {
        return $options;
    }

    $caCandidates = [
        '/etc/ssl/certs/ca-certificates.crt', // Debian / Ubuntu
        '/etc/ssl/cert.pem',                 // Alpine / BSD
        '/etc/pki/tls/certs/ca-bundle.crt',  // RHEL / Fedora
    ];

    $caFile = null;
    foreach ($caCandidates as $candidate) {
        if (is_file($candidate) && is_readable($candidate)) {
            $caFile = $candidate;
            break;
        }
    }

    if ($caFile !== null) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $caFile;
        if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
            $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
        }
    } elseif (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
        // TLS remains requested, but the server certificate cannot be
        // authenticated without a trusted CA bundle in this runtime.
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
    }

    return $options;
}
