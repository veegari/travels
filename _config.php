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

define('server','db-a36b3402-b5aa-41eb-b250-6f6d63134762.eu-central-1.public.db.laravel.cloud');
define('dbname','yzb5f5nl48iclgze');
define('username','yzb5f5nl48iclgze');
define('password','1tS9mkWaxrAUP7HonOBE');