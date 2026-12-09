<?php

$router->get('(properties)', function ($nav_menu) {
    $readFilter = function ($key) {
        return isset($_GET[$key]) && is_scalar($_GET[$key]) ? trim((string) $_GET[$key]) : '';
    };
    $filters = array(
        'listing_type' => $readFilter('listing_type'),
        'city' => $readFilter('city'),
        'property_type' => $readFilter('property_type'),
        'bedrooms' => $readFilter('bedrooms'),
        'price_min' => $readFilter('price_min'),
        'price_max' => $readFilter('price_max'),
    );

    $response = POST(api_url . 'properties/search', $filters);
    $properties = array();
    $error = '';
    if (isset($response->status) && $response->status === true && isset($response->data) && is_array($response->data)) {
        $properties = $response->data;
    } else {
        $error = isset($response->message) ? $response->message : 'Property search is temporarily unavailable.';
    }

    $meta = array(
        'title' => 'Properties for sale and rent',
        'meta_title' => 'Properties for sale and rent',
        'meta_desc' => 'Find properties for sale and rent.',
        'meta_img' => '',
        'meta_url' => '',
        'meta_author' => '',
        'nav_menu' => $nav_menu,
        'filters' => $filters,
        'data' => $properties,
        'error' => $error,
    );

    views($meta, 'Properties/Index');
});

$router->get('(property)/(\d+)/(.*)', function ($nav_menu, $id, $slug) {
    $response = POST(api_url . 'properties/detail', array('id' => $id));
    $property = null;
    $error = '';
    if (isset($response->status) && $response->status === true && isset($response->data)) {
        $property = $response->data;
    } else {
        $error = isset($response->message) ? $response->message : 'Property details are temporarily unavailable.';
    }

    if (!$property) {
        http_response_code(isset($response->status) ? 404 : 502);
    }

    $title = $property ? $property->name : 'Property not found';
    $meta = array(
        'title' => $title,
        'meta_title' => $title,
        'meta_desc' => $property ? strip_tags((string) $property->description) : $error,
        'meta_img' => '',
        'meta_url' => '',
        'meta_author' => '',
        'nav_menu' => $nav_menu,
        'data' => $property,
        'error' => $error,
    );

    views($meta, 'Properties/Details');
});

?>
