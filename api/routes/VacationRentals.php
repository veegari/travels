<?php

function vacation_rentals_api_response($status, $message, $data = null)
{
    echo json_encode(array(
        'status' => $status,
        'message' => $message,
        'data' => $data,
    ));
}

function vacation_rentals_valid_date($value)
{
    if (!is_string($value)) {
        return false;
    }

    $date = DateTime::createFromFormat('!Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function vacation_rentals_module_enabled($db)
{
    $module = $db->get('modules', 'status', array(
        'name' => 'vacation_rentals',
        'type' => 'vacation_rentals',
    ));

    return $module === '1' || $module === 1;
}

$router->post('vacation_rentals/search', function () {
    include './config.php';

    if (!vacation_rentals_module_enabled($db)) {
        vacation_rentals_api_response(false, 'Vacation rentals are currently unavailable.', array());
        return;
    }

    $city = isset($_POST['city']) && is_scalar($_POST['city']) ? trim((string) $_POST['city']) : '';
    $checkin = isset($_POST['checkin']) && is_string($_POST['checkin']) ? $_POST['checkin'] : '';
    $checkout = isset($_POST['checkout']) && is_string($_POST['checkout']) ? $_POST['checkout'] : '';
    $guests = isset($_POST['guests']) && filter_var($_POST['guests'], FILTER_VALIDATE_INT) !== false ? (int) $_POST['guests'] : 1;
    $propertyType = isset($_POST['property_type']) && is_string($_POST['property_type']) ? trim($_POST['property_type']) : '';
    $maxPrice = isset($_POST['max_price']) && is_scalar($_POST['max_price']) && is_numeric($_POST['max_price'])
        ? (float) $_POST['max_price']
        : 0;

    if (!vacation_rentals_valid_date($checkin) || !vacation_rentals_valid_date($checkout) || $checkout <= $checkin) {
        vacation_rentals_api_response(false, 'Choose valid check-in and check-out dates.', array());
        return;
    }
    if ($checkin < date('Y-m-d')) {
        vacation_rentals_api_response(false, 'Check-in dates must be today or later.', array());
        return;
    }
    if ($guests < 1 || $guests > 30) {
        vacation_rentals_api_response(false, 'Guest count must be between 1 and 30.', array());
        return;
    }

    $start = new DateTime($checkin);
    $end = new DateTime($checkout);
    $nights = (int) $start->diff($end)->days;
    $where = array(
        'status' => '1',
        'max_guests[>=]' => $guests,
        'ORDER' => array('featured' => 'DESC', 'id' => 'DESC'),
        'LIMIT' => array(0, 100),
    );
    if ($city !== '') {
        $where['city[~]'] = $city;
    }
    if (in_array($propertyType, array('Apartment', 'House', 'Villa', 'Cabin', 'Cottage', 'Guesthouse', 'Other'), true)) {
        $where['property_type'] = $propertyType;
    }
    if ($maxPrice > 0) {
        $where['nightly_rate[<=]'] = $maxPrice;
    }

    $rentals = $db->select('vacation_rentals', array(
        'id',
        'name',
        'property_type',
        'description',
        'nightly_rate',
        'cleaning_fee',
        'currency',
        'city',
        'country',
        'bedrooms',
        'bathrooms',
        'beds',
        'max_guests',
        'min_nights',
        'img',
        'featured',
    ), $where);

    if (empty($rentals)) {
        vacation_rentals_api_response(true, 'Vacation rental search results.', array());
        return;
    }

    $rentalIds = array_column($rentals, 'id');
    $blocked = $db->select('vacation_rentals_blocks', array('rental_id'), array(
        'rental_id' => $rentalIds,
        'date_from[<]' => $checkout,
        'date_to[>]' => $checkin,
    ));
    $blockedIds = array_map('intval', array_column($blocked, 'rental_id'));

    $booked = $db->select('vacation_rental_bookings', array('rental_id'), array(
        'rental_id' => $rentalIds,
        'date_from[<]' => $checkout,
        'date_to[>]' => $checkin,
        'OR' => array(
            'status' => 'confirmed',
            'AND' => array(
                'status' => 'pending',
                'hold_expires_at[>]' => date('Y-m-d H:i:s'),
            ),
        ),
    ));
    $bookedIds = array_map('intval', array_column($booked, 'rental_id'));

    $available = array();
    foreach ($rentals as $rental) {
        if ($nights < (int) $rental['min_nights']
            || in_array((int) $rental['id'], $blockedIds, true)
            || in_array((int) $rental['id'], $bookedIds, true)) {
            continue;
        }

        $rental['nights'] = $nights;
        $rental['total_price'] = number_format(
            ((float) $rental['nightly_rate'] * $nights) + (float) $rental['cleaning_fee'],
            2,
            '.',
            ''
        );
        $available[] = $rental;
    }

    vacation_rentals_api_response(true, 'Vacation rental search results.', $available);
});

$router->post('vacation_rentals/detail', function () {
    include './config.php';

    $id = isset($_POST['id']) && is_scalar($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
    if ($id === false || $id < 1) {
        vacation_rentals_api_response(false, 'A valid vacation rental ID is required.');
        return;
    }
    if (!vacation_rentals_module_enabled($db)) {
        vacation_rentals_api_response(false, 'Vacation rentals are currently unavailable.');
        return;
    }

    $rental = $db->get('vacation_rentals', array(
        'id',
        'name',
        'property_type',
        'description',
        'nightly_rate',
        'cleaning_fee',
        'currency',
        'city',
        'country',
        'address',
        'bedrooms',
        'bathrooms',
        'beds',
        'max_guests',
        'min_nights',
        'checkin_time',
        'checkout_time',
        'amenities',
        'img',
        'contact_name',
        'contact_email',
        'contact_phone',
    ), array(
        'id' => $id,
        'status' => '1',
    ));

    if (empty($rental)) {
        vacation_rentals_api_response(false, 'Vacation rental not found.');
        return;
    }

    $rental['images'] = $db->select('vacation_rentals_images', array('img'), array('rental_id' => $id));
    vacation_rentals_api_response(true, 'Vacation rental details.', $rental);
});

$router->post('vacation_rentals/book', function () {
    include './config.php';

    if (!vacation_rentals_module_enabled($db)) {
        vacation_rentals_api_response(false, 'Vacation rentals are currently unavailable.');
        return;
    }

    $rentalId = isset($_POST['rental_id']) ? filter_var($_POST['rental_id'], FILTER_VALIDATE_INT) : false;
    $guests = isset($_POST['guests']) ? filter_var($_POST['guests'], FILTER_VALIDATE_INT) : false;
    $checkin = isset($_POST['checkin']) && is_string($_POST['checkin']) ? $_POST['checkin'] : '';
    $checkout = isset($_POST['checkout']) && is_string($_POST['checkout']) ? $_POST['checkout'] : '';
    $name = isset($_POST['guest_name']) && is_string($_POST['guest_name']) ? trim($_POST['guest_name']) : '';
    $email = isset($_POST['guest_email']) && is_string($_POST['guest_email']) ? trim($_POST['guest_email']) : '';
    $phone = isset($_POST['guest_phone']) && is_string($_POST['guest_phone']) ? trim($_POST['guest_phone']) : '';
    $message = isset($_POST['guest_message']) && is_string($_POST['guest_message']) ? trim($_POST['guest_message']) : '';

    if ($rentalId === false || $rentalId < 1
        || $guests === false || $guests < 1 || $guests > 30
        || !vacation_rentals_valid_date($checkin)
        || !vacation_rentals_valid_date($checkout)
        || $checkout <= $checkin
        || $checkin < date('Y-m-d')
        || $name === ''
        || strlen($name) > 150
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($email) > 255
        || strlen($phone) > 50
        || strlen($message) > 2000) {
        vacation_rentals_api_response(false, 'Please check the guest details and stay dates.');
        return;
    }

    $booking = null;
    $failure = '';
    $db->action(function ($db) use ($rentalId, $guests, $checkin, $checkout, $name, $email, $phone, $message, &$booking, &$failure) {
        $lock = $db->query(
            'SELECT id FROM <vacation_rentals> WHERE <id> = :id FOR UPDATE',
            array(':id' => $rentalId)
        );
        if (!$lock || !$lock->fetchColumn()) {
            $failure = 'Vacation rental not found.';
            return false;
        }

        $rental = $db->get('vacation_rentals', array(
            'id',
            'nightly_rate',
            'cleaning_fee',
            'currency',
            'max_guests',
            'min_nights',
            'user_id',
        ), array('id' => $rentalId, 'status' => '1'));

        if (empty($rental)) {
            $failure = 'Vacation rental is not currently accepting booking requests.';
            return false;
        }
        if ($guests > (int) $rental['max_guests']) {
            $failure = 'Guest count exceeds this rental’s capacity.';
            return false;
        }

        $nights = (int) (new DateTime($checkin))->diff(new DateTime($checkout))->days;
        if ($nights < (int) $rental['min_nights']) {
            $failure = 'The requested stay is shorter than this rental’s minimum stay.';
            return false;
        }

        $blocked = $db->query(
            'SELECT <id> FROM <vacation_rentals_blocks> WHERE <rental_id> = :rental_id AND <date_from> < :checkout AND <date_to> > :checkin LIMIT 1',
            array(':rental_id' => $rentalId, ':checkout' => $checkout, ':checkin' => $checkin)
        );
        $booked = $db->query(
            "SELECT <id> FROM <vacation_rental_bookings> WHERE <rental_id> = :rental_id AND <date_from> < :checkout AND <date_to> > :checkin AND (<status> = 'confirmed' OR (<status> = 'pending' AND <hold_expires_at> > NOW())) LIMIT 1",
            array(':rental_id' => $rentalId, ':checkout' => $checkout, ':checkin' => $checkin)
        );
        if (($blocked && $blocked->fetchColumn()) || ($booked && $booked->fetchColumn())) {
            $failure = 'Those dates are no longer available. Please choose another stay.';
            return false;
        }

        $total = ((float) $rental['nightly_rate'] * $nights) + (float) $rental['cleaning_fee'];
        $reference = 'VR' . date('ymd') . strtoupper(bin2hex(random_bytes(5)));
        $holdExpiresAt = date('Y-m-d H:i:s', time() + 86400);
        $db->insert('vacation_rental_bookings', array(
            'booking_ref' => $reference,
            'rental_id' => $rentalId,
            'owner_user_id' => $rental['user_id'],
            'guest_name' => $name,
            'guest_email' => $email,
            'guest_phone' => $phone,
            'date_from' => $checkin,
            'date_to' => $checkout,
            'nights' => $nights,
            'guests' => $guests,
            'nightly_rate' => $rental['nightly_rate'],
            'cleaning_fee' => $rental['cleaning_fee'],
            'total_price' => number_format($total, 2, '.', ''),
            'currency' => $rental['currency'],
            'guest_message' => $message,
            'status' => 'pending',
            'hold_expires_at' => $holdExpiresAt,
        ));

        $booking = array(
            'booking_ref' => $reference,
            'rental_id' => $rentalId,
            'date_from' => $checkin,
            'date_to' => $checkout,
            'nights' => $nights,
            'guests' => $guests,
            'total_price' => number_format($total, 2, '.', ''),
            'currency' => $rental['currency'],
            'hold_expires_at' => $holdExpiresAt,
        );
        return true;
    });

    if ($booking === null) {
        vacation_rentals_api_response(false, $failure !== '' ? $failure : 'Could not create the booking request.');
        return;
    }

    vacation_rentals_api_response(true, 'Your booking request is on hold for 24 hours while the host responds.', $booking);
});

?>
