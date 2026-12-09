<?php
// HEADERS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header("X-Frame-Options: SAMEORIGIN");


/*==================
THIS FUNCTION RETRIEVES A LIST OF ALL ACTIVE HOTEL MODULES
==================*/
function gethotelmodules()
{
    $conn = openconn(); // Open a connection to the database.
// Select all modules of type 'hotels' from the database
    $respose = $conn->select("modules", ['id', 'name'], ["type" => 'hotels', 'status' => 1]);
    // Create an empty array to store the module data
    $data = [];
    // Loop through the results and add any active modules (excluding the 'flights' module itself)
    foreach ($respose as $module) {
        if ($module['name'] != 'hotels') {
            $data[] = array(
                'name' => $module['name'],
                'id' => $module['id']
            );
        }
    }
    // Return the list of active modules
    return $data;
}

/*==================
THIS FUNCTION RETRIEVES THE HOTEL MODULES DATA FROM DATABASE
==================*/
function gethotelmoduledata($modulename)
{
    $conn = openconn(); // Open a connection to the database.
    // Use the database connection to select data from the 'modules' table where the name matches the input.
    $response = $conn->select("modules", "*", ["name" => $modulename]);
    // Return the results.
    return $response;
}

/*==================
THIS FUNCTION IS USED TO SEND A CURL REQUEST TO FETCH THE DATA OF OTHER API'S BY PASSING THE REQUIRED PARAMETERS
==================*/
function sendhotelRequest($req_method = 'GET', $service = '', $payload = [], $_headers = [])
{
    // Get the URL from the payload and remove it from the array
    $url = $payload['endpoint'];
    unset($payload['endpoint']);

    // Set up cURL options
    $curl = curl_init();
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true); // Return the response instead of outputting it
    curl_setopt($curl, CURLOPT_ENCODING, ""); // Handle all encodings
    curl_setopt($curl, CURLOPT_MAXREDIRS, 10); // Follow up to 10 redirects
    curl_setopt($curl, CURLOPT_TIMEOUT, 30); // Time out after 30 seconds
    curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1); // Use HTTP/1.1

    // Set the request method and payload

    if ($req_method == 'POST') {
        curl_setopt($curl, CURLOPT_POST, true); // Use POST method
        curl_setopt($curl, CURLOPT_POSTFIELDS, $payload); // Include payload in request
    } else {
        curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "GET"); // Use GET method
        $url = $url . "?" . http_build_query($payload); // Add payload to URL as query string
    }

    // Set headers
    $headers[] = "cache-control: no-cache"; // Add default cache control header
    if (!empty($headers)) {
        $headers = array_merge($headers, $_headers); // Merge additional headers
        curl_setopt($curl, CURLOPT_HTTPHEADER, $headers); // Set headers in request
    }
    // Set the URL and execute the request
    curl_setopt($curl, CURLOPT_URL, $url);
    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    // Handle errors
    if ($err) {
        $response = $err;
    }

    // Return the response or error message
    return $response;
}

/*==================
THIS FUNCTION IS USED TO SET THE MARKUP PRICE
==================*/
function markup_price($module_id, $price, $date, $location)
{
    $conn = openconn();
    $markup = $conn->select('markups', "*", ['type' => 'hotels', 'module_id' => $module_id, 'status' => 1]);
    $response = '';
    if (!empty($markup)) {
        //THIS CODE CHECKS IF THE DATES ARE PRESENT OR NOT AND MAKES A SAME FORMAT OF DATE
        $city_id = $conn->select('locations', ['id'], ['city' => $location]);
        $city_id = ($city_id[0]['id'] != null) ? $city_id[0]['id'] : "";
        $checkin = new DateTime($date[0]);
        $checkout = new DateTime($date[1]);
        if (($markup[0]['from_date'] != null && $markup[0]['to_date'] != null)) {
            $from_date = new DateTime($markup[0]['from_date']);
            $to_date = new DateTime($markup[0]['to_date']);
        } else {
            $from_date = "";
            $to_date = "";
        }

        if ((($from_date <= $checkin && $to_date >= $checkout) || $markup[0]['location'] == $city_id) && $markup[0]['user_id'] == null) {
            $response = $price + ($markup[0]['b2c_markup'] * $price) / 100;
        } else if ($markup[0]['user_id'] != null) {
            $response = $price + ($markup[0]['b2b_markup'] * $price) / 100;
        } else {
            $response = ($markup[0]['b2c_markup'] != null) ? $price + ($markup[0]['b2c_markup'] * $price) / 100 : $price + ($markup[0]['user_markup'] * $price) / 100;
        }
    } else {
        $response = $price;
    }
    return $response;
}

function hotel_twc_managed_room_description()
{
    return 'Tanzania Wild Camps managed inventory category. Set physical room quantity in Admin > Hotels > Rooms. Room rates come from active rack-rate contracts.';
}

function hotel_twc_is_managed_room($roomDescription)
{
    return is_string($roomDescription)
        && strpos($roomDescription, 'Tanzania Wild Camps managed inventory category.') === 0;
}

function hotel_twc_parse_date($value)
{
    if (!is_string($value)) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if ($date === false
        || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        || $date->format('Y-m-d') !== $value) {
        return null;
    }

    return $date;
}

function hotel_twc_date_in_period($date, $period)
{
    $monthDay = (int) $date->format('md');
    preg_match_all('/(\d{1,2})\s+([A-Za-z]{3})\s*-\s*(\d{1,2})\s+([A-Za-z]{3})/', $period, $ranges, PREG_SET_ORDER);

    foreach ($ranges as $range) {
        $start = DateTimeImmutable::createFromFormat('!j M', $range[1] . ' ' . $range[2]);
        $end = DateTimeImmutable::createFromFormat('!j M', $range[3] . ' ' . $range[4]);
        if ($start === false || $end === false) {
            continue;
        }

        $startMonthDay = (int) $start->format('md');
        $endMonthDay = (int) $end->format('md');
        if ($startMonthDay <= $endMonthDay
            ? $monthDay >= $startMonthDay && $monthDay <= $endMonthDay
            : $monthDay >= $startMonthDay || $monthDay <= $endMonthDay) {
            return true;
        }
    }

    return false;
}

function hotel_twc_rate_for_date($rates, $rateLabel, $date)
{
    foreach ($rates as $rate) {
        if ($rate['rate_label'] === $rateLabel && hotel_twc_date_in_period($date, $rate['period_label'])) {
            return (float) $rate['rate_amount'];
        }
    }

    return null;
}

function hotel_twc_stay_quote($db, $hotelId, $roomName, $adults, $roomCount, $checkin, $checkout)
{
    $start = hotel_twc_parse_date($checkin);
    $end = hotel_twc_parse_date($checkout);
    $adults = (int) $adults;
    $roomCount = (int) $roomCount;
    $capacity = array('Single' => 1, 'Double' => 2, 'Triple' => 3);

    if ($start === null || $end === null || $end <= $start
        || !isset($capacity[$roomName])
        || $roomCount < 1
        || $adults < $roomCount
        || $adults > $capacity[$roomName] * $roomCount
        || ($roomName === 'Single' && $adults !== $roomCount)) {
        return null;
    }

    $year = (int) $start->format('Y');
    if ((int) $end->modify('-1 day')->format('Y') !== $year) {
        return null;
    }

    $rates = $db->select(
        'hotel_contract_rates',
        array(
            '[>]hotel_rate_contracts' => array('contract_id' => 'id')
        ),
        array(
            'hotel_contract_rates.period_label',
            'hotel_contract_rates.rate_label',
            'hotel_contract_rates.rate_amount',
        ),
        array(
            'hotel_contract_rates.hotel_id' => $hotelId,
            'hotel_rate_contracts.contract_name' => $year . ' Tanzania Wild Camps Rack Rates',
            'hotel_rate_contracts.contract_year' => $year,
            'hotel_rate_contracts.status' => 'active',
        )
    );

    if (empty($rates)) {
        return null;
    }

    $doubleRooms = 0;
    $singleRooms = 0;
    $thirdGuests = 0;
    if ($roomName === 'Double') {
        $doubleRooms = $adults - $roomCount;
        $singleRooms = $roomCount - $doubleRooms;
    } elseif ($roomName === 'Triple') {
        $thirdGuests = max(0, $adults - 2 * $roomCount);
        $doubleRooms = min($roomCount, $adults - $roomCount);
        $singleRooms = $roomCount - $doubleRooms;
    } else {
        $singleRooms = $roomCount;
    }

    $total = 0;
    $nights = 0;
    for ($night = $start; $night < $end; $night = $night->modify('+1 day')) {
        if ((int) $night->format('Y') !== $year) {
            return null;
        }

        $singleRate = hotel_twc_rate_for_date($rates, 'Single room', $night);
        $doubleRate = hotel_twc_rate_for_date($rates, 'Double sharing', $night);
        $thirdRate = hotel_twc_rate_for_date($rates, 'Third person sharing', $night);
        if ($singleRate === null || $doubleRate === null || $thirdRate === null) {
            return null;
        }

        $total += ($singleRooms * $singleRate)
            + ($doubleRooms * 2 * $doubleRate)
            + ($thirdGuests * $thirdRate);
        $nights++;
    }

    return array('total_usd' => round($total, 2), 'nights' => $nights);
}

