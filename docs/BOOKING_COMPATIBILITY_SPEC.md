# Booking System Compatibility Specification

**Repository:** veegari/travels  
**Implementation branch:** laravel-migration  
**Legacy schema authority:** install/database.sql (user-confirmed current schema; August 2024 export date does not make it obsolete)

## 1. Compatibility boundary

The four existing booking tables remain the source of truth and must retain their names, existing identifiers, references, status values, historical payloads and transaction relationships:

- flights_bookings
- hotels_bookings
- tours_bookings
- cars_bookings
- transactions (shared financial ledger/history)

Do not replace them with a generic bookings table. Laravel may provide a common application interface over module-specific Eloquent models/services. Existing records must remain readable and invoiceable without rewriting legacy JSON or supplier payloads. No production migrations or data transformations are authorized by this specification.

## 2. Legacy booking data and module distinctions

| Module | Important stored data / behavior | Compatibility requirements |
|---|---|---|
| Flights | Passenger data in guest; itinerary/routes; supplier request/response in booking_data / booking_response; PNR; checkin/checkout; flight-specific payment_date representation | Preserve passenger and itinerary payloads, PNR and supplier response fields; protect passport/DOB data. |
| Hotels | Guest and room_data; supplier data in booking_data; managed inventory with availability/capacity checks and room locking; checkin/checkout | Preserve room and supplier payloads; maintain atomic inventory checks; introduce an expiry strategy for unpaid holds without silently changing old rows. |
| Tours | Tour/date/guest/supplier payload; amount_paid and actual_price; payment_date is date; payment_status includes disputed | Preserve the extra financial fields and disputed status; correct paid-amount handling in new workflows. |
| Cars | Vehicle/rental/guest/supplier payload; amount_paid and actual_price; payment_date is date; payment_status includes disputed | Preserve the extra financial fields and disputed status; correct paid-amount handling in new workflows. |

Existing booking statuses include pending, confirmed and cancelled. Payment status values differ slightly by module: paid, unpaid and refunded are common; disputed is present for tours/cars. Do not force new internal states into legacy enums. Use additive workflow/payment records for richer states.

## 3. Customer booking flow

The legacy customer flow is:

1. Search and select an offer.
2. Collect module-specific guest/passenger/room/rental data.
3. Create a pending, unpaid row in the relevant module booking table.
4. Display an invoice using the booking reference.
5. Initiate payment through the selected gateway.
6. On legacy success, call the module-specific booking_update API.
7. For flights/hotels, supplier booking/finalization may follow the payment update; cancellation request is a separate operation.

Laravel must derive customer ownership from the authenticated user, not a submitted user_id. Invoice and booking access must be scoped to the owner or an explicitly authorized staff member. Keep legacy booking references valid. Generate collision-resistant references for new bookings.

## 4. Gateway inventory and observed behavior

| Handler | Legacy implementation | Laravel treatment |
|---|---|---|
| amazon.php | PayFort payment page request with SHA-256 signature and return route; session key is also written to shared session_logs.json | Implement only after confirming current PayFort/issuer requirements; use per-attempt state and verify signed server notification/API status. |
| bank_transfer.php | Displays configured bank instructions; no automated settlement in handler | Model as awaiting manual reconciliation; staff action must record evidence, actor and audit event. |
| cashcall.php | Prepares currency conversion and includes generic payment view; no complete verification visible | Treat as unverified/incomplete until provider contract and actual payment flow are confirmed. |
| duffel.php | Creates Duffel Payment Intent; browser component; calls external checkpayment endpoint before success redirect | Verify Payment Intent server-side using credentials stored server-side; never trust browser status alone. |
| paypal.php | Browser SDK creates/captures order; redirects with returned transaction ID | Server-side order capture/status verification and webhook/event idempotency required. |
| stripe.php | Creates Checkout Session; redirects via Stripe.js; success URL includes placeholder transaction ID 000 | Use signed Stripe webhook and/or server-side Checkout Session retrieval; never mark paid from redirect. |
| ucb.php | Entire implementation commented out | Disabled until a complete supported integration is supplied. |
| wallet_balance.php | Checks logged-in user balance/currency, calls wallet_booking API, redirects on success | Treat as internal ledger debit; lock/check balance and write debit + booking payment atomically. |
| workdpay.php / worldpay.php | Both register payment/worldpay; both use test endpoint; one has hardcoded installation ID | Resolve duplicate route; rebuild only after confirming production credentials and Worldpay integration contract. |

The gateway handlers are loaded dynamically by root index.php by scanning App/Controllers/Gateways. The router registers routes by HTTP method and path, so duplicate registrations for payment/worldpay can overwrite one another based on include order.

The common legacy PaymentController success route accepts a base64 payload and query-string transaction/gateway values, then calls module booking_update. Its booking-key comparison is incorrect (compares against the boolean result of !empty()), and the flow does not establish robust gateway verification. The browser redirect is therefore not a trustworthy payment authority.

