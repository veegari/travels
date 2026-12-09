<?php

use Medoo\Medoo;
require_once '_config.php';
auth_check();

$seuser = DECODE($_SESSION['phptravels_backend_user']);
$role = GET('users_roles', array('type_name' => $seuser->backend_user_type));
$isHotelAdmin = isset($role[0]) && strtolower($role[0]->type_name) === 'admin';

$title = T::hotels;
include "_header.php";

?>

<div class="page_head">
    <div class="panel-heading">
        <div class="float-start">
             <p class="m-0 page_title"><?=T::hotels?></p>
         </div>
        <div class="float-end">
        <?php if ($isHotelAdmin) { ?>
        <a href="./hotel_rate_contracts.php" class="btn btn-outline-primary">STO rate contracts</a>
        <?php } ?>
        </div>
    </div>
</div>

<div class="container mt-3">

<?php

include('./xcrud/xcrud.php');
$xcrud = Xcrud::get_instance();
$xcrud->table('hotels');
$xcrud->default_tab('Hotel Details');

$xcrud->order_by('id','desc');
$xcrud->validation_required('desc');
$xcrud->column_callback('stars', 'stars');
$xcrud->relation('hotel_type_id','hotels_settings','id','name','setting_type = "hotels_type"');
$xcrud->relation('location','locations','city','city');
$xcrud->relation('user_id','users','user_id','email','user_type="supplier"');
$xcrud->relation('currency','currencies','name','name','status=1');

$xcrud->unset_title();
$xcrud->unset_csv();
$xcrud->unset_view();
$xcrud->column_class('img', 'zoom_img');
$xcrud->change_type('img', 'image', true, array('width' => 200, 'path' => '../../uploads/',
// $xcrud->unset_add();
// $xcrud->unset_edit();
// 'thumbs'=>array(
// array('width'=> 50, 'marker'=>'_s'),
// array('width'=> 100, 'marker'=>'_m'),
// array('width'=> 500, 'marker'=>'_l'),
// array('width'=> 1000, 'marker'=>'_xl'),
// array('width' => 250, 'folder' => 'thumbs' // using 'thumbs' subfolder
// ))
));

// $xcrud->column_callback('thumb_img', 'thumb_img');
$xcrud->change_type('location_cords','point','39.909736,-6.679687',
array(
'text'=>'Your are here',
// 'search_text'=>'dubai',
'search'=>true,
'coords'=>true,
));

$xcrud->change_type('starts','select','1','1,2,3,4,5');
$xcrud->change_type('rating','select','1','0,1,2,3,4,5');

// CONDITION IF ADMIN SHOW ALL LISTINGS ELSE SHOW ONLY USER BASED LISTING
if (isset($role[0])){ if (strtolower($role[0]->type_name) == "admin" ){} else {
$xcrud->where('user_id =', DECODE($_SESSION['phptravels_backend_user'])->backend_user_id);
} }

// IF ADMIN SHOW ALL OPTIONS
if (isset($role[0])){ if (strtolower($role[0]->type_name) == "admin" ){
$xcrud->columns('status,featured,img,name,hotel_type_id,user_id,location,stars');
} else {
$xcrud->columns('img,name,hotel_type_id,location,stars');
} }

// USER PERMISSIONS
if (!isset($permission_delete)){ $xcrud->unset_remove(); }
if (!isset($permission_edit)){ $xcrud->unset_edit(); } else {
$xcrud->column_callback('user_id', 'user_id');
$xcrud->column_callback('location', 'location_id');
$xcrud->column_callback('status', 'create_status_icon');
$xcrud->column_callback('featured', 'featured');
$xcrud->field_callback('status','Enable_Disable');
$xcrud->field_callback('refundable','Yes_No');
$xcrud->field_callback('featured','Yes_No');
}

$xcrud->column_width('stars','110px');
$xcrud->column_width('img','60px');
$xcrud->column_width('featured','5%');
$xcrud->column_width('status','5%');

// REFRESH PAGE
$xcrud->after_insert('refresh');
$xcrud->after_update('refresh');

$images = $xcrud->nested_table('Images','id','hotels_images','hotel_id');
$images->columns('img,source_url,source_page');
$images->fields('img,source_url,source_page');
$images->column_class('img', 'zoom_img');
$images->change_type('img', 'image', true, array('width' => 200, 'path' => '../../uploads/',));

$images->change_type('hotel_id','hidden');

