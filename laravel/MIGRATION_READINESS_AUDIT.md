# PHPTravel to Laravel migration readiness audit

**Audit branch:** `laravel-migration`  
**Audit date:** 12 December 2026  
**Scope:** legacy schema compatibility, booking creation and pricing, payment lifecycle, supplier fulfilment, cancellation/refunds, access control, frontend foundation and CI.

## Executive summary

The migration has a substantial backend foundation and the current Laravel 12 + Livewire 4 + Tailwind CSS 4 + Flux UI Free dependency and asset foundation is now in place. The latest GitHub Actions run completed successfully, including Composer validation/install, the Vite production build, 97 tests with 393 assertions, and PHP lint checks.

The branch is **not ready for production cutover**. There is no Laravel-specific Composer lockfile or npm lockfile, the full application screens have not yet been migrated to Livewire/Flux, no MySQL migration run has been completed against a production-equivalent database, supplier and payment credentials are not configured, and live end-to-end booking certification remains outstanding.

The user confirmed that `install/database.sql` and the current Laravel Cloud database schema are identical. The SQL dump is therefore the agreed schema baseline for this migration. No production database was changed or migrated.

## Current implementation status

### Framework and frontend foundation

- Laravel Framework target: `^12.0`; PHP: `^8.2`; Tinker: `^2.10`; PHPUnit: `^11.5`.
- Added `livewire/livewire ^4.0` and `livewire/flux ^2.0` (Flux UI Free).
- Added Vite configuration and Tailwind CSS 4 with the official Vite plugin.
- Added CSS and JavaScript entry points and wired Vite, Livewire and Flux directives into the customer and admin layouts.
- Tailwind Preflight is intentionally omitted initially so it does not globally reset the existing Bootstrap-based PHPTravel screens during the gradual UI migration.
- Existing Blade screens still use their current Bootstrap styling; full screen-by-screen conversion to Livewire and Flux remains future work.
- Node 22 build is part of CI and the latest Vite production build passed.

### Dependencies and reproducibility

- `laravel/composer.lock` is absent. CI currently resolves the latest compatible Composer graph during install rather than using pinned versions.
- `laravel/package-lock.json` is absent. CI currently runs `npm install`; it does not yet use a committed npm lockfile.
- The repository-root `composer.lock` belongs to the legacy root project and is not a lockfile for the Laravel application under `laravel/`.
- A lockfile must be generated using Composer/npm in a dependency-capable runtime and committed before deployment reproducibility can be certified. Do not fabricate lockfile contents.

### Database baseline and migrations

- The user confirmed the SQL dump and current Laravel Cloud database schema are identical; use `install/database.sql` as the baseline.
- Additive migrations currently cover password reset tokens, E.164 phone fields/contact widths, booking audit events and one-time booking quote claims.
- The contact-width migration preserves `cars_bookings.address` as `TEXT`; hotels and tours address fields are widened separately.
- The three booking-related schema migrations have not been run against Laravel Cloud or production.
- Current feature tests use SQLite in memory. MySQL-specific enum, column type, collation, index and locking behavior still needs a MySQL CI job based on the confirmed schema dump.

## Booking, payment and supplier safeguards already implemented

- Server-side quote generation and revalidation for flights, hotels, tours and cars; customer-supplied prices are not trusted.
- Database-backed single-use quote claims protect against replay across application instances.
- Booking creation preserves legacy booking records and uses the existing legacy schema.
- Payment verification precedes supplier submission. Stripe webhook signatures, PaymentIntent identity, amount and currency are checked.
- Supplier adapters are separated by module. Definitive supplier failures may be retried; unknown outcomes require reconciliation and are not automatically resubmitted.
- Customer and administrator booking views expose payment/supplier states without exposing raw provider errors to customers.
- Booking lifecycle audit events use an allowlist and avoid storing card data, credentials or full guest/provider payloads.
- Customer cancellation requests, admin resolution and Stripe refund handling are implemented with separate cancellation/refund states and amount/currency/reference checks.
- Legacy booking enum values remain `pending`, `confirmed`, and `cancelled`; supplier failures are stored in supplier-specific booking data rather than writing unsupported enum values.

