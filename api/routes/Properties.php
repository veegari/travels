<?php

$router->post('properties/search', function () {
    include "./config.php";

    $module = $db->select("modules", ["status"], [
        "name" => "properties",
        "type" => "properties",
    ]);
    if (empty($module) || $module[0]["status"] != 1) {
        echo json_encode(array("status" => false, "message" => "Property listings are currently unavailable.", "data" => array()));
        return;
    }

    $where = array(
        "status" => "1",
        "ORDER" => array("featured" => "DESC", "id" => "DESC"),
        "LIMIT" => array(0, 60),
    );

    if (isset($_POST["listing_type"]) && is_string($_POST["listing_type"]) && in_array($_POST["listing_type"], array("sale", "rent"), true)) {
        $where["listing_type"] = $_POST["listing_type"];
    }
    if (isset($_POST["city"]) && is_scalar($_POST["city"]) && trim((string) $_POST["city"]) !== "") {
        $where["city[~]"] = trim($_POST["city"]);
    }
    if (isset($_POST["property_type"]) && is_string($_POST["property_type"]) && in_array($_POST["property_type"], array("Apartment", "House", "Villa", "Land", "Commercial"), true)) {
        $where["property_type"] = $_POST["property_type"];
    }
    if (isset($_POST["bedrooms"]) && is_scalar($_POST["bedrooms"]) && filter_var($_POST["bedrooms"], FILTER_VALIDATE_INT) !== false && (int) $_POST["bedrooms"] > 0) {
        $where["bedrooms[>=]"] = (int) $_POST["bedrooms"];
    }
    if (isset($_POST["price_min"]) && is_scalar($_POST["price_min"]) && is_numeric($_POST["price_min"]) && (float) $_POST["price_min"] >= 0) {
        $where["price[>=]"] = (float) $_POST["price_min"];
    }
    if (isset($_POST["price_max"]) && is_scalar($_POST["price_max"]) && is_numeric($_POST["price_max"]) && (float) $_POST["price_max"] > 0) {
        $where["price[<=]"] = (float) $_POST["price_max"];
    }

    $properties = $db->select("properties", array(
        "id",
        "name",
        "listing_type",
        "property_type",
        "description",
        "price",
        "currency",
        "rent_period",
        "city",
        "country",
        "address",
        "bedrooms",
        "bathrooms",
        "area",
        "area_unit",
        "img",
        "featured",
    ), $where);

    echo json_encode(array("status" => true, "message" => "Property listings", "data" => $properties));
});

$router->post('properties/detail', function () {
    include "./config.php";

    $id = isset($_POST["id"]) && is_scalar($_POST["id"]) ? filter_var($_POST["id"], FILTER_VALIDATE_INT) : false;
    if ($id === false || $id < 1) {
        echo json_encode(array("status" => false, "message" => "A valid property ID is required."));
        return;
    }

    $module = $db->select("modules", ["status"], [
        "name" => "properties",
        "type" => "properties",
    ]);
    if (empty($module) || $module[0]["status"] != 1) {
        echo json_encode(array("status" => false, "message" => "Property listings are currently unavailable."));
        return;
    }

    $property = $db->get("properties", array(
        "id",
        "name",
        "listing_type",
        "property_type",
        "description",
        "price",
        "currency",
        "rent_period",
        "city",
        "country",
        "address",
        "bedrooms",
        "bathrooms",
        "area",
        "area_unit",
        "img",
        "contact_name",
        "contact_email",
        "contact_phone",
    ), array(
        "id" => $id,
        "status" => "1",
    ));

    if (empty($property)) {
        echo json_encode(array("status" => false, "message" => "Property not found."));
        return;
    }

    $property["images"] = $db->select("properties_images", ["img"], ["property_id" => $id]);
    echo json_encode(array("status" => true, "message" => "Property details", "data" => $property));
});

?>
