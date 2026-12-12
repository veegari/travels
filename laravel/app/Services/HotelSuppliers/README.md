# External hotel supplier adapters

This directory is the extension point for external hotel-provider APIs.

For each external provider:

1. Add a class implementing `App\\Contracts\\HotelSupplier`.
2. Implement `details(array $criteria): array` and `book(array $bookingData): array`.
3. Put provider-specific HTTP calls, authentication, timeouts and response mapping in that adapter.
4. Register the adapter in `config/hotel_suppliers.php`; keep it disabled until credentials and integration tests are ready.
5. Store provider credentials in environment variables, never in source control.

Preserve the provider's native hotel, room, rate and offer identifiers, together
with the original booking payload in the quote snapshot. The booking adapter
must submit the provider-specific payload required to complete that reservation.

The registry is `App\\Services\\HotelSuppliers\\HotelSupplierRegistry`.

## Keep managed inventory separate

The legacy managed-hotel inventory workflow (including `hotel_twc`) is not an
external supplier. Its room availability checks, database row locks, capacity
validation and reservation writes must remain in the dedicated managed
inventory workflow. Do not register managed inventory in this registry or
route its bookings through an external supplier adapter.

Manual hotel catalogue handling also remains distinct from external provider
adapters. This scaffold does not change hotel quote generation, booking
creation, payments or reservation behavior.

No external hotel supplier is enabled by default.