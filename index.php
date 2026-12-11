<?php

    // Keep PHP diagnostics out of public responses in production.
    ini_set('display_errors', '0');
    ini_set('display_startup_errors', '0');
    ini_set('log_errors', '1');
    error_reporting(E_ALL);

    use AppRouter\Router;
    use Curl\Curl;
    use Medoo\Medoo;

    // GET SERVER ROOT PATH
    $root='https://'.$_SERVER['HTTP_HOST'];
    $root.= str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);
    define('root', $root);

    require_once "vendor/autoload.php";
    require_once "_config.php";
    require_once "App/Lib/router.php";

    // USER SESSION STATUS
    session_start();

    // ENVIROMENT OF API SERVER
    define('ENVIRONMENT', 'production');

    // DD FUNCTION FOR DEBUG RESPONSES
    function dd($d)
    {
    if (!headers_sent()) {
        header("Content-Type: application/json");
        print_r(json_encode($d, true));
    } else {
        echo '<pre>';
        print_r($d);
        echo '</pre>';
    }
    die;
    }

    // X-FRAME OPTIONS
    // header("X-Frame-Options: SAMEORIGIN");

    // ERROR 404 PAGE
    $router = new Router(function ($method, $path, $statusCode, $exception) {
    http_response_code($statusCode);

    // META DETAILS
    $meta = array(
    "title" => "404",
    "meta_title" => "404",
    "meta_desc" => "",
    "meta_img" => "",
    "meta_url" => "",
    "meta_author" => "",
    );

    views($meta,"404");

    });

    function clean_var($value){
    $value= strtolower(str_replace(' ', '-', $value));
    return $value;
    }

    // DIRECTION FUNCTION
    function REDIRECT($url)
    {
    echo '<script>window.location.replace("' . $url . '");</script>';
    die;
    }

    // ALERT MSG
    function ALERT_MSG($msg)
    {
    echo '<script>sessionStorage.setItem("alert_msg", "' . $msg . '")</script>';
    }

$api_key = "api_key001";
$base_cache = null;
$db_conn = null;

// Convert associative arrays to objects recursively for PHP 8.4 compatibility
function array_to_object($data) {
    // Medoo returns rows as arrays, while the application expects objects.
    // The base cache itself is an object, so recurse through objects as well.
    if (is_object($data)) {
        foreach ($data as $key => $value) {
            $data->{$key} = array_to_object($value);
        }
        return $data;
    }

    if (is_array($data)) {
        if (array_is_list($data)) {
            return array_map('array_to_object', $data);
        }

        $obj = new stdClass();
        foreach ($data as $key => $value) {
            $obj->{$key} = array_to_object($value);
        }
        return $obj;
    }

    return $data;
}

// SINGLETON DB CONNECTION (reused across base() calls and API routes)
function get_db() {
    global $db_conn;
    if ($db_conn !== null) {
        return $db_conn;
    }
    $dbUrl = getenv('DATABASE_URL') ?: ($_ENV['DATABASE_URL'] ?? ($_SERVER['DATABASE_URL'] ?? null));
    if ($dbUrl) {
        $p = parse_url($dbUrl);
        if ($p === false || empty($p['host']) || empty($p['path']) || empty($p['user'])) {
            error_log('Database configuration error: DATABASE_URL is invalid.');
            return false;
        }
        $host = $p['host'];
        $port = $p['port'] ?? 3306;
        $name = ltrim($p['path'], '/');
        $user = rawurldecode($p['user']);
        $pass = rawurldecode($p['pass'] ?? '');
    } else {
        $host = server;
        $port = dbport;
        $name = dbname;
        $user = username;
        $pass = password;
    }

    if ($host === '' || $name === '' || $user === '') {
        error_log('Database configuration error: set DB_HOST, DB_DATABASE and DB_USERNAME (and DB_PASSWORD if required).');
        return false;
    }

    try {
        $db_conn = new Medoo([
            'type' => 'mysql',
            'host' => $host,
            'port' => $port,
            'database' => $name,
            'username' => $user,
            'password' => $pass,
            'charset' => 'utf8mb4',
            'option' => [
                PDO::ATTR_TIMEOUT => 5,
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]
        ]);
    } catch (Exception $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return false;
    }
    return $db_conn;
}

