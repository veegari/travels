<?php

/**
 * Legacy PHPTravel credential compatibility layer.
 *
 * Secrets must be supplied by the deployment environment. This file intentionally
 * contains no live credentials and keeps the legacy constant names available
 * while the application is being migrated to Laravel.
 */

$google_client_id = getenv('GOOGLE_CLIENT_ID') ?: '';
$facebook_client_id = getenv('FACEBOOK_CLIENT_ID') ?: '';
$twitter_consumer_key = getenv('TWITTER_CONSUMER_KEY') ?: '';
$twitter_consumer_secret = getenv('TWITTER_CONSUMER_SECRET') ?: '';
$instagram_consumer_key = getenv('INSTAGRAM_CONSUMER_KEY') ?: '';
$instagram_consumer_secret = getenv('INSTAGRAM_CONSUMER_SECRET') ?: '';
$geo_ip_cred = getenv('GEO_IP_CRED') ?: '';
$api_layer_key = getenv('API_LAYER_KEY') ?: '';
$google_map_key = getenv('GOOGLE_MAP_KEY') ?: '';

$is_https = (
    (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
);
$scheme = $is_https ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$root = $scheme . $host;

if ($host === 'localhost' && !empty($_SERVER['SCRIPT_NAME'])) {
    $uri = explode('/', $_SERVER['REQUEST_URI'] ?? '/');
    $root .= '/' . ($uri[1] ?? '');
}

// Keep legacy constant names for existing integrations.
$legacy_constants = [
    'google_login' => $google_client_id !== '',
    'facebook_login' => $facebook_client_id !== '',
    'twitter_login' => $twitter_consumer_key !== '' && $twitter_consumer_secret !== '',
    'instagram_login' => $instagram_consumer_key !== '' && $instagram_consumer_secret !== '',
    'google_client_id' => $google_client_id,
    'facebook_client_id' => $facebook_client_id,
    'twitter_consumer_key' => $twitter_consumer_key,
    'twitter_consumer_secret' => $twitter_consumer_secret,
    'twitter_redirect_url' => $root . '/Social_Login',
    'instagram_consumer_key' => $instagram_consumer_key,
    'instagram_consumer_secret' => $instagram_consumer_secret,
    'instagram_redirect_url' => $root . '/Social_Login',
    'API_LAYER_KEY' => $api_layer_key,
    'api_layer_key' => $api_layer_key,
    'GEO_IP_CRED' => $geo_ip_cred,
    'GOOGLE_MAP_KEY' => $google_map_key,
    'GOOGLE_CLIENT_ID' => $google_client_id,
    'FACEBOOK_CLIENT_ID' => $facebook_client_id,
    'TWITTER_CONSUMER_KEY' => $twitter_consumer_key,
    'TWITTER_CONSUMER_SECRET' => $twitter_consumer_secret,
    'INSTAGRAM_CONSUMER_KEY' => $instagram_consumer_key,
    'INSTAGRAM_CONSUMER_SECRET' => $instagram_consumer_secret,
    'TWITTER_REDIRECT_URL' => $root . '/Social_Login',
    'INSTAGRAM_REDIRECT_URL' => $root . '/Social_Login',
    'GOOGLE_LOGIN_ENABLED' => $google_client_id !== '',
    'FACEBOOK_LOGIN_ENABLED' => $facebook_client_id !== '',
    'TWITTER_LOGIN_ENABLED' => $twitter_consumer_key !== '' && $twitter_consumer_secret !== '',
    'INSTAGRAM_LOGIN_ENABLED' => $instagram_consumer_key !== '' && $instagram_consumer_secret !== '',
];

foreach ($legacy_constants as $name => $value) {
    if (!defined($name)) {
        define($name, $value);
    }
}
