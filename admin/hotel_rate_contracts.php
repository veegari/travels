<?php

require_once '_config.php';
auth_check();

$sessionUser = DECODE($_SESSION['phptravels_backend_user']);
$role = GET('users_roles', array('type_name' => $sessionUser->backend_user_type));
$permissions = isset($role[0]->permissions) ? json_decode($role[0]->permissions) : null;
$isAdmin = isset($role[0]) && strtolower($role[0]->type_name) === 'admin';
$hasHotelAccess = $permissions && isset($permissions->hotels->page_access);

if (!$isAdmin || !$hasHotelAccess) {
    http_response_code(403);
    exit('Administrator hotel access is required.');
}

$canAdd = isset($permissions->hotels->add);
$canEdit = isset($permissions->hotels->edit);
$canDelete = isset($permissions->hotels->delete);

$title = 'STO Rate Contracts';
include '_header.php';
?>

<div class="page_head">
    <div class="panel-heading">
        <div class="float-start">
            <p class="m-0 page_title">STO Rate Contracts</p>
        </div>
        <div class="float-end">
            <a href="./hotels.php" class="btn btn-outline-primary">Back to hotels</a>
        </div>
    </div>
</div>

<div class="container mt-3">
    <div class="alert alert-info" role="status">
        Contract rates are administrator-only reference data. They are separate from public per-room prices and do not create room availability.
    </div>
    <?php
    include './xcrud/xcrud.php';
    $xcrud = Xcrud::get_instance();
    $xcrud->table('hotel_rate_contracts');
    $xcrud->order_by('contract_year', 'desc');
    $xcrud->default_tab('Contract details');
    $xcrud->change_type('status', 'select', 'draft', 'draft,active,expired');
    $xcrud->change_type('taxes_included', 'select', '1', '1,0');
    $xcrud->columns('status,contract_year,contract_name,supplier_name,currency,meal_plan,source_document');
    $xcrud->fields(
        'status,contract_name,supplier_name,contract_year,currency,meal_plan,taxes_included,availability_terms,excluded_fees,child_policy,group_leader_policy,payment_terms,room_allocation_terms,cancellation_policy,other_terms,supplier_email,supplier_phone,supplier_website,checkin_time,checkout_time,source_document',
        false,
        'Contract details'
    );
    $xcrud->readonly('created_at,updated_at');
    $xcrud->unset_view();

    if (!$canAdd) {
        $xcrud->unset_add();
    }
    if (!$canEdit) {
        $xcrud->unset_edit();
    }
    if (!$canDelete) {
        $xcrud->unset_remove();
    }

    $rates = $xcrud->nested_table('Seasonal rate lines', 'id', 'hotel_contract_rates', 'contract_id');
    $rates->relation('hotel_id', 'hotels', 'id', 'name');
    $rates->relation('currency', 'currencies', 'name', 'name', 'status=1');
    $rates->columns('hotel_id,season_name,period_label,rate_label,rate_amount,currency,rate_unit');
    $rates->fields('hotel_id,season_name,period_label,rate_label,rate_amount,currency,rate_unit,notes');
    $rates->change_type('contract_id', 'hidden');
    if (!$canAdd) {
        $rates->unset_add();
    }
    if (!$canEdit) {
        $rates->unset_edit();
    }
    if (!$canDelete) {
        $rates->unset_remove();
    }

    echo $xcrud->render();
    ?>
</div>

<?php include '_footer.php'; ?>
