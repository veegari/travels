# Authentication, Administration and Booking Workflow Audit

Audit baseline: `laravel-cloud-deployment-fixes`, commit `51e3e3f03dacc7df42ff9792868727f3e71d6f7e`. This is a static code review, not a penetration test or production behavior verification.

## Administration inventory

- The admin subsystem contains 101 first-party PHP files outside bundled Xcrud and translation/cache implementation files.
- It has a separate login flow, session cookie state, page handlers, shared header/footer, custom mail handling, CRUD helpers, and a separate set of page-level access checks.
- Main admin areas include dashboard, users and roles, bookings, transactions, reports, payment gateways, email settings, currencies, locations, languages/translations, CMS/blogs, hotels, flights, tours, cars, properties, vacation rentals, visa-related booking data, logs, markups, modules, and settings.
- Admin pages commonly call `auth_check()`; the shared header resolves the logged-in user's role and reads JSON permissions from `users_roles.permissions`.
- Role permissions are represented as nested JSON keys by page and action, including `page_access`, `add`, `edit`, `delete`, and `view`.
- Admin-type users have special navigation/permission behavior in the legacy header. This distinction must be preserved or intentionally redesigned only after a role matrix is documented.

## Authentication and security compatibility findings

### Customer and admin passwords
- Customer signup and login in `api/routes/Users.php` use MD5 password digests.
- Admin login in `admin/login.php` also compares MD5 password digests.
- A Laravel migration must not simply replace the password column with newly hashed values or use Laravel's default hasher against existing values.
- Required migration approach: implement a temporary legacy-MD5 verification path; on a successful login, immediately re-hash the submitted password using Laravel's configured secure hasher and update the existing password field. Retain the existing user IDs and account rows. Remove legacy verification only after the remaining MD5 population is measured and handled.
- Password reset and signup flows must be updated to write Laravel hashes once migrated. Never export plaintext passwords or attempt to reverse existing MD5 values.

### Admin sessions and permissions
- Legacy admin login stores a base64-encoded JSON session payload named `phptravels_backend_user`.
- The payload contains user identity, user type, status, name, and language fields.
- The existing `auth_check()` primarily checks the presence of a login flag in the decoded session. Its commented-out database identity revalidation is not active in the reviewed code.
- The shared admin header retrieves the user's role from `users_roles` and decodes the JSON permission map.
- Laravel migration must use server-side session storage and middleware/policies/gates, not trust a client-provided or merely base64-encoded role payload. Revalidate user status and role permissions from the database.
- Build and test an explicit page/action permission matrix before moving any admin route.

### API authentication
- `api/config.php` defines `AUTH_CHECK()`, but the API-key checks in the function are commented out in the reviewed source.
- Do not assume the current API is protected by the apparent API-key helper. Inventory each endpoint's actual authentication and authorization separately.
- Preserve mobile/external client contracts where required, but introduce endpoint-specific authentication, authorization, throttling, and request validation as part of the Laravel migration. Any breaking API-key change requires a client compatibility plan.

### CSRF
- The admin uses a session form token for POST requests.
- Laravel's CSRF middleware should protect browser form routes. API routes must use the appropriate stateless authentication and CSRF strategy, not blanket CSRF exemptions.

## Booking and payment lifecycle observations

- Booking data is stored in separate module tables: `hotels_bookings`, `flights_bookings`, `tours_bookings`, `cars_bookings`, `vacation_rental_bookings`, and `visa_bookings`.
- Booking records contain status/payment status, supplier, gateway, transaction ID, reference number, and serialized request/response/user/guest data fields, with variations by module.
- Typical states include pending/confirmed/cancelled and unpaid/paid/refunded. Do not assume every table uses identical ENUM definitions or transitions.
- Payment success handling in the web application calls module-specific booking-update APIs and then redirects to the invoice.
- Hotel and flight booking-update endpoints call external suppliers, update booking records, and insert transaction rows. These are critical side-effecting operations.
- Hotel availability includes managed inventory logic and a StayingAPI availability path. This is not interchangeable with a simple room quantity check.
- Cancellation endpoints commonly mark a cancellation request and invoke hooks; a request is not necessarily the same as a supplier-confirmed cancellation or refund.

## Critical correctness and security requirements for Laravel implementation