Gateway configuration is stored in payment_gateways (c1-c4, currency, dev_mode, status, note). Legacy admin pages expose c1-c4 as ordinary text inputs. Laravel must keep secrets server-side, redact them in UI/logs and allow controlled rotation.

## 5. Administrator booking operations

Legacy admin/bookings.php:
- Reads all rows from hotels_bookings, flights_bookings, tours_bookings and cars_bookings, merges them and sorts by booking_date.
- Filters by reference, module_type, booking_status, payment_status and date.
- Shows guest name/email, supplier/module, date, statuses and marked-up price.
- Links to module invoice/detail.
- Has a flight-only PRN generation action when PNR is the literal "Your booking on Hold".

Legacy admin/booking_update.php:
- Reads the module and reference from query parameters.
- Directly updates booking_status and payment_status.
- Offers pending/confirmed/cancelled and paid/unpaid/refunded options.
- Does not reconcile the transactions ledger, verify a payment, issue a refund, or invoke supplier cancellation.

Legacy admin/transactions.php uses Xcrud over transactions, with role-based row scoping and some edit/delete controls. Gateway settings are maintained separately in payment_gateways pages.

Laravel admin must provide:
- A unified cross-module search/list view while retaining module-specific detail pages/models.
- Explicit policies/permissions for view, edit, manual status override, payment reconciliation, cancellation and refund.
- POST-only validated actions, CSRF protection and audit logging.
- No manual "paid" status mutation without a verified gateway settlement or an explicitly authorized reconciliation record.
- Separate booking status from payment status and supplier fulfillment status.
- Staff-visible transaction history and immutable audit trail for financial/status changes.
- No supplier/customer PII leakage in list screens beyond the minimum required.

## 6. Required Laravel architecture

Use Laravel 13 with module-specific Eloquent models mapping the legacy tables. Keep table names and legacy column types; do not assume conventional timestamps or IDs. Introduce a common BookingContract/interface and module-specific actions/services rather than a new universal bookings table.

Recommended components:
- Form Requests for search, booking creation, payment initiation and staff actions.
- Policies/Gates for customer ownership and staff capabilities.
- Booking actions/services per module (flight, hotel, tour, car).
- PaymentAttempt and PaymentWebhookEvent additive tables (proposed only; migration requires review/approval).
- Gateway adapter interface with provider-specific implementations.
- Payment verification service that validates provider identity, signature, amount, currency, booking reference and final settlement state.
- Idempotent webhook/event processing with unique provider event/transaction identifiers.
- DB transactions/row locks for wallet debits and managed hotel inventory.
- Queued jobs for supplier booking/cancellation and retryable external calls, with explicit supplier outcome tracking.
- Events/audit records for payment verified, supplier booking requested/confirmed/failed, cancellation requested/accepted/rejected, refund initiated/completed/failed.
- Livewire 4 + Tailwind/Flux UI for new interactive booking/admin experiences where useful; retain existing customer account UI until there is a clear reason to migrate it.

## 7. State and financial invariants

1. A browser return URL alone never changes a booking to paid.
2. A payment is accepted only after trusted provider verification or documented manual reconciliation.
3. Payment amount and currency are taken from the server-side booking/attempt, not mutable client payloads.
4. A provider callback/event is processed idempotently; duplicate callbacks do not create duplicate transactions.
5. The transactions table remains compatible with historical records. New financial events must not overwrite historical transaction rows.
6. Booking payment confirmation and supplier fulfillment are distinct. A paid booking with supplier failure remains paid and enters an explicit fulfillment exception/recovery path; do not silently mark it confirmed.
7. Refund status is not inferred from booking cancellation. A refund is a separate verified financial operation.
8. Customer cancellation request, staff decision, supplier cancellation and refund are separate steps.
9. Wallet debit and its transaction record are atomic and cannot overdraw through concurrent requests.
10. Unpaid managed-hotel holds need an expiry/release policy for new bookings, without altering historical bookings.

## 8. Security and legacy hazards to retire

- Do not port the unauthenticated legacy API trust in posted user_id.
- Do not port invoice lookup by booking reference without ownership/staff authorization.
- Do not port the legacy GET-based booking status update.
- Do not port the payment success controller's flawed booking-key check or unverified query-string settlement.
- Do not port the legacy GET /reset route that truncates bookings, transactions and other tables.
- Do not expose raw gateway credentials in admin views, logs or exception output.
- Do not trust client-supplied module/table names; map a strict allowlist to module models.
- Protect guest/passport data and restrict it to authorized staff and the booking owner.

## 9. Known gaps / assumptions to validate before provider launch