function hotel_twc_available_rooms($db, $hotelId, $roomId, $capacity, $checkin, $checkout, $forUpdate = false)
{
    $start = hotel_twc_parse_date($checkin);
    $end = hotel_twc_parse_date($checkout);
    $capacity = (int) $capacity;
    if ($start === null || $end === null || $end <= $start || $capacity < 1) {
        return 0;
    }

    if ($forUpdate) {
        $query = $db->query(
            'SELECT <checkin>, <checkout>, <room_data> FROM <hotels_bookings>
             WHERE <hotel_id> = :hotel_id AND <supplier> = :supplier
               AND <booking_status> != :cancelled
               AND <checkin> < :checkout AND <checkout> > :checkin
             FOR UPDATE',
            array(
                ':hotel_id' => $hotelId,
                ':supplier' => 'hotels',
                ':cancelled' => 'cancelled',
                ':checkout' => $checkout,
                ':checkin' => $checkin,
            )
        );
        $bookings = $query ? $query->fetchAll(PDO::FETCH_ASSOC) : array();
    } else {
        $bookings = $db->select(
            'hotels_bookings',
            array('checkin', 'checkout', 'room_data'),
            array(
                'hotel_id' => $hotelId,
                'supplier' => 'hotels',
                'booking_status[!]' => 'cancelled',
                'checkin[<]' => $checkout,
                'checkout[>]' => $checkin,
            )
        );
    }

    $roomBookings = array();
    foreach ($bookings as $booking) {
        $bookingStart = hotel_twc_parse_date($booking['checkin']);
        $bookingEnd = hotel_twc_parse_date($booking['checkout']);
        $roomLines = json_decode($booking['room_data'], true);
        if ($bookingStart === null || $bookingEnd === null || !is_array($roomLines)) {
            continue;
        }

        foreach ($roomLines as $roomLine) {
            if (!is_array($roomLine) || !isset($roomLine['room_id'])) {
                continue;
            }

            if ((int) $roomLine['room_id'] === (int) $roomId) {
                $quantity = isset($roomLine['room_qaunitity'])
                    ? (int) $roomLine['room_qaunitity']
                    : (isset($roomLine['quantity']) ? (int) $roomLine['quantity'] : 0);
                if ($quantity > 0) {
                    $roomBookings[] = array(
                        'checkin' => $bookingStart,
                        'checkout' => $bookingEnd,
                        'quantity' => $quantity,
                    );
                }
                break;
            }
        }
    }

    $maxBooked = 0;
    for ($night = $start; $night < $end; $night = $night->modify('+1 day')) {
        $booked = 0;
        foreach ($roomBookings as $roomBooking) {
            if ($roomBooking['checkin'] <= $night && $roomBooking['checkout'] > $night) {
                $booked += $roomBooking['quantity'];
            }
        }
        $maxBooked = max($maxBooked, $booked);
    }

    return max(0, $capacity - $maxBooked);
}

// ======================== APP
$router->post('featured', function () {

    // INCLUDE CONFIG
    include "./config.php";
    AUTH_CHECK();

    $params = array(
        "status" => 1,
        "listing_type" => "hotels",
    );

    $response = $db->select("hotels", "*", $params);
    echo json_encode($response);

});