// CURRENCY CONVERSION HELPER
function conv_price($db, $price, $cur, $defCurName) {
    if (empty($price)) {
        return 0;
    }
    $curRate = $db->select("currencies", ["rate"], ["name" => $cur]);
    $defRate = $db->select("currencies", ["rate"], ["name" => $defCurName]);
    if (empty($curRate) || empty($defRate)) {
        return 0;
    }
    return ceil(str_replace(',', '', $price) / $defRate[0]['rate']) * $curRate[0]['rate'];
}

function base() {
    global $api_key, $base_cache;
    if ($base_cache !== null) {
        return $base_cache;
    }
    // Session cache: reuse data across requests within the same user session (5 minutes)
    if (isset($_SESSION['cached_response']) && time() < $_SESSION['cache_expire']) {
        $base_cache = array_to_object($_SESSION['cached_response']);
        return $base_cache;
    }

    $db = get_db();
    if (!$db) {
        include "App/Controllers/DemoController.php";
        die;
    }

    // CURRENCIES + LANGUAGES + PAYMENT GATEWAYS
    // DEFAULT CURRENCY + LANGUAGE
    $defCur = $db->select("currencies", "*", ["status" => 1, "default" => 1]);
    $defCurName = !empty($defCur) ? $defCur[0]['name'] : 'USD';
    $cur = !empty($_POST["currency"]) ? $_POST["currency"] : $defCurName;
    $defLang = $db->select("languages", "*", ["status" => 1, "default" => 1]);
    $lang = !empty($_POST["language"]) ? $_POST["language"] : (!empty($defLang) ? $defLang[0]['name'] : 'en');

    // APP SETTINGS + MODULES
    $data = $db->select("settings", "*", []);
    $modules = $db->select("modules", "*", ["status" => 1]);

    $currencies = $db->select("currencies", [
        "[>]countries" => ["country" => "iso"]
    ], [
        "countries.nicename",
        "currencies.name",
        "currencies.default",
        "currencies.status",
        "currencies.rate",
        "countries.iso",
    ], ["status" => 1]);
    $languages = $db->select("languages", "*", ["status" => 1]);
    $payment_gateways = $db->select("payment_gateways", "*", ["status" => 1]);
    // SUGGESTIONS
    $hotels_suggestions = $db->select("hotels_suggestions", [
        "[>]locations" => ["city" => "city"]
    ], [
        "locations.country",
        "locations.id",
        "hotels_suggestions.city",
        "hotels_suggestions.status",
        "hotels_suggestions.order",
    ], ["hotels_suggestions.status" => 1, "ORDER" => ["hotels_suggestions.order" => "DESC"]]);
    $cars_suggestions = $db->select("cars_suggestions", [
        "[>]flights_airports" => ["city_airport" => "code"]
    ], [
        "flights_airports.country",
        "flights_airports.airport",
        "flights_airports.city",
        "cars_suggestions.city_airport",
        "cars_suggestions.status",
    ], ["cars_suggestions.status" => 1, "ORDER" => ["cars_suggestions.order" => "ASC"]]);

    $tours_suggestions = $db->select("tours_suggestions", [
        "[>]locations" => ["city" => "city"]
    ], [
        "locations.country",
        "locations.id",
        "tours_suggestions.city",
        "tours_suggestions.status",
        "tours_suggestions.order",
    ], ["tours_suggestions.status" => 1, "ORDER" => ["tours_suggestions.order" => "DESC"]]);
    $featured_data = $db->select("flights_featured", [
        "[>]flights_airports(origin)" => ["from_airport" => "code"],
        "[>]flights_airports(destination)" => ["to_airport" => "code"],
        "[>]flights_airlines(airline)" => ["airline" => "code"]
    ], [
        "origin.city(origin)",
        "destination.city(destination)",
        "flights_featured.status(status)",
        "flights_featured.price(price)",
        "flights_featured.from_airport(origin_code)",
        "flights_featured.to_airport(destination_code)",
        "flights_featured.airline(airline)",
        "flights_featured.id(id)",
        "airline.name(airline_name)"
    ]);

    $featured_flight = [];
    foreach ($featured_data as $v) {
        if ($v['status'] == 1) {
            $featured_flight[] = [
                "id" => $v['id'],
                "origin_code" => $v['origin_code'],
                "origin" => $v['origin'],
                "destination_code" => $v['destination_code'],
                "destination" => $v['destination'],
                "price" => number_format((float) conv_price($db, $v['price'], $cur, $defCurName), 2, '.', ''),
                "airline_name" => $v['airline_name'],
                "airline" => $v['airline'],
            ];
        }
    }
    $featured_flight = array_slice($featured_flight, 0, 3);
    empty($featured_flight) ? $featured_flight = "" : null;
    // FLIGHTS SUGGESTIONS
    $flights_suggestion = $db->select("flights_suggestions", [
        "[>]flights_airports" => ["city_airport" => "code"]
    ], [
        "flights_airports.country",
        "flights_airports.airport",
        "flights_airports.city",
        "flights_suggestions.city_airport",
        "flights_suggestions.type",
        "flights_suggestions.status",
    ]);
    $flights_suggestions = [];
    foreach ($flights_suggestion as $v) {
        if ($v['status'] == 1) {
            $flights_suggestions[] = [
                "country" => $v['country'],
                "airport" => $v['airport'],
                "city" => $v['city'],
                "city_airport" => $v['city_airport'],
                "type" => $v['type'],
            ];
        }
    }
    empty($flights_suggestions) ? $flights_suggestions = "" : null;

    // FEATURED TOURS
    $featured_tours = $db->select("tours", [
        "tours.id",
        "tours.tour_basic_price",
        "tours.module",
        "tours.name",
        "tours.img",
        "tours.location",
        "tours.stars",
        "tours.status",
    ], ["tours.status" => 1, "tours.featured" => 1, "ORDER" => ["id" => "ASC"]]);
    $tours = [];
    foreach ($featured_tours as $v) {
        $cp = conv_price($db, $v['tour_basic_price'], $cur, $defCurName);
        if ($cp != 0) {
            $tours[] = (object)[
                "id" => $v['id'],
                "basic_price" => $v['tour_basic_price'],
                "adult" => 2,
                "child" => 0,
                "infants" => 0,
                "supplier" => $v['module'],
                "name" => $v['name'],
                "img" => $v['img'],
                "location" => $v['location'],
                "stars" => $v['stars'],
                "status" => $v['status'],
                "price" => number_format((float) $cp, 2),
            ];
        }
    }

    // FEATURED CARS
    $featured_cars = $db->select("cars", [
        "cars.id",
        "cars.price",
        "cars.module",
        "cars.currency",
        "cars.name",
        "cars.img",
        "cars.airport_code",
        "cars.stars",
        "cars.status",
    ], ["cars.status" => 1, "cars.featured" => 1, "ORDER" => ["id" => "ASC"]]);
    $cars = [];
    foreach ($featured_cars as $v) {
        $cp = conv_price($db, $v['price'], $cur, $defCurName);
        if ($cp != 0) {
            $cars[] = (object)[
                "id" => $v['id'],
                "cars_price" => $v['price'],
                "adult" => 2,
                "child" => 0,
                "infants" => 0,
                "supplier" => $v['module'],
                "currency" => $v['currency'],
                "name" => $v['name'],
                "img" => $v['img'],
                "location" => $v['airport_code'],
                "stars" => $v['stars'],
                "status" => $v['status'],
                "price" => number_format((float) $cp, 2),
            ];
        }
    }

    // FEATURED HOTELS
    $featured_hotels = $db->select("hotels", [
        "[>]locations" => ["location" => "city"]
    ], [
        "hotels.id",
        "locations.city",
        "locations.country",
        "hotels.name",
        "hotels.img",
        "hotels.location",
        "hotels.stars",
        "hotels.status",
    ], ["hotels.status" => 1, "hotels.featured" => 1, "ORDER" => ["id" => "ASC"]]);
    $hotels = [];
    foreach ($featured_hotels as $v) {
        $rr = $db->get("hotel_contract_rates", [
            "[>]hotel_rate_contracts" => ["contract_id" => "id"]
        ], [
            "hotel_contract_rates.rate_amount",
            "hotel_contract_rates.currency",
        ], [
            "hotel_contract_rates.hotel_id" => $v['id'],
            "hotel_contract_rates.rate_label" => "Double sharing",
            "hotel_rate_contracts.contract_name" => "2027 Tanzania Wild Camps Rack Rates",
            "hotel_rate_contracts.status" => "active",
            "ORDER" => ["hotel_contract_rates.rate_amount" => "ASC"],
        ]);
        $rd = $db->select('hotels_rooms', [
            "[>]hotels_rooms_options" => ["id" => "room_id"]
        ], ['hotels_rooms_options.price'], ['hotel_id' => $v['id']]);
        $cp = conv_price($db, $rd[0]['price'] ?? 0, $cur, $defCurName);
        $hotels[] = (object)[
            "id" => $v['id'],
            "city" => $v['city'],
            "country" => $v['country'],
            "name" => $v['name'],
            "img" => $v['img'],
            "location" => $v['location'],
            "stars" => $v['stars'],
            "status" => $v['status'],
            "price" => $cp != 0 ? number_format((float) $cp, 2) : null,
            "starting_price" => !empty($rr['rate_amount']) ? number_format((float) $rr['rate_amount'], 2) : null,
            "starting_price_currency" => !empty($rr['currency']) ? $rr['currency'] : null,
        ];
    }

    // VACATION RENTALS
    $vrMod = $db->select("modules", ["status"], [
        "name" => "vacation_rentals",
        "type" => "vacation_rentals",
    ]);
    $featured_vacation_rentals = [];
    if (!empty($vrMod) && $vrMod[0]["status"] == 1) {
        $featured_vacation_rentals = $db->select("vacation_rentals", [
            "id", "name", "property_type", "nightly_rate", "currency", "city", "country", "img",
        ], [
            "status" => "1",
            "featured" => "1",
            "ORDER" => ["id" => "DESC"],
            "LIMIT" => [0, 6],
        ]);
    }

    // PROPERTIES
    $propMod = $db->select("modules", ["status"], [
        "name" => "properties",
        "type" => "properties",
    ]);
    $featured_properties = [];
    if (!empty($propMod) && $propMod[0]["status"] == 1) {
        $featured_properties = $db->select("properties", [
            "id", "name", "listing_type", "property_type", "price", "currency", "rent_period", "city", "country", "img",
        ], [
            "status" => "1",
            "featured" => "1",
            "ORDER" => ["id" => "DESC"],
            "LIMIT" => [0, 6],
        ]);
    }

    // CMS PAGES + TRANSLATIONS
    $cms_pages = $db->select("cms", [
        "[>]cms_menu" => ["menu_id" => "id"]
    ], [
        "cms_menu.name",
        "cms.page_name",
        "cms.slug_url",
        "cms.id",
    ], ["status" => 1]);
    $dlrow = $db->select("languages", "*", ["name" => $lang]);
    $cms = [];
    foreach ($cms_pages as $v) {
        $tid = (!empty($dlrow) && isset($dlrow[0]['id'])) ? $dlrow[0]['id'] : null;
        $tr = $tid ? $db->select("cms_translations", "*", ["page_id" => $v['id'], 'language_id' => $tid]) : [];
        $pt = (!empty($tr) && !empty($tr[0]['post_title'])) ? $tr[0]['post_title'] : str_replace('-', ' ', $v['slug_url']);
        $cms[] = (object)['name' => $v['name'], 'page_name' => $pt, 'slug_url' => $v['slug_url']];
    }

    // FEATURED BLOG
    $blog = $db->select("blogs", [
        "blogs.post_title",
        "blogs.post_slug",
        "blogs.post_img",
        "blogs.id",
    ], ["status" => 1, "LIMIT" => 3, "ORDER" => ["blogs.id" => "DESC"]]);

    $base_cache = (object)[
        "app" => $data[0] ?? null,
        "modules" => $modules,
        "currencies" => $currencies,
        "languages" => $languages,
        "featured_hotels" => $hotels,
        "featured_tours" => $tours,
        "featured_cars" => $cars,
        "featured_properties" => $featured_properties,
        "featured_vacation_rentals" => $featured_vacation_rentals,
        "hotels_suggestions" => $hotels_suggestions,
        "cars_suggestions" => $cars_suggestions,
        "tours_suggestions" => $tours_suggestions,
        "featured_flights" => $featured_flight,
        "flights_suggestions" => $flights_suggestions,
        "payment_gateways" => $payment_gateways,
        "cms" => $cms,
        "featured_blog" => $blog,
    ];

    $_SESSION['cached_response'] = $base_cache;
    $_SESSION['cache_expire'] = time() + 300; // Cache for 5 minutes (was 0.1s)
    $base_cache = array_to_object($base_cache);
    return $base_cache;
}

