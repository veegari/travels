<?php

/**
 * Environment-only fallback credentials for legacy supplier modules.
 *
 * Database-configured module credentials remain authoritative. This file only
 * fills missing values from deployment secrets and intentionally contains no
 * embedded provider credentials.
 */

$moduleName = strtolower(trim((string) (
    $value['name'] ?? ($_POST['module_name'] ?? '')
)));

$credentialMap = [
    'duffel' => [
        'c1' => 'DUFFEL_API_KEY',
    ],
    'travelport' => [
        'c1' => 'TRAVELPORT_USERNAME',
        'c2' => 'TRAVELPORT_PASSWORD',
        'c3' => 'TRAVELPORT_TARGET_BRANCH',
        'c4' => 'TRAVELPORT_TRACE_SOURCE',
        'c5' => 'TRAVELPORT_ENDPOINT',
        'env' => 'TRAVELPORT_ENVIRONMENT',
    ],
    'amadeus' => [
        'c1' => 'AMADEUS_CLIENT_ID',
        'c2' => 'AMADEUS_CLIENT_SECRET',
        'c3' => 'AMADEUS_ENDPOINT',
        'evn' => 'AMADEUS_ENVIRONMENT',
    ],
    'tbo' => [
        'c1' => 'TBO_USERNAME',
        'c2' => 'TBO_PASSWORD',
    ],
    'kiwi' => [
        'c1' => 'KIWI_API_KEY',
        'c2' => 'KIWI_AFFILIATE_ID',
    ],
    'agoda' => [
        'c1' => 'AGODA_SITE_ID',
        'c2' => 'AGODA_API_KEY',
    ],
    'hotelbeds' => [
        'c1' => 'HOTELBEDS_API_KEY',
        'c2' => 'HOTELBEDS_API_SECRET',
    ],
    'viator' => [
        'c1' => 'VIATOR_API_KEY',
    ],
    'tiqets' => [
        'c1' => 'TIQETS_API_KEY',
    ],
];

$readCredential = static function (string $name): ?string {
    $value = getenv($name);

    if ($value === false || $value === '') {
        $value = $_ENV[$name] ?? $_SERVER[$name] ?? null;
    }

    return is_string($value) && $value !== '' ? $value : null;
};

foreach ($credentialMap[$moduleName] ?? [] as $parameter => $environmentName) {
    if (empty($getvalue[0][$parameter])) {
        $credential = $readCredential($environmentName);

        if ($credential !== null) {
            $param[$parameter] = $credential;
        }
    }
}