/*==================
HOTEL SEARCH API
==================*/
$router->post('hotel_search', function () {

    // INCLUDE CONFIG FILE
    include "./config.php";

    // VALIDATION
    required('city');
    required('checkin');
    required('checkout');
    required('nationality');
    required('adults');
    required('childs');
    required('rooms');
    required('currency');

    //SAVING DATA FOR AUTHENTICATION PURPOSE
    $location_id = $_POST["city"];
    $currency_id = $_POST["currency"];
    $checkin_date = $_POST["checkin"];
    $checkout_date = $_POST["checkout"];

    // Split the REQUEST_URI into an array of strings using the forward slash (/) character as the separator
    $uri = explode('/', $_SERVER['REQUEST_URI']);
// Check if the HTTP_HOST value matches the string "localhost"
    if ($_SERVER['HTTP_HOST'] == 'localhost') {
        // Set the root variable to the concatenation of the protocol (http or https), the current HTTP_HOST value, and the first component of the REQUEST_URI array
        $root = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . '/' . $uri[1];
    } else {
        // Set the root variable to the concatenation of the protocol (http or https) and the current HTTP_HOST value
        $root = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'];
    }

    $rate = $db->select("currencies", ['rate'], ["name" => $currency_id]); // GET RATE FROM CURRENCIES TABLE
    $days = str_replace("-", "", date("Y-m-d", strtotime($_POST['checkout']))) - str_replace("-", "", date("Y-m-d", strtotime($_POST['checkin']))); //CALULATING DAYS
    $city_data = $db->select("locations", "*", ["city[~]" => $location_id]); // GET CITY DATA FROM THE DATABASE
    (isset($city_data[0]['id'])) ? $city_id = $city_data[0]['city'] : $city_id = ""; // CONDITION IF CITY ID DO NOT EXIST
    if($_POST['module_name'] == "hotels"){

        $page_number = $_POST['pagination']; // You can set this dynamically based on user input
        $items_per_page = 50;

        // Calculate the offset based on the page number
        $offset = ($page_number - 1) * $items_per_page;

    // GET DATA OF LOCATION TABLE AND HOTEL TABLE FROM DATABASE
    $hotels = $db->select(
        "hotels",
        [
            "[>]locations" => ["location" => "city"]
        ],
        [
            "hotels.id",
            "locations.city",
            "locations.country",
            "hotels.name",
            "hotels.img",
            "hotels.location",
            "hotels.stars",
            "hotels.status",
            "hotels.location_cords",
            "hotels.address",
            "hotels.user_id"
        ],
        [
            "location" => $city_id,
            "hotels.status" => "1",
            'LIMIT' => [$offset, $items_per_page]
        ]
    );

    foreach ($hotels as $value) {
        $managed_rooms = $db->select(
            'hotels_rooms',
            array(
                '[>]hotels_settings' => array('room_type_id' => 'id')
            ),
            array(
                'hotels_rooms.id',
                'hotels_rooms.room_quantity',
                'hotels_rooms.room_desc',
                'hotels_settings.name',
            ),
            array(
                'hotels_rooms.hotel_id' => $value['id'],
                'hotels_rooms.status' => '1',
                'hotels_rooms.room_desc' => hotel_twc_managed_room_description(),
                'hotels_settings.setting_type' => 'rooms_type',
            )
        );

        if (!empty($managed_rooms)) {
            $requestedRooms = max(1, (int) $_POST['rooms']);
            $requestedAdults = max(1, (int) $_POST['adults']);
            $childCount = (int) $_POST['childs'];
            $bestInventory = null;

            if ($childCount === 0 && !empty($rate[0]['rate'])) {
                foreach ($managed_rooms as $managedRoom) {
                    $availableRooms = hotel_twc_available_rooms(
                        $db,
                        $value['id'],
                        $managedRoom['id'],
                        $managedRoom['room_quantity'],
                        $checkin_date,
                        $checkout_date
                    );
                    // availability check disabled by default

                    $quote = hotel_twc_stay_quote(
                        $db,
                        $value['id'],
                        $managedRoom['name'],
                        $requestedAdults,
                        $requestedRooms,
                        $checkin_date,
                        $checkout_date
                    );
                    if ($quote === null) {
                        continue;
                    }

                    $totalPrice = $quote['total_usd'] * (float) $rate[0]['rate'];
                    if (!empty($_POST['price_from']) && !empty($_POST['price_to'])
                        && ($totalPrice < (float) $_POST['price_from'] || $totalPrice > (float) $_POST['price_to'])) {
                        continue;
                    }

                    if ($bestInventory === null || $totalPrice < $bestInventory['total_price']) {
                        $bestInventory = array(
                            'room_type' => $managedRoom['name'],
                            'available_rooms' => $availableRooms,
                            'total_price' => $totalPrice,
                            'nights' => $quote['nights'],
                        );
                    }
                }
            }

            if ($bestInventory === null) {
                continue;
            }

            $module = $db->select('modules', ['id', 'status', 'module_color'], ['name' => 'hotels', 'type' => 'hotels']);
            if (empty($module) || (int) $module[0]['status'] !== 1) {
                continue;
            }

            $markupPrice = markup_price(
                $module[0]['id'],
                $bestInventory['total_price'],
                array(0 => $checkin_date, 1 => $checkout_date),
                $city_id
            );
            $coordinates = !empty($value['location_cords']) ? explode(',', $value['location_cords']) : array();
            $latitude = isset($coordinates[0]) ? $coordinates[0] : null;
            $longitude = isset($coordinates[1]) ? $coordinates[1] : null;
            if (!empty($_POST['rating']) && round($value['stars']) != $_POST['rating']) {
                continue;
            }

            $m_response[] = (object) [
                'hotel_id' => $value['id'],
                'img' => !empty($value['img']) ? $root . '/uploads/' . $value['img'] : $root . '/assets/img/hotel.jpg',
                'name' => $value['name'],
                'location' => $value['city'] . ' ' . $value['country'],
                'address' => $value['address'],
                'stars' => $value['stars'],
                'rating' => $value['stars'],
                'latitude' => $latitude,
                'longitude' => $longitude,
                'actual_price' => number_format($bestInventory['total_price'], 2),
                'actual_price_per_night' => number_format($bestInventory['total_price'] / $bestInventory['nights'], 2),
                'markup_price' => number_format($markupPrice, 2),
                'markup_price_per_night' => number_format($markupPrice / $bestInventory['nights'], 2),
                'currency' => $currency_id,
                'booking_currency' => $currency_id,
                'service_fee' => '0',
                'supplier_name' => 'hotels',
                'supplier_id' => $module[0]['id'],
                'redirect' => '',
                'booking_data' => (object) [],
                'color' => $module[0]['module_color'],
                'managed_inventory' => true,
                'available_rooms' => $bestInventory['available_rooms'],
                'available_room_type' => $bestInventory['room_type'],
            ];
            continue;
        }

        //GET THE LOWEST PRICE OF ROOM FROM DATABASE ACCORDING TO ROOM ID AND SHOW IT IN HOTEL SEARCH RESULT
        $room_data = $db->select('hotels_rooms', [
            "[>]hotels_rooms_options" => ["id" => "room_id"]
        ], [
            'hotels_rooms_options.price'
        ], ['hotel_id' => $value['id']]);

        // CHECK IF LOCATION EXIST
        if (!empty($value['location_cords'])) {
            $cords = explode(",", $value['location_cords']);
        }
        !empty($cords[0]) ? $latitude = $cords[0] : $latitude = null; // CONDITION IF LOCATION LATITUDE CORDS EXIST
        !empty($cords[1]) ? $longitude = $cords[1] : $longitude = null; // CONDITION IF LOCATION LATITUDE CORDS EXIST
        $actual_room_price = !empty($room_data) ? $room_data[0]['price'] * $rate[0]['rate'] : 0; // CONVERTING ACCUAL PRICE ACCORDING TO USER SELECTED CURRENCY

        //GET MODULE_ID FROM MODULES TABLE
        $module = $db->select('modules', ['id', 'status', 'module_color'], ['name' => 'hotels', 'type' => 'hotels']);

        //THIS FUNCTION GETS THE REQUIRED PARAMETERS AND RETURNS THE MARKUP PRICE
        $markup_mprice = markup_price($module[0]['id'], $actual_room_price, array(0 => $checkin_date, 1 => $checkout_date), $city_id);
        if (!empty($rate[0]['rate'])) {
            if ($actual_room_price != null && $module[0]['status'] == 1) {

                // Check if hotel has a rating
                if (!empty($_POST['rating'])) {
                    $rating = round($value['stars']);
                    if ($rating != $_POST['rating']) {
                        continue; // Skip this hotel if not rated as specified
                    }
                }

                if(!empty($_POST['price_from']) && !empty($_POST['price_to'])){
                    if ( round($actual_room_price * $days, 2) < $_POST['price_from'] ||  round($actual_room_price * $days, 2) > $_POST['price_to']) {
                        continue; // Skip this hotel if not within the price range
                    }
                }

                (isset($value['img']))?$img = $root."/uploads/".$value['img']:$img = $root."/assets/img/hotel.jpg";
                //THIS RESPONSE IS FROM LOCAL DATABSE NAMED AS MANUAL RESPONSE
                $m_response[] = (object)[
                    "hotel_id" => $value['id'],
                    "img" =>$img,
                    "name" => $value['name'],
                    "location" => $value['city'] . ' ' . $value['country'],
                    "address" => $value['address'],
                    "stars" => $value['stars'],
                    "rating" => $value['stars'],
                    "latitude" => $latitude,
                    "longitude" => $longitude,
                    "actual_price" => number_format($actual_room_price, 2),
                    "actual_price_per_night" => number_format($actual_room_price, 2),
                    "markup_price" => number_format($markup_mprice, 2),
                    "markup_price_per_night" => number_format($markup_mprice, 2),
                    "currency" => $currency_id,
                    "booking_currency" => $currency_id,
                    "service_fee" => "0",
                    "supplier_name" => "hotels",
                    "supplier_id" => $module[0]['id'],
                    "redirect" => "",
                    "booking_data" => (object)[],
                    "color" => $module[0]['module_color'],
                ];
            }
        } else {
            $m_response = [];
        }
    }
}else {
        /*=======================
        HOTEL SEARCH RESPONSE OF OF API'S THROUGH CURL REQUEST
        =======================*/

        // Split the REQUEST_URI into an array of strings using the forward slash (/) character as the separator
        $uri = explode('/', $_SERVER['REQUEST_URI']);
        // Check if the HTTP_HOST value matches the string "localhost"
        if ($_SERVER['HTTP_HOST'] == 'localhost') {
            // Set the root variable to the concatenation of the protocol (http or https), the current HTTP_HOST value, and the first component of the REQUEST_URI array
            $root = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'] . '/' . $uri[1];
        } else {
            // Set the root variable to the concatenation of the protocol (http or https) and the current HTTP_HOST value
            $root = (isset($_SERVER['HTTPS']) ? "https://" : "http://") . $_SERVER['HTTP_HOST'];
        }

        //$Multithreadinghotel = gethotelmodules(); // CALLS THE FUNTION TO GET ALL THE ACTIVE HOTEL MODULES
        //if (!empty($Multithreadinghotel)) {
        //foreach ($Multithreadinghotel as $value) {

        $getvalue = gethotelmoduledata($_POST['module_name']); // Get module data for each active module
        $module_name = $getvalue[0]['name'];
        $module_id = $getvalue[0]['id'];
        // Determine whether the module is in development or production mode
        if ($getvalue[0]['dev_mode'] == 1) {
            $env = 'production';
        } else {
            $env = 'dev';
        }

        //VALIDATION
        $param = array(
            "endpoint" => api_modules ."/hotels/" . strtolower($module_name) . "/api/v1/hotel_search",
            "city" => $_POST['city'],
            "checkin" => $checkin_date,
            "checkout" => $checkout_date,
            "nationality" => $_POST['nationality'],
            "adults" => $_POST['adults'],
            "childs" => $_POST['childs'],
            "child_age" => $_POST['child_age'],
            "rooms" => $_POST['rooms'],
            "language" => $_POST['language'],
            "currency" => $currency_id,
            'c1' => $getvalue[0]['c1'],
            'c2' => $getvalue[0]['c2'],
            'c3' => $getvalue[0]['c3'],
            'c4' => $getvalue[0]['c4'],
            'c5' => $getvalue[0]['c5'],
            "env" => $env,
            "pagination" => $_POST['pagination'],
            "rating" => $_POST['rating'],
            "price_from" => $_POST['price_from'],
            "price_to" => $_POST['price_to'],
        );

        if(empty($getvalue[0]['c1'])) {
            include "creds.php";
        }

        $c_response = (array) json_decode(sendhotelRequest('POST', 'hotel_search', $param), true); // Adding true to json_decode to ensure associative array

        // Check if 'response' key exists and is an array
        if (!empty($c_response) && isset($c_response['response']) && is_array($c_response['response'])) {

            foreach ($c_response['response'] as $values) {
                $actual_price = $values['price'] * $rate[0]['rate']; //ACTUAL PRICE OF HOTEL

                //THIS FUNCTION GETS THE REQUIRED PARAMETERS AND RETURNS THE MARKUP PRICE
                $markup_cprice = markup_price($module_id, $actual_price, array(0 => $checkin_date, 1 => $checkout_date), $city_id);


                // MAKING FINAL RESPONSE OF HOTEL SEARCH OF CURL REQUEST FOR MERGING INTO MANUAL HOTEL SEARCH
                $curl_response[] = [
                    "hotel_id" => $values['hotel_id'],
                    "img" => $values['img'],
                    "name" => $values['name'],
                    "location" => $values['location'],
                    "address" => $values['address'],
                    "stars" => $values['stars'],
                    "rating" => $values['rating'],
                    "latitude" => $values['latitude'],
                    "longitude" => $values['longitude'],
                    "actual_price" => number_format($values['price'], 2),
                    "actual_price_per_night" => number_format($values['price_per_night'] / $days, 2),
                    "markup_price" => number_format($values['price'] + $markup_cprice, 2),
                    "markup_price_per_day" => number_format($values['price_per_night'] + $markup_cprice / $days, 2),
                    "currency" => $currency_id,
                    "booking_currency" => $currency_id,
                    "service_fee" => $values['service_fee'],
                    "supplier_name" => $module_name,
                    "supplier_id" => $module_id,
                    "redirect" => $values['redirect'],
                    "booking_data" => $values['booking_data'],
                    "color" => $getvalue[0]['module_color'],
                ];
            }
            //}
            //}
        }
    }
    //THIS CODE CHECKS THAT MANUAL AND CURL RESPONSES ARE AVAILABLE IF AVAILABLE THEN IT MERGES THEM AND SHOW THE FINAL RESPONSE


    if (!empty($m_response) && !empty($curl_response)) {
        $response = array("status" => true, "message" => "Hotels Data", "response" => array_merge($m_response, $curl_response));
    } elseif (!empty($m_response)) {
        $response = array("status" => true, "message" => "Curl Hotels Data", "response" => $m_response,'total'=>count($m_response));
    } elseif (!empty($curl_response)) {
        $response = array("status" => true, "message" => "Curl Hotels Data", "response" => $curl_response,'total'=>$c_response['total']);
    } else {
        $response = array("status" => false, "message" => "No Hotels data", "response" => (object)[],'total'=>'');
    }

    echo json_encode($response);

});

