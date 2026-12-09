<?php

$router->get('(vacation-rentals)', function ($nav_menu) {
    $read = function ($key, $default = '') {
        return isset($_GET[$key]) && is_scalar($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
    };

    $checkin = $read('checkin', date('Y-m-d', strtotime('+1 day')));
    $checkout = $read('checkout', date('Y-m-d', strtotime('+2 days')));
    $guests = $read('guests', '1');
    $city = $read('city');
    $propertyType = $read('property_type');
    $maxPrice = $read('max_price');
    $response = POST(api_url . 'vacation_rentals/search', array(
        'city' => $city,
        'checkin' => $checkin,
        'checkout' => $checkout,
        'guests' => $guests,
        'property_type' => $propertyType,
        'max_price' => $maxPrice,
    ));

    $rentals = array();
    $error = '';
    if (isset($response->status) && $response->status === true && isset($response->data) && is_array($response->data)) {
        $rentals = $response->data;
    } else {
        $error = isset($response->message) ? $response->message : 'Vacation rental search is temporarily unavailable.';
    }

    $meta = array(
        'title' => 'Vacation Rentals',
        'meta_title' => 'Vacation Rentals',
        'meta_desc' => 'Find a whole home, cabin, or apartment for your next trip.',
        'meta_img' => '',
        'meta_url' => '',
        'meta_author' => '',
        'nav_menu' => $nav_menu,
        'filters' => array(
            'city' => $city,
            'checkin' => $checkin,
            'checkout' => $checkout,
            'guests' => $guests,
            'property_type' => $propertyType,
            'max_price' => $maxPrice,
        ),
        'data' => $rentals,
        'error' => $error,
    );

    views($meta, 'VacationRentals/Index');
});

$router->get('(vacation-rental)/(\d+)/(.*)', function ($nav_menu, $id, $slug) {
    $response = POST(api_url . 'vacation_rentals/detail', array('id' => $id));
    $rental = null;
    $error = '';
    if (isset($response->status) && $response->status === true && isset($response->data)) {
        $rental = $response->data;
    } else {
        $error = isset($response->message) ? $response->message : 'Vacation rental details are temporarily unavailable.';
    }

    if (!$rental) {
        http_response_code(isset($response->status) && $response->status === false ? 404 : 502);
    }
    if (!isset($_SESSION['form_token'])) {
        $_SESSION['form_token'] = bin2hex(random_bytes(32));
    }

    $validDate = function ($value) {
        if (!is_string($value)) {
            return false;
        }
        $date = DateTime::createFromFormat('!Y-m-d', $value);
        return $date && $date->format('Y-m-d') === $value;
    };
    $defaultCheckin = date('Y-m-d', strtotime('+1 day'));
    $defaultCheckout = date('Y-m-d', strtotime('+2 days'));
    $filters = array(
        'city' => isset($_GET['city']) && is_scalar($_GET['city']) ? trim((string) $_GET['city']) : '',
        'checkin' => isset($_GET['checkin']) && is_scalar($_GET['checkin']) && $validDate((string) $_GET['checkin']) ? trim((string) $_GET['checkin']) : $defaultCheckin,
        'checkout' => isset($_GET['checkout']) && is_scalar($_GET['checkout']) && $validDate((string) $_GET['checkout']) ? trim((string) $_GET['checkout']) : $defaultCheckout,
        'guests' => isset($_GET['guests']) && is_scalar($_GET['guests']) ? trim((string) $_GET['guests']) : '1',
    );
    if ($filters['checkout'] <= $filters['checkin']) {
        $filters['checkin'] = $defaultCheckin;
        $filters['checkout'] = $defaultCheckout;
    }

    $meta = array(
        'title' => $rental ? $rental->name : 'Vacation rental not found',
        'meta_title' => $rental ? $rental->name : 'Vacation rental not found',
        'meta_desc' => $rental ? strip_tags((string) $rental->description) : $error,
        'meta_img' => '',
        'meta_url' => '',
        'meta_author' => '',
        'nav_menu' => $nav_menu,
        'data' => $rental,
        'error' => $error,
        'filters' => $filters,
        'booking_error' => '',
    );

    views($meta, 'VacationRentals/Details');
});

$router->post('(vacation-rental)/book', function ($nav_menu) {
    CSRF();
    $readPost = function ($key) {
        return isset($_POST[$key]) && is_scalar($_POST[$key]) ? trim((string) $_POST[$key]) : '';
    };
    $params = array(
        'rental_id' => $readPost('rental_id'),
        'guest_name' => $readPost('guest_name'),
        'guest_email' => $readPost('guest_email'),
        'guest_phone' => $readPost('guest_phone'),
        'checkin' => $readPost('checkin'),
        'checkout' => $readPost('checkout'),
        'guests' => $readPost('guests'),
        'guest_message' => $readPost('guest_message'),
    );

    if (!isset($_POST['guest_name'], $_POST['guest_email'], $_POST['guest_phone'], $_POST['guest_message'])
        || $params['guest_name'] === ''
        || $params['guest_email'] === ''
        || $params['checkin'] === ''
        || $params['checkout'] === '') {
        $bookingResponse = (object) array('status' => false, 'message' => 'Please complete the booking request form.');
    } else {
        $bookingResponse = POST(api_url . 'vacation_rentals/book', $params);
    }

    if (isset($bookingResponse->status) && $bookingResponse->status === true && isset($bookingResponse->data)) {
        $detailResponse = POST(api_url . 'vacation_rentals/detail', array('id' => $params['rental_id']));
        $rental = isset($detailResponse->status, $detailResponse->data) && $detailResponse->status === true
            ? $detailResponse->data
            : null;
        $meta = array(
            'title' => 'Booking request received',
            'meta_title' => 'Booking request received',
            'meta_desc' => '',
            'meta_img' => '',
            'meta_url' => '',
            'meta_author' => '',
            'nav_menu' => $nav_menu,
            'booking' => $bookingResponse->data,
            'rental' => $rental,
        );
        views($meta, 'VacationRentals/Confirmation');
        return;
    }

    $detailResponse = POST(api_url . 'vacation_rentals/detail', array('id' => $params['rental_id']));
    $rental = isset($detailResponse->status, $detailResponse->data) && $detailResponse->status === true
        ? $detailResponse->data
        : null;
    $meta = array(
        'title' => $rental ? $rental->name : 'Vacation rental unavailable',
        'meta_title' => $rental ? $rental->name : 'Vacation rental unavailable',
        'meta_desc' => '',
        'meta_img' => '',
        'meta_url' => '',
        'meta_author' => '',
        'nav_menu' => $nav_menu,
        'data' => $rental,
        'error' => isset($bookingResponse->message) ? $bookingResponse->message : 'Could not submit the booking request.',
        'filters' => array(
            'city' => '',
            'checkin' => $params['checkin'],
            'checkout' => $params['checkout'],
            'guests' => $params['guests'],
        ),
        'booking_error' => isset($bookingResponse->message) ? $bookingResponse->message : 'Could not submit the booking request.',
        'old' => $params,
    );
    http_response_code(422);
    views($meta, 'VacationRentals/Details');
});

?>