- CashCall's complete payment flow is not visible in its handler.
- UCB is commented out.
- Worldpay has conflicting duplicate route registrations and test-mode endpoints.
- Amazon/PayFort provider-side callback/verification configuration must be checked before enabling.
- Duffel's external checkpayment endpoint is flight-specific and its server-side contract must be confirmed.
- Stripe webhook configuration and PayPal webhook configuration are not present in the inspected gateway handlers.
- Supplier cancellation/refund execution paths require separate supplier adapter audit before enabling automated cancellation/refunds.
- The checked-in SQL has only sparse foreign-key constraints; preserve legacy relationships and validate them in application code rather than adding blanket constraints.

## 10. Rollout constraints

All implementation work remains on laravel-migration. Do not merge to master, deploy, alter production schema, run production migrations, or inspect production booking/customer rows without explicit authorization. Build and test against isolated fixtures/schema copies. Any additive migrations must be reviewed before execution.


## 11. Verified legacy staff authorization mapping

The legacy administrator login authenticates against the shared `users` table and stores the user's `user_id` and `user_type` in its backend session. Administrator page permissions are resolved by matching `users.user_type` to `users_roles.type_name`, then decoding `users_roles.permissions`. The bookings page requires `bookings.page_access`; booking edits additionally require `bookings.edit`.

The Laravel migration now maps `users_roles` through `LegacyUserRole` and applies the same permission keys through `LegacyBookingPolicy`. Inactive users are denied. Customer access is separate: an active `Customer` can only see bookings whose `user_id` equals the authenticated user's legacy `user_id`. Staff permissions do not grant customer ownership, and customer identity does not grant staff privileges.

This is a compatibility mapping of the checked-in role model; administrator session/login migration remains a separate implementation milestone.


## 12. Laravel customer booking implementation status

The customer booking history now links to owner-scoped detail and invoice pages for flights, hotels, tours and cars. Lookups use an explicit module allowlist and the authenticated legacy user ID; a reference number alone is never sufficient. Invoice amounts are read from the legacy markup/currency fields, and the page displays payment status separately rather than treating an invoice as proof of settlement.

The first booking-creation foundation is also in place:

- Quote tokens are encrypted, bound to one module and one authenticated customer, expire within a bounded window, and can be claimed only once.
- Booking creation derives the authenticated user ID from the LegacyUser; client-supplied user IDs, amounts, supplier payloads and table names are not accepted as authoritative booking data.
- Module-specific record allowlists preserve the four legacy booking tables and their distinct fields.
- New records start as pending and unpaid. The creation path does not mark payment as received or call a supplier.
- New booking references use a date prefix plus a random suffix within the existing 17-character column.
- The legacy booking tables store telephone values in narrow numeric columns. An additive migration adds phone_e164 to hotels/tours/cars booking tables and widens phone_country_code to an unsigned small integer while retaining the legacy columns.

This is a persistence foundation, not yet an end-to-end booking launch. Trusted quote issuers must be connected to the Laravel search/quote flows for each module. The generic hotel path deliberately rejects managed-inventory quotes until its rack-rate recalculation, row locking, and capacity reservation are implemented in a dedicated atomic workflow. Flight and external hotel supplier booking calls must remain separate from unpaid booking creation and occur only after the payment-verification milestone.

The phone migration is committed but has not been run against any production database. Review and approve it before deployment.


## 13. Server-side tour and car quote milestone

Authenticated quote endpoints are available at POST /quotes/tours and POST /quotes/cars. They accept catalogue identifiers, travel date, party counts, pickup airport (cars), and currency; they do not accept a client price, markup, supplier payload, or booking owner.

The tour quote currently supports the legacy manual tours catalogue (supplier=tours). It re-reads the active tour, passenger limits and category flags, tour type, location, currency rates, and applicable B2C markup. The legacy detail calculation excludes infants from the price total; the quote keeps that calculation for compatibility while recording infant count separately. External tour suppliers such as Viator/Tiqets are not yet enabled through these Laravel quote endpoints; they require their own authenticated detail/availability adapters.

The car quote uses the active manual cars catalogue, requires the selected pickup airport to match the car's airport code, checks passenger capacity, converts from the car's stored currency to the requested active currency, and applies the configured B2C markup. The legacy cars flow did not have a separate supplier detail/availability API or rental-duration pricing in the inspected route; this quote therefore preserves its per-car catalogue price and search date/markup behavior rather than inventing rental-day charges.

Both quote types are encrypted, bound to the authenticated customer and module, expire, and are single-use. At booking submission, the server re-reads the catalogue and recalculates currency conversion and markup. A changed price, disabled item, changed passenger capacity, or unavailable currency invalidates the quote and requires a fresh quote. The quote endpoints are rate-limited and protected by the Laravel web authentication/CSRF middleware.

Currency conversion uses the checked-in active currency rates as amounts per unit of the default currency. This corrects a legacy variable-name bug in price_con/price_conn and the cars search route's use of the unconverted price for markup. Verify the configured rate convention with the business owner before rollout if rates have since been maintained differently.