/*=======================
HOTELS_DETAILS API
=======================*/
$router->post('hotel_details', function () {

    // INCLUDE CONFIG
    include "./config.php";

    // VALIDATION
    required('hotel_id');
    required('checkin');
    required('checkout');
    required('adults');
    required('childs');
    required('child_age');
    required('rooms');
    required('language');
    required('currency');
    required('nationality');

    // SAVING DATA GOT FROM VALIDATION
    $hotel_id = $_POST["hotel_id"];
    $checkin = $_POST["checkin"];
    $checkout = $_POST["checkout"];
    $adults = $_POST["adults"];
    $childs = $_POST["childs"];
    $child_age = $_POST["child_age"];
    $rooms = $_POST["rooms"];
    $requested_room_count = max(1, (int) $rooms);
    $language_name = $_POST["language"];
    $currency = $_POST["currency"];
    $nationality = $_POST["nationality"];
    $supplier_name = $_POST["supplier_name"];

    $rate = $db->select("currencies", ["rate", "name"], ["name" => $currency]);
    $days = str_replace("-", "", date("Y-m-d", strtotime($_POST['checkout']))) - str_replace("-", "", date("Y-m-d", strtotime($_POST['checkin']))); //CALULATING DAYS
    //GET DATA FROM hotels_ROOMS TABLE AND hotels TABLE
    $details = $db->select("hotels", "*", [
        "id" => $hotel_id
    ]);

    if (!empty($details) && (string) $details[0]['status'] !== "1") {
        echo json_encode(array(
            "status" => false,
            "message" => "Hotel is not available",
            "response" => (object) []
        ));
        return;
    }

    if (!empty($details)) {
        // GET DATA FROM LOCATIONS TABLE AND hotels TABLE
//        $locations = $db->select(
//            "locations",
//            [
//                "[>]hotels" => ["city" => "location"]
//            ],
//            [
//                "hotels.id",
//                "locations.city",
//                "locations.country"
//            ]
//
//        );

        $locations = $db->select("locations","*",["city" => $details[0]['location']]);

        //GET DATA FROM hotels_IMAGES TABLE
        $room_imgs = $db->select("hotels_images", ['img'], ["hotel_id" => $hotel_id]);
        $room_imgs1 = "";
        foreach ($room_imgs as $value) {
            foreach ($value as $index) {
                $room_imgs1 .= $index . " ";
            }
        }

        $room_imgs_array = explode(" ", trim($room_imgs1));

        //GET HOTEL AMENITIES FROM hotels TABLE AND hotels_SETINGS TABLE
        $hotel_amenities = $db->select("hotels_amenties_fk", ['amenity_id'], ["hotel_id" => $hotel_id]);
        if (!empty($hotel_amenities[0]['amenity_id'])) {
            $test = [];
            foreach ($hotel_amenities as $values) {
//                foreach ($values as $value) {
//                    $test = str_replace('"', '', $value);
//                    $test = str_replace('[', '', $test);
//                    $test = str_replace(']', '', $test);
//                    $test = explode(',', $test);
//                }
                $hotel_amenities_array = $db->select("hotels_settings", ['name'], ["id" => $values['amenity_id']]);
//               dd();
//                foreach ($hotel_amenities_array as $values) {
                    $amenities[] = $hotel_amenities_array[0]['name'];
                //}
            }

        } else {
            $amenities = [];
        }

        //GET ROOM AMENITIES FROM hotels_SETTINGS TABLE
        $room_amenities = $db->select("hotels_settings", ['name'], ["setting_type" => "room_amenities"]);

        $room_amenities1 = "";
        foreach ($room_amenities as $value) {
            foreach ($value as $index) {
                $room_amenities1 .= $index . "_";
            }
        }

        $room_amenities_array = explode("_", trim($room_amenities1));

        //GET MODULE_ID FROM MODULES TABLE
        $module_id = $db->select('modules', ['id'], ['name' => $supplier_name, 'type' => 'hotels']);

        //GET DATA FROM hotels_ROOMS TABLE AND hotels_SETTINGS TABLE OF ROOMS
        $rooms = $db->select(
            "hotels_rooms",
            [
                "[>]hotels_settings" => ["room_type_id" => "id"]
            ],
            [
                "hotels_rooms.id",
                "hotels_settings.name",
                "hotels_rooms.room_desc",
                "hotels_rooms.thumb_img",
                "hotels_rooms.room_quantity",
                "hotels_rooms.extra_bed",
                "hotels_rooms.extra_bed_charges",
            ],
            [
                "setting_type" => "rooms_type",
                "hotel_id" => $hotel_id,
                "hotels_rooms.status" => "1"
            ]
        );

        $managed_inventory_room = $db->get('hotels_rooms', 'id', array(
            'hotel_id' => $hotel_id,
            'room_desc' => hotel_twc_managed_room_description(),
        ));
        $managed_inventory = !empty($managed_inventory_room);
        $room_details = []; $actual_room_price = 0; $markup_price = 0;
        foreach ($rooms as $index) {
            if (hotel_twc_is_managed_room($index['room_desc'])) {
                // availability/child restrictions disabled by default

                $availableRooms = hotel_twc_available_rooms(
                    $db,
                    $hotel_id,
                    $index['id'],
                    $index['room_quantity'],
                    $checkin,
                    $checkout
                );
                // availability check disabled by default

                $quote = hotel_twc_stay_quote(
                    $db,
                    $hotel_id,
                    $index['name'],
                    $adults,
                    $requested_room_count,
                    $checkin,
                    $checkout
                );
                if ($quote === null || empty($rate[0]['rate'])) {
                    // keep room visible even if quote unavailable
                    $quote = array('total_usd' => 0, 'nights' => 1);
                }

                $actual_room_price = $quote['total_usd'] * (float) $rate[0]['rate'];
                $markup_price = markup_price(
                    $module_id[0]['id'],
                    $actual_room_price,
                    array(0 => $checkin, 1 => $checkout),
                    $locations[0]['city']
                );
                $room_details[] = (object) [
                    'id' => (string) $index['id'],
                    'name' => $index['name'],
                    'actual_price' => number_format($actual_room_price, 2),
                    'actual_price_per_night' => number_format($actual_room_price / $quote['nights'], 2),
                    'markup_price' => number_format($markup_price, 2),
                    'markup_price_per_night' => number_format($markup_price / $quote['nights'], 2),
                    'service_fee' => 0,
                    'currency' => $currency,
                    'refundable' => '',
                    'refundable_date' => '',
                    'img' => array($index['thumb_img']),
                    'amenities' => array(),
                    'managed_inventory' => true,
                    'available_rooms' => $availableRooms,
                    'options' => array((object) [
                        'id' => (string) $index['id'],
                        'currency' => $currency,
                        'price' => number_format($actual_room_price, 2),
                        'per_day' => number_format($actual_room_price / $quote['nights'], 2),
                        'markup_price' => number_format($markup_price, 2),
                        'markup_price_per_night' => number_format($markup_price / $quote['nights'], 2),
                        'service_fee' => 0,
                        'quantity' => $requested_room_count,
                        'adults' => $adults,
                        'child' => 0,
                        'children_ages' => $child_age,
                        'bookingurl' => '',
                        'booking_data' => '',
                        'extrabeds_quantity' => 0,
                        'extrabed_price' => 0,
                        'cancellation' => 0,
                        'breakfast' => 1,
                        'room_booked' => false,
                        'managed_inventory' => true,
                        'available_rooms' => $availableRooms,
                    ]),
                ];
                continue;
            }

            $room_price = $db->select("hotels_rooms_options", ['room_id','price'], ["room_id" => $index['id']]);

            if (!empty($room_price[0]['price'])) {
                $actual_room_price = $room_price[0]['price'] * $rate[0]['rate']; // CONVERTING ACCUAL PRICE ACCORDING TO USER SELECTED CURRENCY
                $markup_price = markup_price($module_id[0]['id'], $actual_room_price, array(0 => $checkin, 1 => $checkout), $locations[0]['city']);

                //GET ROOM OPTIONS FROM hotels_ROOMS_OPTIONS TABLE
                $room_options = $db->select(
                    "hotels_rooms_options",
                    [
                        "room_id",
                        "price",
                        "quantity",
                        "adults",
                        "childs",
                        "cancellation",
                        "breakfast",
                    ],
                    [
                        "room_id" => $index['id']
                    ]
                );
                $options = [];
                foreach ($room_options as $key => $value) {
                    if (!empty($room_price)) {
                        $option_price = $value['price'] * $rate[0]['rate'];
                        //THIS FUNCTION GETS THE REQUIRED PARAMETERS AND RETURNS THE MARKUP PRICE

                        $markup_room_option_price = markup_price($module_id[0]['id'], $option_price, array(0 => $checkin, 1 => $checkout), $locations[0]['city']);
                    }

                    if ($value['price'] != 0) {
                        $options[] = [
                            "id" => (string) $value['room_id'],
                            "currency" => $rate[0]['name'],
                            "price" => number_format($option_price * $days, 2),
                            "per_day" => number_format($option_price, 2),
                            "markup_price" => number_format($markup_room_option_price * $days, 2),
                            "markup_price_per_night" => number_format($markup_room_option_price, 2),
                            "service_fee" => 10,
                            "quantity" => $value['quantity'],
                            "adults" => $value['adults'],
                            "child" => $value['childs'],
                            "children_ages" => $child_age,
                            "bookingurl" => "",
                            "booking_data" => "",
                            "extrabeds_quantity" => $rooms[0]['extra_bed'],
                            "extrabed_price" => $rooms[0]['extra_bed_charges'],
                            "cancellation" => $value['cancellation'],
                            "breakfast" => $value['breakfast'],
                            "room_booked" => false
                        ];
                    } else {
                        $options = "NO OPTIONS AVAILABLE";
                    }
                }

                isset($details[0]['refundable']) ? $refundable = $details[0]['refundable'] : $refundable = "";

                $room_amenitie = [];
                $room_amenities = $db->select("rooms_amenties_fk", ['amenity_id'], ["room_id" => $index['id']]);
                if (!empty($room_amenities[0]['amenity_id'])) {
                    foreach ($room_amenities as $values) {
                        $room_amenities_array = $db->select("hotels_settings", ['name'], ["id" => $values['amenity_id']]);
                        $room_amenitie[] = $room_amenities_array[0]['name'];
                    }
                } else {
                    $room_amenitie = [];
                }

                //MAKING OBJECT OF ROOMS
                $room_details[] = (object) [
                    "id" => (string) $index['id'],
                    "name" => $index['name'],
                    "actual_price" => number_format($actual_room_price * $days, 2),
                    "actual_price_per_night" => number_format($actual_room_price, 2),
                    "markup_price" => number_format($markup_price * $days, 2),
                    "markup_price_per_night" => number_format($markup_price, 2),
                    "service_fee" => 0,
                    "currency" => $currency,
                    "refundable" => $refundable,
                    "refundable_date" => "",
                    "img" => [$index['thumb_img']],
                    "amenities" => $room_amenitie,
                    "options" => $options
                ];
            }
        }
        $lang = $_POST['language'];
        $language_id = $db->select("languages", "*", array('name' => strtolower($lang)));
        $hotel_translation = $db->select("hotels_translations", "*", array("hotel_id" => $details[0]['id'],'language_id'=>$language_id[0]['id']));

        //SHOWING FINAL RESULTS AS AN OBJECT OF HOTEL ROOMS
        $response = (object) [
            "id" => $details[0]['id'],
            "name" => $details[0]['name'],
            "city" => $locations[0]['city'],
            "country" => $locations[0]['country'],
            "address" => $details[0]['address'],
            "stars" => $details[0]['stars'],
            "ratings" => $details[0]['rating'],
            "longitude" => $details[0]['location_cords'],
            "latitude" => $details[0]['location_cords'],
            "desc" => !empty($hotel_translation[0]['desc']) ? htmlentities(strip_tags($hotel_translation[0]['desc'])) : htmlentities($details[0]['desc']),
            "img" => $room_imgs_array,
            "amenities" => $amenities,
            "supplier_name" => "hotels",
            "supplier_id" => $module_id[0]['id'],
            "rooms" => $room_details,
            "managed_inventory" => $managed_inventory,
            "checkin" => $details[0]['checkin'],
            "checkout" => $details[0]['checkout'],
            "policy" => !empty($hotel_translation[0]['policy']) ? htmlentities(strip_tags($hotel_translation[0]['policy'])) : htmlentities($details[0]['policy']),
            "booking_age_requirement" => $details[0]['booking_age_requirement'],
            "cancellation" => $details[0]['cancellation'],
            "tax_percentage" => "2",
            "hotel_phone" => $details[0]['hotel_phone'],
            "hotel_email" => $details[0]['hotel_email'],
            "hotel_website" => $details[0]['hotel_website'],
            "discount" => 0,
        ];
    } else {
                // Get module data for each active module
                $getvalue = gethotelmoduledata($supplier_name);
                // Determine whether the module is in development or production mode
                if ($getvalue[0]['dev_mode'] == 1) {
                    $env = 'production';
                } else {
                    $env = 'dev';
                }

                //VALIDATION
                $param = array(
                   "endpoint" => api_modules ."/hotels/" . strtolower($supplier_name) . "/api/v1/hotel_details",
                   // "endpoint" => "https://api.phptravels.com/hotels/".strtolower($supplier_name)."/api/v1/hotel_details",
                    "hotel_id" => $hotel_id,
                    "checkin" => $checkin,
                    "checkout" => $checkout,
                    "nationality" => $nationality,
                    "adults" => $adults,
                    "childs" => $childs,
                    "child_age" => $child_age,
                    "rooms" => $rooms,
                    "language" => $language_name,
                    "currency" => $currency,
                    "supplier_name" => $supplier_name,
                    'c1' => $getvalue[0]['c1'],
                    'c2' => $getvalue[0]['c2'],
                    'c3' => $getvalue[0]['c3'],
                    'c4' => $getvalue[0]['c4'],
                    'c5' => $getvalue[0]['c5'],
                    "env" => $env
                );

        if(empty($getvalue[0]['c1'])) {
            include "creds.php";
        }

        $curl = sendhotelRequest('POST', 'hotel_details', $param); //SENDS A CURL REQUEST TO FETCH THE HOTEL DETAIL RESPONSE ACCORDING TO GIVEN SUPPLIER NAME
        $hotel_details = json_decode($curl); //DECODE THE FETCHED RESPONSE

        if ($hotel_details != null) {
            //DEFINING THE REQUIRED VARIABLES
            $rooms = [];
            $actual_price = 0;
            $actual_option_price = 0;
            $markup_price = 0;
            $markup_room_option_price = 0;

            //MAKING ROOM AND ROOM OPTION RESPONSE WITH MARKUP PRICES
            foreach ($hotel_details->rooms as $value) {
                $markup_room_price = 0;
                $actual_price = $value->price * $rate[0]['rate']; //ACTUAL PRICE OF HOTEL ROOMS ACCORDING TO USER SELECTED CURRECNY
                //MARKUP PRICE FOR HOTEL ROOMS
                $markup_price = markup_price($getvalue[0]['id'], $actual_price, array(0 => $checkin, 1 => $checkout), $hotel_details->city);
                $options = [];
                $options_array = $value->options;

                foreach ($options_array as $key => $values) {
                    //MARKUP PRICE FOR HOTEL ROOM OPTIONS
                    $actual_option_price = $values->price * $rate[0]['rate']; //ACTUAL PRICE OF HOTEL ROOMS ACCORDING TO USER SELECTED CURRECNY
                    $markup_room_option_price = markup_price($getvalue[0]['id'], $actual_option_price, array(0 => $checkin, 1 => $checkout), $hotel_details->city);
                        $options[] = [
                            "id" => $values->id,
                            "currency" => $param['currency'],
                            "price" => number_format($actual_option_price, 2),
                            "per_day" => number_format($actual_option_price / $days, 2),
                            "markup_price" => number_format($markup_room_option_price, 2),
                            "markup_price_per_night" => number_format($markup_room_option_price / $days, 2),
                            "service_fee" => $values->service_fee,
                            "quantity" => $values->quantity,
                            "adults" => $values->adults,
                            "child" => $values->child,
                            "children_ages" => $values->children_ages,
                            "bookingurl" => $values->bookingurl,
                            "booking_data" => $values->booking_data,
                            "extrabeds_quantity" => $values->extrabeds_quantity,
                            "extrabed_price" => $values->extrabed_price,
                            "cancellation" => $values->cancellation,
                            "breakfast" => $values->breakfast,
                            "room_booked" => $values->room_booked
                        ];
                }

                if ($actual_price != 0.00 && !empty($options)) {
                    $rooms[] = [
                        "id" => $value->id,
                        "name" => $value->name,
                        "actual_price" => number_format($actual_price, 2),
                        "actual_price_per_night" => number_format($actual_price / $days, 2),
                        "markup_price" => number_format($markup_price, 2),
                        "markup_price_per_night" => number_format($markup_price / $days, 2),
                        "service_fee" => $value->service_fee,
                        "currency" => $param['currency'],
                        "refundable" => $value->refundable,
                        "refundable_date" => $value->refundable_date,
                        "img" => $value->images,
                        "amenities" => $value->amenities,
                        "options" => $options,
                    ];
                }
            }

            //FINAL RESPONSE OF HOTEL DETAILS
            $response = (object) [
                "id" => $hotel_details->id,
                "name" => $hotel_details->name,
                "city" => $hotel_details->city,
                "country" => $hotel_details->country,
                "address" => $hotel_details->address,
                "stars" => $hotel_details->stars,
                "ratings" => $hotel_details->rating,
                "longitude" => $hotel_details->longitude.",".$hotel_details->latitude,
                "latitude" => $hotel_details->latitude,
                "desc" => $hotel_details->desc,
                "img" => $hotel_details->img,
                "amenities" => $hotel_details->amenities,
                "supplier_name" => $getvalue[0]['name'],
                "supplier_id" => $getvalue[0]['id'],
                "rooms" => $rooms,
                "checkin" => $hotel_details->checkin,
                "checkout" => $hotel_details->checkout,
                "booking_age_requirement" => $hotel_details->booking_age_requirement,
                "policy" => $hotel_details->policy,
                "cancellation" => $hotel_details->cancellation,
                "tax_percentage" => $hotel_details->tax_percentage,
                "hotel_phone" => $hotel_details->hotel_phone,
                "hotel_email" => $hotel_details->hotel_email,
                "hotel_website" => $hotel_details->hotel_website,
                "discount" => $hotel_details->discount,
            ];

        } else {
            $response = "SOMETHING WENT WRONG PLEASE CONTACT SUPPORT FOR FURTHER ASSISSTENCE";
        }

    }
    echo json_encode($response);
});