// Set session variables from base data for legacy code compatibility
if (!isset($_SESSION['phptravels_client_currency'])) {
    $_SESSION['phptravels_client_currency'] = isset($base_cache->currencies) && !empty($base_cache->currencies)
        ? array_values(array_filter($base_cache->currencies, fn($c) => $c->default == 1))[0]->name
        : 'USD';
}
if (!isset($_SESSION['phptravels_client_language_name'])) {
    $_SESSION['phptravels_client_language_name'] = isset($base_cache->languages) && !empty($base_cache->languages)
        ? $base_cache->languages[0]->name ?? 'en'
        : 'en';
}
if (!isset($_SESSION['phptravels_client_language_country'])) {
    $_SESSION['phptravels_client_language_country'] = isset($base_cache->languages) && !empty($base_cache->languages)
        ? $base_cache->languages[0]->country_id ?? ''
        : '';
}
/* INIT MULTI LANG */
    require './App/Lib/I18n/i18n.class.php';
    $i18n = new i18n('./lang/{LANGUAGE}.json', './cache/', 'us');

    $default_lang = array_values(array_filter(base()->languages, fn($obj) => (is_array($obj) ? ($obj['default'] ?? 0) : ($obj->default ?? 0)) == 1));

    // CHECK IF LANGUAGE EXIST IN SESSION
    if (isset($_SESSION['phptravels_client_language_country'])) {
        $i18n->setForcedLang($_SESSION['phptravels_client_language_country']);
        $i18n->init();
    } else {
        // Fallback: use default language from base data
        $default_lang = array_values(array_filter(base()->languages, fn($obj) => (is_array($obj) ? ($obj['default'] ?? 0) : ($obj->default ?? 0)) == 1));
        $_SESSION['phptravels_client_language_dir'] = !empty($default_lang)
            ? $default_lang[0]->type ?? 'ltr'
            : 'ltr';
        $country_id = !empty($default_lang)
            ? $default_lang[0]->country_id ?? ''
            : '';
        $i18n->setForcedLang(strtolower($country_id));
        $i18n->init();
    }

    // SESSION SET DEFAULT LANGUAGE
    $router->get('/language/(.+)/(.+)/(.+)', function ($country, $name, $dir) {
        $_SESSION['phptravels_client_language_country'] = $country;
        $_SESSION['phptravels_client_language_name'] = $name;
        $_SESSION['phptravels_client_language_dir'] = $dir;
        REDIRECT(root);
    });

    // SESSION SET DEFAULT LANGUAGE
    $router->get('/(currency)/(.+)', function ($currency, $code) {
        $_SESSION['phptravels_client_currency'] = $code;
        if(!empty($_SESSION["data_flight"]) && !empty($_SESSION["url"])) {
            unset($_SESSION["data_flight"]);
            unset($_SESSION["url"]);
        }
        REDIRECT(root);
    });

