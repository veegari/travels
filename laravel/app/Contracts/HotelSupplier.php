<?php

namespace App\\Contracts;

/**
 * Internal contract implemented by each external hotel-provider adapter.
 *
 * details() returns normalized hotel, room and option data as documented in
 * HotelSuppliers/README.md. Preserve native provider booking payloads.
 */
interface HotelSupplier
{
    /** Retrieve current hotel details, room rates and bookable options. */
    public function details(array $criteria): array;

    /** Submit the provider's original booking payload and return its response. */
    public function book(array $bookingData): array;
}