/*=======================
HOTEL_BOOKING REQUEST API
=======================*/
$router->post('hotel_booking', function () {

    if (!empty($_POST['agent_fee'])){ $agent_fee = $_POST['agent_fee']; } else { $agent_fee = ""; }

    //CONFIG FILE
    include "./config.php";

    //VALIDATION
    $param = array(
        'price_original' => $_POST["price_original"],
        'price_markup' => $_POST["price_markup"],
        'vat' => $_POST["vat"],
        'tax' => $_POST["tax"],
        'gst' => $_POST["gst"],
        'first_name' => $_POST["first_name"],
        'last_name' => $_POST["last_name"],
        'email' => $_POST["email"],
        'address' => $_POST["address"],
        'phone_country_code' => $_POST["phone_country_code"],
        'phone' => $_POST["phone"],
        'country' => $_POST["country"],
        'nationality' => $_POST["nationality"],
        'stars' => $_POST["stars"],
        'hotel_id' => $_POST["hotel_id"],
        'hotel_name' => $_POST["hotel_name"],
        'hotel_phone' => $_POST["hotel_phone"],
        'hotel_email' => $_POST["hotel_email"],
        'hotel_website' => $_POST["hotel_website"],
        'hotel_address' => $_POST["hotel_address"],
        'room_data' => $_POST["room_data"],
        'location' => $_POST["location"],
        'location_cords' => $_POST["location_cords"],
        'hotel_img' => $_POST["hotel_img"],
        'checkin' => $_POST["checkin"],
        'checkout' => $_POST["checkout"],
        'adults' => $_POST["adults"],
        'childs' => $_POST["childs"],
        'child_ages' => $_POST["child_ages"],
        'currency_original' => $_POST["currency_original"],
        'currency_markup' => $_POST["currency_markup"],
        'booking_data' => $_POST["booking_data"],
        'supplier' => $_POST["supplier"],
        'user_id' => $_POST["user_id"],
        'user_data' => $_POST["user_data"],
        'guest' => $_POST["guest"],
        'booking_ref_no' => date('Ymdhis'),
        'booking_date' => date('Y-m-d'),
        'payment_gateway' => $_POST["payment_gateway"],
        'agent_fee' => $agent_fee,
        'payment_status' => 'unpaid',
        'booking_status' => 'pending',
    );

    $managedMarker = hotel_twc_managed_room_description();
    $managedProperty = $db->get('hotels_rooms', 'id', array(
        'hotel_id' => $param['hotel_id'],
        'room_desc' => $managedMarker,
    ));
    $bookingId = null;

    if (!empty($managedProperty)) {
        $roomLines = json_decode($param['room_data'], true);
        if ($param['supplier'] !== 'hotels'
            || !is_array($roomLines)
            || count($roomLines) !== 1
            || !is_array($roomLines[0])
            || empty($roomLines[0]['room_id'])
            || (int) $param['childs'] !== 0) {
            echo json_encode(array('status' => false, 'message' => 'This room selection is not valid for online inventory.'));
            return;
        }

        $roomId = (int) $roomLines[0]['room_id'];
        $roomCount = isset($roomLines[0]['room_qaunitity']) ? (int) $roomLines[0]['room_qaunitity'] : 0;
        $failure = '';
        $reserved = $db->action(function ($db) use (&$param, &$bookingId, &$failure, $roomId, $roomCount, $managedMarker, $agent_fee) {
            $lock = $db->query(
                'SELECT <id> FROM <hotels_rooms> WHERE <id> = :room_id AND <hotel_id> = :hotel_id FOR UPDATE',
                array(':room_id' => $roomId, ':hotel_id' => $param['hotel_id'])
            );
            if (!$lock || !$lock->fetchColumn()) {
                $failure = 'The selected room is no longer available.';
                return false;
            }

            $room = $db->get('hotels_rooms', array('id', 'room_type_id', 'room_quantity', 'room_desc', 'status'), array(
                'id' => $roomId,
                'hotel_id' => $param['hotel_id'],
            ));
            $hotel = $db->get('hotels', array('status'), array('id' => $param['hotel_id']));
            if (empty($room)
                || !hotel_twc_is_managed_room($room['room_desc'])
                || $room['room_desc'] !== $managedMarker
                || (string) $room['status'] !== '1'
                || empty($hotel)
                || (string) $hotel['status'] !== '1') {
                $failure = 'The selected room is not accepting online bookings.';
                return false;
            }

            $roomName = $db->get('hotels_settings', 'name', array(
                'id' => $room['room_type_id'],
                'setting_type' => 'rooms_type',
            ));
            $quote = hotel_twc_stay_quote(
                $db,
                $param['hotel_id'],
                $roomName,
                $param['adults'],
                $roomCount,
                $param['checkin'],
                $param['checkout']
            );
            if ($roomCount < 1 || $quote === null) {
                $failure = 'The selected dates or guest count are not covered by the active rack rates.';
                return false;
            }

            $availableRooms = hotel_twc_available_rooms(
                $db,
                $param['hotel_id'],
                $roomId,
                $room['room_quantity'],
                $param['checkin'],
                $param['checkout'],
                true
            );
            if ($availableRooms < $roomCount) {
                $failure = 'Those rooms have just been booked. Please search again for current availability.';
                return false;
            }

            $currencyRate = (float) $db->get('currencies', 'rate', array('name' => $param['currency_original']));
            if ($currencyRate <= 0) {
                $failure = 'The selected currency is not available.';
                return false;
            }

            $expectedPrice = round($quote['total_usd'] * $currencyRate, 2);
            $submittedPrice = (float) str_replace(',', '', (string) $param['price_original']);
            if (abs($submittedPrice - $expectedPrice) > 0.05) {
                $failure = 'The rack rate changed. Please refresh the search and select the room again.';
                return false;
            }

            $module = $db->get('modules', 'id', array('name' => 'hotels', 'type' => 'hotels'));
            $markupPrice = markup_price(
                $module,
                $expectedPrice,
                array(0 => $param['checkin'], 1 => $param['checkout']),
                $param['location']
            );
            $param['price_original'] = number_format($expectedPrice, 2, '.', '');
            $param['price_markup'] = number_format(
                (float) $markupPrice + (float) str_replace(',', '', (string) $agent_fee),
                2,
                '.',
                ''
            );
            $param['room_data'] = json_encode(array(array(
                'room_id' => $roomId,
                'room_name' => $roomName,
                'room_price' => number_format($expectedPrice, 2, '.', ''),
                'room_qaunitity' => $roomCount,
                'room_extrabed_price' => 0,
                'room_extrabed' => 0,
                'room_actual_price' => number_format($expectedPrice, 2, '.', ''),
            )));

            $db->insert('hotels_bookings', $param);
            $bookingId = $db->id();
            if (!$bookingId) {
                $failure = 'The booking could not be saved. Please try again.';
                return false;
            }

            return true;
        });

        if (!$reserved) {
            echo json_encode(array('status' => false, 'message' => $failure));
            return;
        }
    } else {
        $db->insert("hotels_bookings", $param); //INSERTION OF BOOKING DATA INTO DATABASE
        $bookingId = $db->id();
    }

    $data = (json_decode($_POST["user_data"]));
    $data = (object) array_merge((array) $data, array('booking_ref_no' => $param['booking_ref_no']));
    // HOOK
    $hook = "hotels_booking";
    include "./hooks.php";
    echo json_encode(array('status' => true, 'id' => $bookingId, 'booking_ref_no' => $param['booking_ref_no']));
});