1. Never accept a browser/client-supplied `payment_status=paid` as proof of payment. Confirm gateway signatures/status server-to-server and bind the callback to the correct booking, amount, currency, and gateway transaction.
2. Make gateway callbacks idempotent. Duplicate callbacks must not create duplicate transactions or supplier reservations.
3. Use database transactions and row locking where appropriate for booking state transitions and managed room inventory, while avoiding a long DB transaction around a slow external supplier call.
4. Separate payment authorization/capture, supplier confirmation, booking confirmation, and refund/cancellation states; model actual provider behavior rather than flattening them into a single status.
5. Validate all API inputs and authorize access to each booking by user, role, or trusted provider credentials.
6. Preserve API request/response formats and legacy booking references during staged cutover.
7. Record audit events for privileged status changes and financial operations.
8. Never log access tokens, payment credentials, personal traveller payloads, or full supplier credentials.

## Credential handling changes on migration branch

- The tracked legacy `credentials.php` contained non-placeholder OAuth, GeoIP, and API credential values.
- On `laravel-migration`, `credentials.php` has been changed to read the legacy-compatible credential names from environment variables and to define the old constant aliases without embedding secret values.
- `.env.example` now documents the required environment variable names using blank values/placeholders only.
- This source cleanup does not erase credentials from earlier Git commits or other branches. Rotate any credential that was active or exposed in repository history, including OAuth/API keys, and configure replacement values in the deployment's secret/environment settings.
- The previously tracked root `.env` was also removed from `laravel-migration`; this does not erase its Git history.

## Migration acceptance tests to create

- Existing customer login with an MD5 hash; successful login upgrades that row to a Laravel hash.
- Existing admin login and role permissions for admin, full-access staff, and restricted staff.
- Disabled/suspended user cannot authenticate even with an old session.
- Each admin route enforces its required page/action permission on the server, not only by hiding navigation.
- API endpoint auth and booking ownership tests.
- Payment callback signature, amount/currency/reference validation, duplicate callback/idempotency tests.
- Booking update supplier success, supplier failure, timeout, retry, duplicate request, and cancellation paths.
- Hotel managed inventory concurrency and StayingAPI availability contract tests.
- Existing account IDs, booking references, transactions, and serialized booking payloads remain readable after cutover.


## Follow-up credential audit

- The legacy supplier fallback file `api/routes/creds.php` also contained embedded fallback values for multiple travel suppliers. On `laravel-migration`, it now reads provider values from environment variables only when the database-configured module values are empty.
- The required supplier environment variable names are listed in the root and Laravel `.env.example` files. Replacement secrets must be supplied through Laravel Cloud Secrets / Environment Variables before enabling those fallbacks.
- This cleanup does not remove the old values from Git history or other branches. Rotate any provider credentials that were active or exposed.
- A separate 4.3 MB SQL backup named `patikana_backup.sql` is tracked in the repository. Its contents have not been inspected in this audit because it may contain personal data, account records, or integration secrets. Treat it as sensitive, do not use it as a CI fixture, and move it to controlled backup storage after confirming its purpose and retention requirements.


## Role-schema discrepancy requiring production verification

- The legacy admin header appears to query `users_roles` using the logged-in `user_id`.
- However, the checked-in installation schema defines `users_roles` with only `id`, `type_name`, and JSON `permissions`; it has no `user_id` column.
- The legacy `users` table contains `user_type`, which may be intended to match `users_roles.type_name`, but this must not be assumed.
- This is a material mismatch between the code and checked-in schema. Before implementing admin authorization, compare the actual production schema (read-only) with the installation schema and determine the real role lookup rule. Do not run a migration or alter the live table to resolve it during this phase.

## Implemented on `laravel-migration`

- Added `App\\Models\\LegacyUser` mapped to the existing `users` table, with the legacy primary key and no automatic timestamp writes.
- Added a custom Laravel Eloquent user provider. It accepts a valid legacy MD5 password once, upgrades the same database row to Laravel's configured password hash, and continues to validate modern hashes.
- Registered the provider in Laravel's authentication configuration.
- Added automated tests for valid legacy upgrade, invalid password rejection, inactive account rejection, modern password hashes, and the Laravel session login flow.
- GitHub Actions CI completed successfully for the auth compatibility changes and the environment-only credential fallback changes. The workflow also lints the touched legacy configuration files.
- These tests use an isolated in-memory SQLite schema. They do not connect to or mutate the production database.
