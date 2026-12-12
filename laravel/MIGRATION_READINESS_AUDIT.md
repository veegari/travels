# PHPTravel to Laravel migration readiness audit

**Audit branch:** `laravel-migration`  
**Audit date:** 12 December 2026  
**Scope:** legacy schema compatibility, booking creation and pricing, payment lifecycle, supplier fulfilment, cancellation/refunds, access control, CI and migration readiness.

## Executive summary

The migration has a useful working foundation and its automated SQLite feature suite is green, but it is **not ready for production cutover**. External supplier credentials and gateway configuration are absent, the frontend stack has not been installed, the configured Laravel major version differs from the previously selected target, and no live MySQL schema comparison has been performed.

This audit compared the Laravel models/services with the repository's `install/database.sql` legacy schema dump. That dump is dated August 2024; it is not proof that the current production database has identical columns or enum definitions. The production schema must be inspected read-only before any migration is approved.

## Corrections made during this audit

### Critical schema and payment corrections

1. **Legacy booking status enums:** all four legacy booking tables use `pending`, `confirmed`, and `cancelled` for `booking_status`. Supplier rejection is now recorded in `booking_data.supplier_booking_status=failed`, while the legacy booking column remains `pending`. Admin filters now use values supported by the legacy enums.
2. **Legacy contact and hotel field widths:** the old schema has narrow `phone`, `email`, `address`, `country`, `hotel_id`, `hotel_phone`, `hotel_email`, `hotel_website`, `hotel_name`, and `room_data` columns. The existing additive booking-fields migration was expanded to widen these fields and retain the full international number in `phone_e164`. Booking creation now stores the national number in `phone`.
3. **Stripe refund integrity:** a refund webhook now has to match the booking's PaymentIntent, full expected amount, currency and known refund ID before it can mark the booking refunded. Partial or mismatched refund events are rejected.
4. **Stripe currency minor units:** refund conversion now follows the checkout currency treatment for special currencies including ISK and UGX.
5. **PaymentIntent integrity:** a paid Checkout Session without a real Stripe PaymentIntent is rejected rather than storing a Checkout Session ID as the payment transaction ID.
6. **Missing Stripe credentials:** refund requests now fail before changing the booking's refund state if Stripe is not configured.
7. **Quote replay protection:** quote claims now use a database table with a unique token hash rather than the default local file cache. This is safe across multiple application instances once the new migration is applied.
8. **Cancellation request idempotency:** unresolved cancellation requests cannot be silently overwritten by a repeat customer request.
9. **CI environment warnings:** CI now creates a local `.env` from the example before tests. This removes PHPUnit warnings caused by the missing file; it does not add production credentials.

## Current automated verification

The Laravel migration workflow runs Composer validation, installs dependencies, executes PHPUnit feature tests and lints selected PHP files. It uses SQLite in-memory for the test suite.

A green SQLite suite does **not** prove MySQL enum, column-width, collation, locking, index, or migration behavior. The latest run at audit time passed 97 tests and 393 assertions; a fresh run is required after the migration correction.

## Outstanding production blockers

### P0 — Resolve before cutover

- **Live MySQL schema verification is outstanding.** Compare the current production schema with the legacy dump and every new migration. The three new schema migrations in this branch have not been run against Laravel Cloud or production.
- **Framework target mismatch.** `composer.json` currently requires Laravel `^13.17` and PHP `^8.4`. The previously selected UI target was Laravel 12, Livewire 4, Tailwind CSS 4 and Flux UI Free. This needs an explicit version decision before frontend dependencies are installed; this audit did not silently downgrade the framework.
- **Supplier fulfilment is not live.** Hotelbeds is disabled and its credentials/certificates are absent. Flights, tours and cars have adapter extension points, not live provider integrations. No real supplier booking or cancellation has been certified.
- **Payment configuration is incomplete.** Stripe is the only newly wired gateway path. The legacy application contains additional payment methods; their migration and reconciliation are not complete. Stripe credentials and webhook configuration are also not supplied.
- **No production-like end-to-end test has been run.** The current complete booking flow tests use fake supplier adapters and fake Stripe responses.

### P1 — Resolve before launch