/*=======================
HOTEL_BOOKING INVOICE API
=======================*/
$router->post('hotels/invoice', function () {

    // CONFIG FILE
    include "./config.php";

    // VALIDATION
    required('booking_ref_no');
    $booking_ref_no = $_POST["booking_ref_no"];

    $response = $db->select("hotels_bookings", "*", ['booking_ref_no' => $booking_ref_no]); // SELECT THE BOOKING DATA FROM DATABASE ACCORDING TO BOOKING REFERENCE NUMBER
    if (!empty($response)) {
        echo json_encode(array('status' => true, 'response' => $response)); // RETURN INVOICE IF BOOKING REFERENCE NUMBER IS CORRECT
    } else {
        echo json_encode(array('status' => false, 'response' => 'The booking reference number in invalid')); // RETURN IF BOOKING REFERENCE NUMBER IS CORRECT
    }
});

/*=======================
HOTEL_BOOKING PAYMENT UPDATE API
=======================*/
$router->post('hotels/booking_update', function () {
    include "./config.php";

    $booking_ref_no = $_POST['booking_ref_no'];
    $data_hotel = $db->select("hotels_bookings", "*", ['booking_ref_no' => $booking_ref_no]); // SELECT THE BOOKING DATA FROM DATABASE ACCORDING TO BOOKING REFERENCE NUMBER
    if (!empty($data_hotel)) {
        $gethotels = gethotelmoduledata($data_hotel[0]['supplier']);

        if ($gethotels[0]['dev_mode'] == 1) {
            $evn_hotel = 'pro';
        } else {
            $evn_hotel = 'dev';
        }


        $param = array(
            'c1' => $gethotels[0]['c1'],
            'c2' => $gethotels[0]['c2'],
            'c3' => $gethotels[0]['c3'],
            'c4' => $gethotels[0]['c4'],
            'c5' => $gethotels[0]['c5'],
            'evn' => $evn_hotel,
            //'endpoint' => "http://localhost/modules/hotels/".strtolower($gethotels[0]['name'])."/api/v1/booking",
            //'endpoint' => "https://api.phptravels.com/flights/".strtolower($data[0]['supplier'])."/api/v1/booking",
            "booking_ref_no" => $data_hotel[0]['booking_ref_no'],
            "booking_data" => $data_hotel[0]['booking_data'],
            "guest" => $data_hotel[0]['guest'],
            "nationality" => $data_hotel[0]['nationality'],
            "user_data" => $data_hotel[0]['user_data'],

        );

        if(empty($getvalue[0]['c1'])) {
            include "creds.php";
        }
            $url = api_modules ."/hotels/".strtolower($gethotels[0]['name'])."/api/v1/booking";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($param)); // Encode the data in the proper format
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $resp_hotel = curl_exec($ch);
            if (curl_errno($ch)) {
            echo 'cURL error: ' . curl_error($ch);
            }
            curl_close($ch);

        //$resp_hotel = sendhotelRequest('POST', 'search', $param);
        $booking_hotel = json_decode($resp_hotel);

        $db->update("hotels_bookings", [
            "pnr" => $booking_hotel->Prn,
            "booking_response" => $resp_hotel,
            "payment_status" => $_POST['payment_status'],
            "booking_status" => $_POST['booking_status'],
            "transaction_id" => $_POST['transaction_id'],
            "payment_gateway" => $_POST['payment_gateway'],
            "error_response" => $booking_hotel->response_error,
        ], [
            "booking_ref_no" => $_POST['booking_ref_no']
        ]);

        $db->insert("transactions", [
            "description" => $_POST['transaction_desc'],
            "user_id" =>  $_POST['transaction_user_id'],
            "trx_id" => $_POST['transaction_id'],
            "type" => $_POST['transaction_type'],
            "date" => date('Y-m-d'),
            "amount" => $_POST['transaction_amount'],
            "payment_gateway" =>  $_POST['transaction_payment_gateway'],
            "currency" => $_POST['transaction_currency'] ,
        ]);

        $user = (json_decode($data_hotel[0]['user_data']));
            $hook = "hotels_update_booking";
            include "./hooks.php";

        if ($booking_hotel->Prn) {
            echo json_encode(array('status' => true, 'Prn' => $booking_hotel->Prn));
        } else {
            echo json_encode(array('status' => false, 'Prn' => $booking_hotel->Prn));
        }
    }else{
        echo json_encode(array('status' => false, 'response' => 'Please valid booking ref no'));
    }
});