$app = base()->app;
$site_offline = is_array($app) ? ($app['site_offline'] ?? 0) : ($app->site_offline ?? 0);
if($site_offline==1){
        echo base()->app->offline_message;
        echo '<style>body{display: flex; justify-content: center; align-items: center; font-family: sans-serif;}</sctyle>';
        die;
    }

    // REDIRECT USER TO LOGIN WHEN NO GUEST BOOKING ALLOWED
$app = base()->app;
$guest_booking = is_array($app) ? ($app['guest_booking'] ?? 1) : ($app->guest_booking ?? 1);
if (!isset($_SESSION['phptravels_client'])) {
        if($guest_booking==0){

            $segments = array_values(array_filter(explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/'))));

            if
                (isset($segments[0]) && (
                        $segments[0] == 'login' ||
                        $segments[0] == 'signup' ||
                        $segments[0] == 'signup_success' )

                or
                isset($segments[1]) && (
                    $segments[1] == 'activation')
                )
            {

            } else {
                REDIRECT(root . 'login');
            }

        }
    }

    function GET($endpoint){
        global $api_key;
        $params['api_key'] = $api_key;
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, root . "./" . $endpoint);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
        $response = curl_exec($ch);
        curl_close($ch);
        return json_decode($response);
    }

    function POST($endpoint,$params){

        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => root . "./" . $endpoint,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 15,
CURLOPT_SSL_VERIFYPEER => false,
CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $params,
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);

    }

    function POST_MODULES($endpoint,$params){

        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => $endpoint,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 15,
CURLOPT_SSL_VERIFYPEER => false,
CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $params,
        ));
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);

    }

    // AIRLINE LOGO FUNCTION
    function airline_logo($name){

        $url = "https://assets.duffel.com/img/airlines/for-light-background/full-color-logo/";

        if (empty($name)){
            $img = root."assets/img/no_flight.png";
        } else {

            // SHOW MISSING AIRINES LOGOS
            if ($name=="G9"){
                $img = root."assets/img/airlines/G9.png";
            } else if ($name=="F3"){
                $img = root."assets/img/airlines/F3.png";
            }else {
                $img = $url.$name.".svg";
            }

        }

        return $img;
    }

    // ADD SESSION TO FUNCTION
    // $_SESSION['app'] = base();

    if (!isset($_SESSION['app'])){
        // $_SESSION['app'] = base();
    }

    // SET DEFAUT CURRENCY IF DOES NOT HAVE ONE
    if (!isset($_SESSION['phptravels_client_currency'])){
        foreach (app()->currencies as $currency){ if($currency->default == 1){
            $_SESSION['phptravels_client_currency'] = $currency->name;
        } }
    }

    define('currency',$_SESSION['phptravels_client_currency'] );
    define('dev', 0 );
    define('duration', 5 );

    function app(){ return base(); }

    define('meta_url', "");
    define('meta_author', "");

    // DEFINE TEMAPLTE VIEWS
    define('invoice_layout', "App/Views/Invoice_layout.php");
    define('layout', "App/Views/Invoice_layout.php");

    function views($meta,$view){

        $body = "App/Views/".$view.".php";
        include "App/Views/Main.php";

    }

    $current_uri = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

    // GET CLIENT IP
    function user_ip(){

        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if (getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if (getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if (getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if (getenv('HTTP_FORWARDED'))
            $ipaddress = getenv('HTTP_FORWARDED');
        else if (getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'no-ip';
        return $ipaddress;

    }

    $router->get('sd', function () {
        session_destroy();
        echo '
        <style>body{background:#545454;display:flex;justify-content:center;align-items: center;}</style>
        <svg width="44" height="44" viewBox="0 0 44 44" xmlns="http://www.w3.org/2000/svg" stroke="#fff"> <g fill="none" fill-rule="evenodd" stroke-width="2"> <circle cx="22" cy="22" r="1"> <animate attributeName="r" begin="0s" dur="1.8s" values="1; 20" calcMode="spline" keyTimes="0; 1" keySplines="0.165, 0.84, 0.44, 1" repeatCount="indefinite" /> <animate attributeName="stroke-opacity" begin="0s" dur="1.8s" values="1; 0" calcMode="spline" keyTimes="0; 1" keySplines="0.3, 0.61, 0.355, 1" repeatCount="indefinite" /> </circle> <circle cx="22" cy="22" r="1"> <animate attributeName="r" begin="-0.9s" dur="1.8s" values="1; 20" calcMode="spline" keyTimes="0; 1" keySplines="0.165, 0.84, 0.44, 1" repeatCount="indefinite" /> <animate attributeName="stroke-opacity" begin="-0.9s" dur="1.8s" values="1; 0" calcMode="spline" keyTimes="0; 1" keySplines="0.3, 0.61, 0.355, 1" repeatCount="indefinite" /> </circle> </g> </svg>
        <meta http-equiv="refresh" content="1; URL=' . root . '"/>';
    });

    // GENEARATE QR FOR INVOICE PAGE
    $router->post('qr', function () {
        define("QRSERVER", "https://api.qrserver.com/");
        function get_qr($to_encode) {
            $size = 100;
            $encode_d = urlencode($to_encode);
            return '<img src="'.QRSERVER.'v1/create-qr-code/?data='.$encode_d.'&size='.$size.'x'.$size.'" alt="'.$to_encode.'" title="'.$to_encode.'" />';
        }
            if($_POST['get_qr']) {
                echo get_qr($_POST['get_qr']);
            };
    });

    // AUTOLOAD CONTROLLERS
    $controllers = [
        "HomeController",
        "HotelsController",
        "AccountsController",
        "BlogsController",
        "CarsController",
        "CmsController",
        "FlightsController",
        "GlobalController",
        "OffersController",
        "ToursController",
        "VisaController",
        "PaymentController",
        "PropertiesController",
        "VacationRentalsController"
    ];

    foreach ($controllers as $controller) {
        require_once "App/Controllers/{$controller}.php";
    }

    // DYNAMIC CONTROLLERS FOR PAYMENT GATEWAYS
    $controller = 'App/Controllers/Gateways';
    $indir = array_filter(scandir($controller), function ($item) use ($controller) {
        return !is_dir($controller . '/' . $item);
    });

    foreach ($indir as $key => $value) {
        include $controller . '/' . $value;
    }

    // GENERATE CSRF TOKEN
    function CSRF(){

        // dd($_REQUEST);
        // if ($_SERVER['REQUEST_METHOD'] === 'POST' AND $_POST['form_token'] == $_POST['form_token'] ) {
        if (isset($_POST['form_token']) ) {
            if (isset($_POST["form_token"]) && isset($_SESSION["form_token"]) && $_POST["form_token"]==$_SESSION["form_token"]) {
            } else {
                echo '<body style="background: #282828; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; gap: 25px; text-decoration: none !important;">';
                echo '<p role="alert">Incorrect CSRF Token</p>';
                echo '<a style="text-decoration: none; color: #141414; background: orange; padding: 14px 25px; border-radius: 6px;" href="javascript:window.history.back();">Back</a>';
                echo '</body>';
                die;
            }
        }

        $_SESSION["form_token"] = bin2hex(random_bytes(32));
    }

    // MAIL SENDER FUNCTION
    function MAILER($template,$title,$content,$receiver_email,$receiver_name){

        // Presuming base() function fetches config each time; caching those calls
        $config = base()->app;
        $sender_name = $config->email_sender_name;
        $sender_email = $config->email_sender_email;
        $api_key = $config->email_api_key;

        $website_url = root('../');

        // Check if cached template exists and is still valid
        $cachedTemplatePath = "./cache/".$template.".cache";
        if (file_exists($cachedTemplatePath) && (time() - filemtime($cachedTemplatePath)) < 86400) { // 86400 seconds = 24 hours
        $views = file_get_contents($cachedTemplatePath);
        } else {
        ob_start();
        include "./email/".$template.".php";
        $views = ob_get_clean();
        file_put_contents($cachedTemplatePath, $views);
        }

        $params = [
        "api_key" => $api_key,
        "to" => ["$receiver_name <$receiver_email>"],
        "sender" => "$sender_name <$sender_email>",
        "subject" => $title,
        "html_body" => $views,
        ];

        // Initialize cURL only once if you're sending multiple emails in a loop
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.smtp2go.com/v3/email/send");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

        // If you loop through multiple emails, move the curl_exec into the loop
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($params));
        $res = curl_exec($ch);

        curl_close($ch);
        // Optionally log or echo the response

    }

    // STORE LOGS TO LOGGING FILE
    function logs($SearchType)
    {
        // $log = "IP: " . $_SERVER['REMOTE_ADDR'] . ' - ' . date("F j, Y, g:i a") . '- Type => ' . $SearchType . ' - URL => ' . $_GET['url'] . PHP_EOL .
        //     "------------------------------------" . PHP_EOL;
        // $logs_path = "App/Logs";
        // if (!file_exists($logs_path)) {
        //     mkdir("App/Logs", 0777);
        // } else {
        // }
        // ;
        // file_put_contents('App/Logs/log_' . date("j.n.Y") . '.log', $log, FILE_APPEND);
    };

    function SEARCH_SESSION($MODULE, $CITY){
    };

    $router->dispatchGlobal();