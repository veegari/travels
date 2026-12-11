<?php

// ======================= GOOGLE LOGIN CREATIONALS
const google_login = true;
$google_client_id = '48292472266-agb9cjbo6v6ala0cdrc4c1r936env6iu';

// ======================= Facebbok LOGIN CREATIONALS
const facebook_login = true;
$facebook_client_id = '1065505746900715';

// ======================= TWITTER LOGIN CREATIONALS
const twitter_login = false;
$twitter_consumer_key = 'MjVcT3r1vwAsSCN2hZqTCIpOc';
$twitter_consumer_secret = 'oG2vT3QmuWo6G9p5UlGQovtVZC45FI95dAxuTvZgz6IaTKvNoV';

// ======================= Instagram LOGIN CREATIONALS
const instagram_login = false;
$instagram_consumer_key = '1051319635876673';
$instagram_consumer_secret = '42cd4496926288cc9084e84ea06ef92a';

// SIGNUP NEW API KEY AT : https://www.ip2location.io
// ======================= IP2LOCATION.IO API CRDENTIALs
$geo_ip_cred = "BD365E594553B668F99B361F3CD95613";

// REQUEST TYPE 
$uri = explode('/', $_SERVER['REQUEST_URI']);
if ($_SERVER['HTTP_HOST'] == 'localhost') {
    $root = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . '/' . $uri[1];
    define("google_client_id", '48292472266-agb9cjbo6v6ala0cdrc4c1r936env6iu');
    define("facebook_client_id", '1065505746900715');
    define("twitter_consumer_key", 'yIJWHEnLiqSiTSM9Nw4vX8c7y');
    define("twitter_consumer_secret", 'Mn2Q5GsApaiOwLfYPsPX95OJuIuU85cyCcOrTxZsMhaAhYc9Fz');
    define("twitter_redirect_url", $root."/Social_Login");
    define("instagram_consumer_key", '1051319635876673');
    define("instagram_consumer_secret", '42cd4496926288cc9084e84ea06ef92a');
    // for check on localhost this comment line work
    // define("instagram_redirect_url", 'https://localhost/v9/Social_Login');
     define("instagram_redirect_url",  $root."/Social_Login");// run for server side this line work

} else {

    $root = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'];
    define("google_client_id", $google_client_id);
    define("facebook_client_id", $facebook_client_id);
    define("twitter_consumer_key", $twitter_consumer_key);
    define("twitter_consumer_secret", $twitter_consumer_secret);
    define("twitter_redirect_url", $root."Social_Login");
    define("instagram_consumer_key", $instagram_consumer_key);
    define("instagram_consumer_secret", $instagram_consumer_secret);
    define("instagram_redirect_url", $root."Social_Login");


}
// PHPTravels 9.1 credential aliases. Existing local credentials above remain authoritative.
if (!defined('API_LAYER_KEY')) define('API_LAYER_KEY', 'tV49I6NAZAujknDAtR6ywfhlBlytvZ9P');
if (!defined('api_layer_key')) define('api_layer_key', API_LAYER_KEY);
if (!defined('GEO_IP_CRED')) define('GEO_IP_CRED', isset($geo_ip_cred) ? $geo_ip_cred : '');
if (!defined('GOOGLE_MAP_KEY')) define('GOOGLE_MAP_KEY', '');
if (!defined('GOOGLE_CLIENT_ID')) define('GOOGLE_CLIENT_ID', defined('google_client_id') ? google_client_id : '');
if (!defined('FACEBOOK_CLIENT_ID')) define('FACEBOOK_CLIENT_ID', defined('facebook_client_id') ? facebook_client_id : '');
if (!defined('TWITTER_CONSUMER_KEY')) define('TWITTER_CONSUMER_KEY', defined('twitter_consumer_key') ? twitter_consumer_key : '');
if (!defined('TWITTER_CONSUMER_SECRET')) define('TWITTER_CONSUMER_SECRET', defined('twitter_consumer_secret') ? twitter_consumer_secret : '');
if (!defined('INSTAGRAM_CONSUMER_KEY')) define('INSTAGRAM_CONSUMER_KEY', defined('instagram_consumer_key') ? instagram_consumer_key : '');
if (!defined('INSTAGRAM_CONSUMER_SECRET')) define('INSTAGRAM_CONSUMER_SECRET', defined('instagram_consumer_secret') ? instagram_consumer_secret : '');
if (!defined('TWITTER_REDIRECT_URL')) define('TWITTER_REDIRECT_URL', defined('twitter_redirect_url') ? twitter_redirect_url : '');
if (!defined('INSTAGRAM_REDIRECT_URL')) define('INSTAGRAM_REDIRECT_URL', defined('instagram_redirect_url') ? instagram_redirect_url : '');
if (!defined('GOOGLE_LOGIN_ENABLED')) define('GOOGLE_LOGIN_ENABLED', defined('google_client_id') && google_client_id !== '');
if (!defined('FACEBOOK_LOGIN_ENABLED')) define('FACEBOOK_LOGIN_ENABLED', defined('facebook_client_id') && facebook_client_id !== '');
if (!defined('TWITTER_LOGIN_ENABLED')) define('TWITTER_LOGIN_ENABLED', defined('twitter_consumer_key') && twitter_consumer_key !== '');
if (!defined('INSTAGRAM_LOGIN_ENABLED')) define('INSTAGRAM_LOGIN_ENABLED', defined('instagram_consumer_key') && instagram_consumer_key !== '');