// ROOMS
$rooms = $xcrud->nested_table('Rooms','id','hotels_rooms','hotel_id');
$rooms->columns('thumb_img,room_type_id,room_quantity');
$rooms->fields('status,thumb_img,room_type_id,room_quantity,room_amenities');
$rooms->field_callback('status','Enable_Disable');
$rooms->relation('room_type_id','hotels_settings','id','name','setting_type = "rooms_type"');
$inventory_quantities = implode(',', range(0, 127));
$rooms->change_type('room_quantity','select','0',$inventory_quantities);
$rooms->change_type('room_adults','select','1','1,2,3,4,5,6,7,8,9');
$rooms->change_type('room_children','select','0','0,1,2,3,4,5,6,7,8,9');
$rooms->column_class('thumb_img', 'zoom_img');
$rooms->change_type('thumb_img', 'image', true, array('width' => 200, 'path' => '../../uploads/',));
$rooms->column_callback('status', 'create_status_icon');
$rooms->default_tab('Hotel Room');
$rooms->fk_relation('room_amenities', 'id', 'rooms_amenties_fk', 'room_id', 'amenity_id', 'hotels_settings', 'id', array('name'), 'setting_type = "room_amenities"' );

// ROOM OPTIONS
$rooms_options = $rooms->nested_table('Options','id','hotels_rooms_options','room_id');
$rooms_options->field_callback('breakfast','Yes_No');
$rooms_options->field_callback('cancellation','Yes_No');
$rooms_options->change_type('adults','select','1','1,2,3,4,5,6,7,8,9');
$rooms_options->change_type('childs','select','0','0,1,2,3,4,5,6,7,8,9');
$rooms_options->change_type('quantity','select','0',$inventory_quantities);
$rooms_options->change_type('room_id','hidden');

// ROOM INVENTORY / BLOCKED DATES
$rooms_inventory = $rooms->nested_table('Inventory / Blocked Dates','id','hotels_blocks','room_id');
$rooms_inventory->columns('date_from,date_to,status,reason');
$rooms_inventory->fields('date_from,date_to,status,reason');
$rooms_inventory->change_type('room_id','hidden');
$rooms_inventory->change_type('date_from','date');
$rooms_inventory->change_type('date_to','date');
$rooms_inventory->change_type('status','select','blocked','available,blocked,booked_unpaid,booked_paid');
$rooms_inventory->column_name('date_from','From');
$rooms_inventory->column_name('date_to','To');
$rooms_inventory->column_name('status','Status');
$rooms_inventory->column_name('reason','Reason');

$seuser = DECODE($_SESSION['phptravels_backend_user']);
$params = array("type_name"=> $seuser->backend_user_type);
$role = GET('users_roles',$params);

if (isset($role[0])){ if (strtolower($role[0]->type_name) == "admin" ){
    $xcrud->relation('user_id','users','user_id','email','user_type="supplier"');
    $xcrud->columns('status,featured,img,name,hotel_type_id,user_id,location,stars');
    $xcrud->fields('status,name,featured,img,checkin,checkout,currency,user_id,refundable,stars,rating,hotel_amenities,desc,policy,cancellation,booking_age_requirement,stayingapi_platform,stayingapi_listing_id,stayingapi_url', false, 'Hotel Details');

} else {

    $xcrud->columns('img,name,hotel_type_id,location,stars');
    $xcrud->fields('name,img,checkin,checkout,currency,refundable,stars,rating,hotel_amenities,desc,policy,cancellation,booking_age_requirement,stayingapi_platform,stayingapi_listing_id,stayingapi_url', false, 'Hotel Details');
    $xcrud->pass_var('user_id', $seuser->backend_user_id);

    // CONDITION IF ADMIN SHOW ALL LISTINGS ELSE SHOW ONLY USER BASED LISTING
    $xcrud->where('user_id=', $seuser->backend_user_id);
    $xcrud->change_type('user_id','hidden');

} }

$xcrud->fk_relation('hotel_amenities', 'id', 'hotels_amenties_fk', 'hotel_id', 'amenity_id', 'hotels_settings', 'id', array('name'), 'setting_type = "hotel_amenities"' );

$translation = $xcrud->nested_table('Translations','id','hotels_translations','hotel_id');
$translation->columns('name,desc,policy,language_id');
$translation->fields('name,desc,policy,language_id');
$translation->column_name('language_id','Languages');
$translation->relation('language_id','languages','id', 'name');
$translation->field_callback('language_id','checklanguage');
$translation->unset_add();

$xcrud->column_name('desc','Description');
$xcrud->column_name('hotel_type_id','Accommodation type');
$xcrud->fields('hotel_type_id,location,address,location_cords', false, 'Location');
$xcrud->fields('hotel_email,hotel_website,hotel_phone', false, 'Contact');
$xcrud->fields('stayingapi_platform,stayingapi_listing_id,stayingapi_url', false, 'StayingAPI');

echo $xcrud->render();

?>

<!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBvPooGV84U2zlu--JO8IQQvKDakc_VJ6k&libraries=places&callback=initAutocomplete"
async defer></script> -->

<?php include "_footer.php"; ?>