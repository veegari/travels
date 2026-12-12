<?php

namespace App\\Contracts;

/**
 * Internal contract implemented by each external flight-provider adapter.
 *
 * Provider-specific HTTP requests, authentication and payload mapping belong
 * in the adapter, not in booking controllers or the legacy booking model.
 */
interface FlightSupplier
{
    /** Search provider inventory and return its native response as an array. */
    public function search(array $criteria): array;

    /** Submit the provider's original booking payload and return its response. */
    public function book(array $bookingData): array;
}
