<?php

return [
    /*
    |--------------------------------------------------------------------------
    | External hotel suppliers
    |--------------------------------------------------------------------------
    |
    | Add one entry per external provider. Keep provider credentials in
    | environment variables and implement API calls in app/Services/HotelSuppliers.
    | Providers remain disabled until their adapter and credentials are ready.
    |
    | Managed hotel inventory (including hotel_twc room reservations) is not
    | an external supplier and must never be registered here.
    |
    */
    'providers' => [
        // 'provider_key' => [
        //     'enabled' => (bool) env('HOTEL_PROVIDER_KEY_ENABLED', false),
        //     'adapter' => App\\Services\\HotelSuppliers\\ProviderKeyHotelSupplier::class,
        //     'base_url' => env('HOTEL_PROVIDER_KEY_BASE_URL'),
        //     'api_key' => env('HOTEL_PROVIDER_KEY_API_KEY'),
        //     'api_secret' => env('HOTEL_PROVIDER_KEY_API_SECRET'),
        // ],
    ],
];