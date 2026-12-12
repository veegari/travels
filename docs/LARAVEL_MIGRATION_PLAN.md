# Laravel Migration Plan

## Objective

Convert the existing standalone PHPTravel application into a Laravel application while preserving its current customer experience, booking workflows, administration features, APIs, database records, payment providers, supplier integrations, and uploaded media.

This is a migration, not a redesign. The existing application remains the behavioral reference until each replacement feature has been verified.

## Repository baseline

- Repository: `veegari/travels`
- Migration branch: `laravel-migration`
- Baseline: `laravel-cloud-deployment-fixes`
- The existing deployment-fixes branch and PR #1 are not modified by this migration.
- The legacy application is a custom PHP application with a regex-based router, Medoo database access, PHP templates, PHP sessions, separate admin pages, and a separate API router.
- Composer currently includes Medoo and integrations such as Stripe, Pusher, TwitterOAuth, PHPMailer, and Guzzle; it does not currently include the Laravel framework.
- The repository contains substantial legacy code, static assets, installer/migration SQL, and SQL backup files.

## Non-negotiable safeguards

1. Do not modify `master` or merge any pull request without explicit approval.
2. Do not point the live deployment at an incomplete Laravel application.
3. Do not run destructive schema changes against the existing production database.
4. Preserve existing table names, columns, IDs, relationships, and data during the initial migration.
5. Preserve existing URLs where practical; where routes must change, provide explicit compatibility redirects.
6. Preserve payment callbacks, supplier callbacks, API contracts, authentication behavior, and booking/payment state transitions.
7. Keep credentials and customer data out of source control, logs, test fixtures, and migration documentation.
8. Do not delete legacy code until its Laravel replacement has been tested and accepted.
9. Keep the existing frontend design and assets unless a change is necessary for compatibility.

## Initial architecture inventory

### Customer-facing application
- Home page and global layout
- Hotels: search, details, room selection, booking, invoice
- Flights: search, traveller details, booking, invoice
- Tours: search, details, booking, invoice
- Cars: search, details, booking, invoice
- Properties and vacation rentals
- Visa application workflow
- Blogs and CMS pages
- Customer accounts, profile, bookings, wallet, and reports

### Administration
- Separate `admin/` application with its own configuration, session/authentication checks, page controllers, forms, and assets.
- Administrative modules include settings, users/roles, bookings, transactions, locations, currencies, languages/translations, CMS/blogs, flights, hotels, tours, cars, properties, vacation rentals, and reports.

### APIs and integrations
- Separate `api/` router and route modules for app/global, blogs, cars, flights, hotels, properties, settings, tours, users, and vacation rentals.
- Payment gateway handlers include bank transfer, PayPal, Stripe, wallet balance, and additional regional/provider gateways.
- Supplier and external-service integrations must be inventoried individually before porting.

### Persistence and runtime
- MySQL/MariaDB schema and historical SQL migrations are present in the repository.
- The legacy application uses Medoo and direct table queries.
- The legacy application uses PHP sessions and custom caching/configuration.
- Existing uploads, assets, language files, and static routes need explicit treatment in the Laravel filesystem and web server configuration.

## Migration architecture

Use Laravel's standard application structure and services:

- Laravel routing and middleware for web/API endpoints.
- Controllers and service classes for application workflows.
- Blade views for server-rendered pages.
- Laravel database connection and Query Builder first; introduce Eloquent models where relationships and domain behavior are understood.
- Laravel validation, authentication, sessions, cache, mail, logging, and filesystem.
- Dedicated service classes for payment gateways and travel suppliers.
- Queue jobs only where the existing workflow can safely tolerate asynchronous processing.
- Compatibility routes for legacy URLs and callbacks.

Do not mechanically translate every legacy SQL query into an Eloquent model. Preserve behavior first, then refactor safely.

## Phases and acceptance gates

### Phase 0 — Audit and baseline
- Inventory every public URL, API endpoint, admin module, scheduled task, callback, and integration.
- Map database tables and identify sensitive/transactional tables.
- Identify uploads, writable directories, and generated files.
- Capture current behavior and response contracts.
- Establish a test database and repeatable test fixtures without production personal data.

**Gate:** Feature inventory, route map, schema map, and integration inventory reviewed before replacing the entry point.

