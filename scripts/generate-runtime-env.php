<?php

// Run during Laravel Cloud's deploy command, before traffic switches to this release.
// This copies injected database settings into a private .env file for PHP-FPM.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$readEnvironmentValue = static function ($key) {
    $value = getenv($key);
    if ($value !== false && $value !== '') {
        return (string) $value;
    }
    if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
        return (string) $_ENV[$key];
    }
    if (isset($_SERVER[$key]) && $_SERVER[$key] !== '') {
        return (string) $_SERVER[$key];
    }
    return null;
};

$values = [
    'DB_CONNECTION' => 'mysql',
    'DB_HOST' => $readEnvironmentValue('DB_HOST'),
    'DB_PORT' => $readEnvironmentValue('DB_PORT') ?: '3306',
    'DB_DATABASE' => $readEnvironmentValue('DB_DATABASE'),
    'DB_USERNAME' => $readEnvironmentValue('DB_USERNAME'),
    'DB_PASSWORD' => $readEnvironmentValue('DB_PASSWORD') ?? '',
];

$missing = [];
foreach (['DB_HOST', 'DB_DATABASE', 'DB_USERNAME'] as $requiredKey) {
    if ($values[$requiredKey] === null || $values[$requiredKey] === '') {
        $missing[] = $requiredKey;
    }
}

if ($missing) {
    fwrite(STDERR, 'Cannot create runtime .env: database variables are unavailable to the deploy command (' . implode(', ', $missing) . '). No values were logged. ' . PHP_EOL);
    exit(1);
}

$envPath = dirname(__DIR__) . '/.env';
if (is_link($envPath)) {
    fwrite(STDERR, "Cannot create runtime .env: refusing to overwrite a symbolic link." . PHP_EOL);
    exit(1);
}

$lines = [];
foreach ($values as $key => $value) {
    if ($value !== null) {
        $lines[] = $key . '=' . json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}

$tempPath = dirname(__DIR__) . '/.env.tmp.' . bin2hex(random_bytes(8));
$written = file_put_contents($tempPath, implode(PHP_EOL, $lines) . PHP_EOL, LOCK_EX);
if ($written === false) {
    fwrite(STDERR, "Cannot write the runtime .env file." . PHP_EOL);
    exit(1);
}

@chmod($tempPath, 0600);
if (!rename($tempPath, $envPath)) {
    @unlink($tempPath);
    fwrite(STDERR, "Cannot install the runtime .env file." . PHP_EOL);
    exit(1);
}

@chmod($envPath, 0600);
fwrite(STDOUT, "Runtime .env file created with database settings (values withheld)." . PHP_EOL);