## Outstanding production blockers

### P0 — Resolve before cutover

1. **MySQL migration certification:** add CI that imports the confirmed legacy schema dump into a MySQL service, runs the Laravel migrations, and exercises critical persistence paths. No production migration has been run.
2. **Dependency lockfiles:** generate and commit `laravel/composer.lock` and `laravel/package-lock.json`, then switch CI/deployment to locked installs.
3. **Live supplier integrations:** Hotelbeds remains disabled pending credentials/certificates. Flight, tour and car adapters are extension points until provider selection, credentials and live test bookings are completed.
4. **Payment gateway parity:** Stripe is the newly wired gateway path; the legacy application has additional payment methods whose migration/reconciliation is incomplete. Do not assume Stripe is the only production gateway.
5. **End-to-end certification:** current payment and supplier lifecycle tests use fake Stripe responses and fake supplier adapters. No live payment or supplier booking has been certified.

### P1 — Resolve before launch

- Complete the customer and administrator screen migration from Bootstrap Blade to Livewire 4 and Flux UI Free, preserving legacy workflows and access checks.
- Implement provider-specific cancellation APIs only after supplier terms and credentials are confirmed. Full refunds are Stripe-only; partial and non-Stripe refunds are not implemented.
- Replace administrator booking collection loading and in-memory pagination with database-side pagination/filtering before substantial booking volume.
- Add MySQL/MariaDB integration coverage for enums, migration rollback, indexes, transactions and locking.
- Review rollback safety: narrowing widened fields may truncate data saved after migration. Do not run rollback blindly.
- Confirm staging deployment configuration and secrets without committing credentials.

### P2 — Follow-up

- Configure email delivery and queued lifecycle notifications. Email setup was explicitly deferred.
- Add static analysis and formatting checks (PHPStan/Pint or agreed equivalents).
- Add browser-level tests for customer booking, payment return, cancellation and admin workflows.
- Complete operational dashboards and supplier reconciliation support for each enabled provider.

## Branch relationship

- `laravel-migration` is currently **482 commits ahead and 2 commits behind** `master`.
- The two master-only commits add and then remove the same test file; their net file change is empty. No cherry-pick is needed for those two commits based on the reviewed diffs.
- No branch merge was performed.

## Latest CI verification

Latest workflow run: [Laravel migration checks](https://github.com/veegari/travels/actions/runs/48984941317)

- Composer validation: passed.
- Composer dependency installation including Livewire and Flux: passed.
- npm dependency installation: passed.
- Vite/Tailwind production asset build: passed.
- PHPUnit: 97 tests, 393 assertions passed.
- PHP lint checks: passed.

Earlier commits in the same sequence produced expected test failures because the layouts began referencing the Vite manifest before the CI build step was added. The final workflow now builds assets before running the feature suite. The latest run is green.

## Operational safeguards

- No production deployment was performed.
- No production database was changed or migrated.
- Supplier credentials, client certificates and payment secrets were not added to the repository.
- Do not enable Hotelbeds or other supplier adapters until credentials, provider environment, test bookings and reconciliation procedures are verified.
- Email setup remains deferred.

## Recommended next sequence

1. Generate and commit Composer and npm lockfiles from a dependency-capable runtime.
2. Add MySQL CI using the confirmed legacy SQL schema, then validate all additive migrations and key booking/payment operations.
3. Continue migrating the customer account, booking and administrator screens to Livewire 4 and Flux UI Free in small tested milestones.
4. Complete gateway parity and supplier provider selection/credentials.
5. Finish database-side admin pagination, operational reconciliation and staging certification.
6. Plan a controlled production cutover only after the above checks are green.