- **Legacy gateway parity:** map each enabled legacy gateway and its payment/refund behavior. Do not assume Stripe is the production gateway.
- **Supplier cancellation and refund policy:** cancellations are manually verified by staff; there is no live provider cancellation API yet. Full refunds are Stripe-only. Partial refunds and non-Stripe refunds are not implemented.
- **Admin booking pagination:** the repository currently loads matching bookings from all four legacy tables into a collection and paginates in PHP. Replace with database-level pagination/filtering before substantial booking volume.
- **Migration rollback review:** rollback of widened hotel/tour contact fields can truncate newly saved values. Do not run rollback blindly. The migration was also corrected during this audit to preserve the legacy `cars_bookings.address` `TEXT` type in both directions; converting it to `VARCHAR(500)` or rolling it back to `VARCHAR(250)` could have truncated existing or newly saved addresses.
- **Schema-based integration tests:** add a MySQL/MariaDB CI job using a sanitized schema fixture derived from the actual live database, then run migrations and critical booking/payment flows against it.
- **Dependency reproducibility:** `laravel/composer.lock` is still absent. The Laravel 12 dependency change passes CI, but Composer explicitly reports that it is resolving latest compatible dependencies rather than installing a pinned graph. Generate and commit `composer.lock`, then use locked installs for CI and deployment.

### P2 — Follow-up work

- Configure email delivery and move lifecycle notifications to a queued, observable delivery path. Email configuration was intentionally deferred.
- Add static analysis and consistent formatting checks (PHPStan/Pint or agreed equivalents).
- Add frontend build checks once the agreed Livewire/Tailwind/Flux stack is installed.
- Review the Git branch relationship before merging: `laravel-migration` is ahead of `master` and also missing two master-only commits. No merge was performed during this audit.
- The latest verified run before the migration-width correction passed 97 tests and 393 assertions without PHPUnit warnings. GitHub Actions still reports a Node.js `punycode` deprecation from the runner/toolchain; it is separate from the PHP test suite.

## Operational safeguards

- No production deployment was performed.
- No production database was read or changed during this audit.
- The new schema migrations are committed but have **not** been run against Laravel Cloud or production.
- Supplier credentials, client certificates and payment secrets were not added to the repository.
- Do not enable Hotelbeds or other supplier adapters until credentials, API environment, provider terms, test bookings and reconciliation procedures are verified.

## Recommended next sequence

1. Confirm Laravel 12 versus Laravel 13 before frontend implementation.
2. Obtain a read-only schema snapshot of the current Laravel Cloud database and compare it with these model/migration assumptions.
3. Add MySQL/MariaDB CI coverage and migration tests.
4. Complete gateway parity and supplier provider selection/credentials.
5. Replace in-memory admin pagination and finish observability/reconciliation.
6. Only then plan a controlled staging deployment and production cutover.


## Audit follow-up correction

The legacy SQL dump confirms that `cars_bookings.address` is a `TEXT` column, whereas the hotels and tours booking tables use `VARCHAR(250)`. The contact-width migration now widens only the hotel and tour address fields and preserves `TEXT` for cars. Its rollback restores each table's original address and email widths instead of applying the hotel/tour widths to cars. This avoids an accidental narrowing of the cars address column.

The current migration branch is **476 commits ahead and 2 commits behind** `master` (diverged). The two master-only commits have not been merged or cherry-picked; review their file-level changes before integrating branches.

The agreed application stack still needs to be reconciled: the project discussion selected Laravel 12 with Livewire 4, Tailwind CSS 4 and Flux UI Free, while this branch's Composer manifest requires Laravel 13.17 and PHP 8.4. The branch currently has no `composer.lock` or `package.json`; do not treat dependency resolution or the frontend stack as release-ready.


## Laravel 12 alignment follow-up

The Composer manifest now targets PHP `^8.2`, Laravel Framework `^12.0`, Tinker `^2.10`, and PHPUnit `^11.5`. GitHub Actions completed successfully after this change: 97 tests and 393 assertions passed. CI still reports the missing-lockfile notice and Node.js toolchain deprecation warnings. The lockfile and frontend stack are not yet complete.