### Phase 1 — Laravel foundation
- Add a supported Laravel version compatible with the hosting PHP runtime.
- Establish Laravel bootstrap, configuration, logging, error handling, health endpoint, and database connection using Laravel Cloud's injected `DATABASE_URL`.
- Add automated smoke tests.
- Keep legacy code intact and isolated while the new application is brought up.

**Gate:** Laravel boots on a test deployment, reads configuration safely, connects to a non-production/test database, and passes smoke tests.

### Phase 2 — Shared platform services
- Implement session/authentication compatibility, user identity mapping, permissions, currency/language settings, settings cache, mail, uploads, and common layout.
- Preserve password verification and existing session/security semantics; do not invalidate existing accounts without a migration plan.

**Gate:** Existing users can authenticate in a controlled test environment and shared services return equivalent results.

### Phase 3 — Customer booking modules
Migrate one module at a time: hotels, flights, tours, cars, properties, vacation rentals, visa, accounts/wallet, blogs/CMS. Each module includes search, details, availability/pricing, booking, payment, confirmation, invoice, and cancellation/refund paths where supported.

**Gate:** Module-level tests and end-to-end booking tests pass before switching that module's traffic.

### Phase 4 — Administration and APIs
- Migrate admin authentication, roles/permissions, CRUD operations, reports, and settings.
- Migrate API endpoints while preserving request/response formats and authentication.
- Keep old endpoints available until client compatibility is verified.

**Gate:** Admin permissions, critical CRUD workflows, and API contract tests pass.

### Phase 5 — Integrations and production cutover
- Verify every payment gateway and supplier callback in sandbox/test mode.
- Verify idempotency and duplicate-callback handling.
- Verify email, queue, cache, storage, and scheduled tasks.
- Run database compatibility checks and a rollback rehearsal.
- Cut over only after acceptance and explicit approval.

**Gate:** No destructive database changes, verified backup/restore, tested rollback, and explicit production cutover approval.

## Immediate audit questions

The next audit pass must establish:
- Exact route definitions and URL patterns in the main router and API router.
- Admin page/action inventory and access-control rules.
- Database tables, foreign keys, indexes, and data volumes.
- Booking lifecycle and payment status transitions.
- Supplier API credentials/configuration locations without exposing their values.
- Upload locations and whether any user uploads currently live only on the application filesystem.
- Whether cron jobs, webhooks, or external clients call standalone PHP files directly.

## Current status

- [x] Created isolated `laravel-migration` branch from `laravel-cloud-deployment-fixes`.
- [x] Identified the legacy router, Medoo persistence, customer controllers/views, separate admin app, and separate API app.
- [x] Initial route and schema audit: 67 customer routes, 60 API routes, 61 install-schema tables, and a separate admin subsystem.
- [x] Create isolated Laravel 13 foundation under `laravel/` so the legacy root application remains intact.
- [x] Add `/up` and `/api/health` smoke-test coverage and GitHub Actions CI.
- [ ] Complete admin permission, booking lifecycle, integration, and storage inventory.
- [x] Add a legacy users Eloquent model and one-time MD5-to-Laravel password upgrade provider, with tests for successful/failed/inactive and modern-hash logins.
- [x] Add a read-only Artisan schema audit command to compare the actual MySQL schema with the historical install schema without reading or changing application records.
- [x] Move legacy OAuth/GeoIP and supplier fallback credentials out of tracked PHP source into environment-variable references; rotate exposed values separately.
- [ ] Verify current CI after the latest config hardening changes, including lint of the touched legacy config files.
- [x] Build the customer-facing account screens using a shared responsive PHPTravel/Umepata-style layout for sign-in, signup, activation, password recovery, dashboard, profile, bookings, and wallet.
- [x] Complete customer account flows: registration, activation, resend activation, login/logout, password reset, profile updates, dashboard totals, customer-scoped booking list, and wallet balance view.
- [x] Add feature tests for customer registration, activation, legacy MD5 login upgrade, inactive-account rejection, password reset, profile update, and protected dashboard.
- [ ] Verify customer account flows against a staging database copy and confirm the live users/countries/booking table schemas before deployment.
- [ ] Configure and verify production mail and optional reCAPTCHA credentials; the migration branch contains no production secrets.
- [ ] Run the additive password_reset_tokens migration only after read-only schema comparison and explicit approval.

No production deployment, database mutation, or pull request merge is part of this initial phase.
