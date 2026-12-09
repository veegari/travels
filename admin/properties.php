<?php

require_once '_config.php';
auth_check();

$title = 'Properties';
include '_header.php';
?>

<div class="page_head">
    <div class="panel-heading">
        <div class="float-start">
            <p class="m-0 page_title">Properties</p>
        </div>
    </div>
</div>

<div class="container mt-3">
<?php

include './xcrud/xcrud.php';
$xcrud = Xcrud::get_instance();
$xcrud->table('properties');
$xcrud->default_tab('Listing details');
$xcrud->order_by('id', 'desc');
$xcrud->validation_required('name');
$xcrud->validation_required('city');
$xcrud->relation('currency', 'currencies', 'name', 'name', 'status=1');
$xcrud->relation('user_id', 'users', 'user_id', 'email', 'user_type="Supplier"');
$xcrud->column_class('img', 'zoom_img');
$xcrud->change_type('img', 'image', true, array('width' => 200, 'path' => '../../uploads/'));
$xcrud->change_type('listing_type', 'select', 'sale', 'sale,rent');
$xcrud->change_type('property_type', 'select', 'Apartment', 'Apartment,House,Villa,Land,Commercial');
$xcrud->change_type('rent_period', 'select', 'month', 'day,week,month,year');
$xcrud->change_type('area_unit', 'select', 'sqm', 'sqm,sqft');
$xcrud->change_type('status', 'select', '1', '1,0');
$xcrud->change_type('featured', 'select', '0', '1,0');
$xcrud->column_callback('status', 'create_status_icon');

$sessionUser = DECODE($_SESSION['phptravels_backend_user']);
$role = GET('users_roles', array('type_name' => $sessionUser->backend_user_type));
$isAdmin = isset($role[0]) && strtolower($role[0]->type_name) === 'admin';

if (!$isAdmin) {
    $xcrud->where('user_id =', $sessionUser->backend_user_id);
    $xcrud->pass_var('user_id', $sessionUser->backend_user_id);
    $xcrud->change_type('user_id', 'hidden');
    $xcrud->columns('img,name,listing_type,property_type,city,price,currency,bedrooms,bathrooms');
    $xcrud->fields('name,listing_type,property_type,img,description,price,currency,rent_period,city,country,address,bedrooms,bathrooms,area,area_unit,contact_name,contact_email,contact_phone', false, 'Listing details');
} else {
    $xcrud->columns('status,featured,img,name,listing_type,property_type,user_id,city,price,currency');
    $xcrud->fields('status,featured,name,listing_type,property_type,img,description,price,currency,rent_period,city,country,address,bedrooms,bathrooms,area,area_unit,user_id,contact_name,contact_email,contact_phone', false, 'Listing details');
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

$images = $xcrud->nested_table('Photos', 'id', 'properties_images', 'property_id');
$images->columns('img');
$images->fields('img');
$images->column_class('img', 'zoom_img');
$images->change_type('img', 'image', true, array('width' => 200, 'path' => '../../uploads/'));
$images->change_type('property_id', 'hidden');
if (!isset($permission_add)) {
    $images->unset_add();
}
if (!isset($permission_edit)) {
    $images->unset_edit();
}
if (!isset($permission_delete)) {
    $images->unset_remove();
}

echo $xcrud->render();
?>
</div>

<?php include '_footer.php'; ?>
