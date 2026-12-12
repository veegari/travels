<?php

namespace App\\Contracts;

/**
 * Internal contract implemented by each external hotel-provider adapter.
 *
 * Provider-specific HTTP requests, authentication and payload mapping belong
 * in the adapter, not in booking controllers or managed-inventory services.
 */
interface HotelSupplier
{
    /** Retrieve provider hotel/room details for the supplied criteria. */
    public function details(array $criteria): array;

    /** Submit the provider's original booking payload and return its response. */
    public function book(array $bookingData): array;
}