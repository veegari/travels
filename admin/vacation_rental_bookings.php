<?php

require_once '_config.php';
auth_check();

$title = 'Vacation Rental Booking Requests';
include '_header.php';
?>

<div class="page_head">
    <div class="panel-heading">
        <div class="float-start">
            <p class="m-0 page_title">Vacation Rental Booking Requests</p>
        </div>
    </div>
</div>

<div class="container mt-3">
<?php

include './xcrud/xcrud.php';
$xcrud = Xcrud::get_instance();
$xcrud->table('vacation_rental_bookings');
$xcrud->order_by('id', 'desc');
$xcrud->relation('rental_id', 'vacation_rentals', 'id', 'name');
$xcrud->change_type('status', 'select', 'pending', 'pending,confirmed,cancelled');
$xcrud->columns('booking_ref,rental_id,guest_name,guest_email,date_from,date_to,guests,total_price,currency,status,hold_expires_at');
$xcrud->fields('booking_ref,rental_id,owner_user_id,guest_name,guest_email,guest_phone,date_from,date_to,nights,guests,nightly_rate,cleaning_fee,total_price,currency,guest_message,status,hold_expires_at,created_at');
$xcrud->readonly('booking_ref,rental_id,owner_user_id,guest_name,guest_email,guest_phone,date_from,date_to,nights,guests,nightly_rate,cleaning_fee,total_price,currency,guest_message,hold_expires_at,created_at');
$xcrud->unset_add();
$xcrud->unset_remove();
$xcrud->before_update(function ($postdata, $primary, $xcrud) {
    $changes = $postdata->to_array();
    if (!isset($changes['status']) || $changes['status'] !== 'confirmed') {
        return;
    }

    $bookings = GET('vacation_rental_bookings', array('id' => (int) $primary));
    if (empty($bookings)) {
        $xcrud->set_exception('status', 'This booking request could not be found.', 'error');
        return;
    }

    $booking = $bookings[0];
    if ($booking->status === 'cancelled') {
        $xcrud->set_exception('status', 'Cancelled booking requests cannot be confirmed.', 'error');
        return;
    }
    if ($booking->status === 'pending' && $booking->hold_expires_at <= date('Y-m-d H:i:s')) {
        $xcrud->set_exception('status', 'This booking request has expired and cannot be confirmed.', 'error');
        return;
    }

    $blocked = GET('vacation_rentals_blocks', array(
        'rental_id' => (int) $booking->rental_id,
        'date_from[<]' => $booking->date_to,
        'date_to[>]' => $booking->date_from,
    ));
    $conflicts = GET('vacation_rental_bookings', array(
        'rental_id' => (int) $booking->rental_id,
        'id[!]' => (int) $primary,
        'date_from[<]' => $booking->date_to,
        'date_to[>]' => $booking->date_from,
        'OR' => array(
            'status' => 'confirmed',
            'AND' => array(
                'status' => 'pending',
                'hold_expires_at[>]' => date('Y-m-d H:i:s'),
            ),
        ),
    ));
    if (!empty($blocked) || !empty($conflicts)) {
        $xcrud->set_exception('status', 'These dates are no longer available and cannot be confirmed.', 'error');
    }
});

$sessionUser = DECODE($_SESSION['phptravels_backend_user']);
$role = GET('users_roles', array('type_name' => $sessionUser->backend_user_type));
$isAdmin = isset($role[0]) && strtolower($role[0]->type_name) === 'admin';
if (!$isAdmin) {
    $xcrud->where('owner_user_id =', $sessionUser->backend_user_id);
}
if (!isset($permission_edit)) {
    $xcrud->unset_edit();
}

echo $xcrud->render();
?>
</div>

<?php include '_footer.php'; ?>
