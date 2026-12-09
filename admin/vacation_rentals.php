<?php

require_once '_config.php';
auth_check();

$title = 'Vacation Rentals';
include '_header.php';
?>

<div class="page_head">
    <div class="panel-heading">
        <div class="float-start">
            <p class="m-0 page_title">Vacation Rentals</p>
        </div>
        <div class="float-end">
            <a class="btn btn-outline-primary" href="./vacation_rental_bookings.php">Booking requests</a>
        </div>
    </div>
</div>

<div class="container mt-3">
<?php

include './xcrud/xcrud.php';
$xcrud = Xcrud::get_instance();
$xcrud->table('vacation_rentals');
$xcrud->default_tab('Rental details');
$xcrud->order_by('id', 'desc');
$xcrud->validation_required('name');
$xcrud->validation_required('city');
$xcrud->relation('currency', 'currencies', 'name', 'name', 'status=1');
$xcrud->relation('user_id', 'users', 'user_id', 'email', 'user_type="Supplier"');
$xcrud->column_class('img', 'zoom_img');
$xcrud->change_type('img', 'image', true, array('width' => 200, 'path' => '../../uploads/'));
$xcrud->change_type('property_type', 'select', 'Apartment', 'Apartment,House,Villa,Cabin,Cottage,Guesthouse,Other');
$xcrud->change_type('status', 'select', '0', '1,0');
$xcrud->change_type('featured', 'select', '0', '1,0');
$xcrud->column_callback('status', 'create_status_icon');

$sessionUser = DECODE($_SESSION['phptravels_backend_user']);
$role = GET('users_roles', array('type_name' => $sessionUser->backend_user_type));
$isAdmin = isset($role[0]) && strtolower($role[0]->type_name) === 'admin';

if (!$isAdmin) {
    $xcrud->where('user_id =', $sessionUser->backend_user_id);
    $xcrud->pass_var('user_id', $sessionUser->backend_user_id);
    $xcrud->change_type('user_id', 'hidden');
    $xcrud->columns('status,img,name,property_type,city,nightly_rate,currency,max_guests');
    $xcrud->fields('name,property_type,img,description,nightly_rate,cleaning_fee,currency,city,country,address,bedrooms,bathrooms,beds,max_guests,min_nights,checkin_time,checkout_time,amenities,contact_name,contact_email,contact_phone', false, 'Rental details');
} else {
    $xcrud->columns('status,featured,img,name,property_type,user_id,city,nightly_rate,currency,max_guests');
    $xcrud->fields('status,featured,name,property_type,img,description,nightly_rate,cleaning_fee,currency,city,country,address,bedrooms,bathrooms,beds,max_guests,min_nights,checkin_time,checkout_time,amenities,user_id,contact_name,contact_email,contact_phone', false, 'Rental details');
}

if (!isset($permission_add)) {
    $xcrud->unset_add();
}
if (!isset($permission_edit)) {
    $xcrud->unset_edit();
}
if (!isset($permission_delete)) {
    $xcrud->unset_remove();
}

$xcrud->after_insert('refresh');
$xcrud->after_update('refresh');

$images = $xcrud->nested_table('Photos', 'id', 'vacation_rentals_images', 'rental_id');
$images->columns('img');
$images->fields('img');
$images->column_class('img', 'zoom_img');
$images->change_type('img', 'image', true, array('width' => 200, 'path' => '../../uploads/'));
$images->change_type('rental_id', 'hidden');
if (!isset($permission_add)) {
    $images->unset_add();
}
if (!isset($permission_edit)) {
    $images->unset_edit();
}
if (!isset($permission_delete)) {
    $images->unset_remove();
}

$blocks = $xcrud->nested_table('Unavailable dates', 'id', 'vacation_rentals_blocks', 'rental_id');
$blocks->columns('date_from,date_to,reason');
$blocks->fields('date_from,date_to,reason');
$blocks->change_type('rental_id', 'hidden');
if (!isset($permission_add)) {
    $blocks->unset_add();
}
if (!isset($permission_edit)) {
    $blocks->unset_edit();
}
if (!isset($permission_delete)) {
    $blocks->unset_remove();
}

echo $xcrud->render();
?>
</div>

<?php include '_footer.php'; ?>