/*=======================
HOTEL_BOOKING PAYMENT UPDATE API
=======================*/
$router->post('hotels/cancellation', function () {
    //CONFIG FILE
    include "./config.php";

    // VALIDATION
    required('booking_ref_no');
    $booking_ref_no = $_POST["booking_ref_no"];

    $params = array('cancellation_request' => 1, );
    $data = $db->update("hotels_bookings", $params, ["booking_ref_no" => $booking_ref_no]); //UPDATE THE CANCELATION STATUS IN DATABASE IF REQUEST IS MADE

    $booking = $db->select("hotels_bookings", '*', ["booking_ref_no" => $booking_ref_no]);
    $user = (json_decode($booking[0]['user_data']));

    // HOOK
    $hook = "hotels/cancellation_request";
    include "./hooks.php";

    echo json_encode(array('status' => true, 'message' => 'request received successfully'));
});

/*=======================
HOTEL STAYINGAPI AVAILABILITY
=======================*/
$router->post('hotel_stayingapi_availability', function () {
    include __DIR__ . "/../config.php";
    header('Content-Type: application/json');
    $hotel_id = $_POST['hotel_id'] ?? null;
    $room_id = $_POST['room_id'] ?? null;
    $checkin = $_POST['checkin'] ?? null;
    $checkout = $_POST['checkout'] ?? null;

    // Convert DD-MM-YYYY to YYYY-MM-DD if needed
    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $checkin)) {
        $parts = explode('-', $checkin);
        $checkin = "$parts[2]-$parts[1]-$parts[0]";
    }
    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $checkout)) {
        $parts = explode('-', $checkout);
        $checkout = "$parts[2]-$parts[1]-$parts[0]";
    }

    // Validate required params
    if (!$hotel_id || !$checkin || !$checkout) {
        echo json_encode(['status' => false, 'available' => false, 'message' => 'Missing required parameters', 'data' => []]);
        return;
    }

    $hotel = $db->get('hotels', ['stayingapi_platform', 'stayingapi_listing_id', 'stayingapi_url'], ['id' => $hotel_id]);
    $hasStayingApi = !empty($hotel) && (!empty($hotel['stayingapi_listing_id']) || !empty($hotel['stayingapi_url']));

    // ========================================================
    // STAYINGAPI PATH (external provider)
    // ========================================================
    if ($hasStayingApi) {
        $platform = $hotel['stayingapi_platform'];
        $listingId = $hotel['stayingapi_listing_id'];
        $stayingUrl = $hotel['stayingapi_url'];
        if (!empty($listingId)) {
            $url = 'https://api.stayingapi.com/v1/availability?platform=' . urlencode($platform) . '&listingId=' . urlencode($listingId) . '&startDate=' . urlencode($checkin) . '&endDate=' . urlencode($checkout);
        } else {
            $url = 'https://api.stayingapi.com/v1/availability?url=' . urlencode($stayingUrl) . '&platform=' . urlencode($platform) . '&startDate=' . urlencode($checkin) . '&endDate=' . urlencode($checkout);
        }
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . getenv('STAYINGAPI_KEY')]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        $resp = curl_exec($ch);
        $curlErr = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($curlErr) {
            echo json_encode(['status' => false, 'available' => false, 'message' => 'cURL error: ' . $curlErr, 'data' => []]);
            return;
        }

        if ($httpCode !== 200) {
            echo json_encode(['status' => false, 'available' => false, 'message' => 'API error: ' . $httpCode, 'data' => []]);
            return;
        }

        $decoded = json_decode($resp, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo json_encode(['status' => false, 'available' => false, 'message' => 'Invalid API response', 'data' => []]);
            return;
        }

        echo json_encode($decoded);
        return;
    }

    // ========================================================
    // INVENTORY PATH (our own hotel_blocks calendar)
    // ========================================================
    // Build list of room IDs to check
    $roomIds = [];
    if ($room_id) {
        $roomIds[] = (int)$room_id;
    } else {
        $rooms = $db->select('hotels_rooms', ['id'], ['hotel_id' => $hotel_id, 'status' => '1']);
        foreach ($rooms as $r) {
            $roomIds[] = (int)$r['id'];
        }
    }

    if (empty($roomIds)) {
        echo json_encode(['status' => true, 'available' => true, 'message' => 'No rooms found', 'data' => []]);
        return;
    }

    // Check for any blocked/unavailable/booked_unpaid date overlapping [checkin, checkout)
    // Overlap condition: block.date_from < checkout AND block.date_to > checkin
    $blocked = $db->select('hotels_blocks', ['room_id', 'date_from', 'date_to', 'status', 'reason'], [
        'room_id' => $roomIds,
        'date_from[<]' => $checkout,
        'date_to[>]' => $checkin,
        'status[!]' => 'available',  // exclude 'available' status entries
        'ORDER' => ['date_from' => 'ASC'],
    ]);

    $isAvailable = empty($blocked);

    $data = [];
    foreach ($roomIds as $rid) {
        $roomBlocked = array_filter($blocked, function($b) use ($rid) {
            return $b['room_id'] == $rid;
        });
        $data[] = [
            'room_id' => $rid,
            'available' => empty($roomBlocked),
            'blocked_dates' => array_values($roomBlocked),
        ];
    }

    echo json_encode([
        'status' => true,
        'available' => $isAvailable,
        'message' => $isAvailable ? 'Available for your dates' : 'Not available for your dates',
        'data' => $data,
    ]);
});

?>