# External hotel supplier adapters

This directory is the extension point for external hotel-provider APIs.

For each external provider:

1. Add a class implementing `App\Contracts\HotelSupplier`.
2. Implement `details(array $criteria): array` and `book(array $bookingData): array`.
3. `details()` must return a normalized array with `hotel` and `rooms` keys. Each room contains an `id`, `name` and `options` array. Each option contains its native `id`, total-stay `price`, `currency` and original `booking_data` array. The hotel object should include `id`, `name`, `city`, `country`, `address`, `stars`, `phone`, `email`, `website`, `image` and `location_cords` when supplied by the provider.
4. Put provider-specific HTTP calls, authentication, timeouts and response mapping in that adapter.
5. Register the adapter in `config/hotel_suppliers.php`; keep it disabled until credentials and integration tests are ready.
6. Store provider credentials in environment variables, never in source control.

Preserve the provider's native hotel, room, rate and offer identifiers, together
with the original booking payload in the quote snapshot. The booking adapter
must submit the provider-specific payload required to complete that reservation.

The registry is `App\Services\HotelSuppliers\HotelSupplierRegistry`.

## Keep managed inventory separate

The legacy managed-hotel inventory workflow (including `hotel_twc`) is not an
external supplier. Its room availability checks, database row locks, capacity
validation and reservation writes must remain in the dedicated managed
inventory workflow. Do not register managed inventory in this registry or
route its bookings through an external supplier adapter.

Manual hotel catalogue handling also remains distinct from external provider
adapters. The authenticated `POST /quotes/hotels` endpoint asks the configured
adapter for fresh hotel details, selects the requested native room/rate IDs,
converts the supplier's total-stay price into the requested platform currency,
applies the configured hotel markup and issues a customer-bound encrypted quote.
At booking creation the quote is revalidated by fetching the offer again and
comparing its price, room/rate identifiers and supplier booking payload.

The `book()` contract is an extension point only: this milestone does not yet
submit provider bookings or change the payment lifecycle. That requires a
separate supplier-booking/payment orchestration milestone.

No external hotel supplier is enabled by default.