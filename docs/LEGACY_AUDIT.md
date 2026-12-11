# Legacy Application Audit — Initial Findings

Audit source: `laravel-cloud-deployment-fixes` at baseline commit `51e3e3f03dacc7df42ff9792868727f3e71d6f7e`.

This is an initial static repository audit. It does not yet prove runtime behavior, identify every dynamically generated URL, or validate live database contents.

## Application size and structure

- Approximately 4,161 Git tree entries were present at the audited commit, including third-party dependencies and static assets.
- 15 first-party customer/application controller files were identified.
- 67 customer-facing route declarations were identified across those controllers.
- 12 API route files were identified, containing 60 route declarations.
- The admin application contains approximately 100 first-party PHP files and is a separate legacy subsystem.
- The project has extensive customer views, admin views/assets, language files, uploads, and supplier/payment gateway handlers.

## Customer-facing route families

| Area | Legacy route examples / behavior |
|---|---|
| Home and global | `/`, visitor details, theme assets, sitemap, supplier route |
| Accounts | signup, activation, login, social login, dashboard, bookings, wallet, profile, reports, logout |
| Hotels | listing, hotel details, invoice, booking, booking submission, child ages |
| Flights | listing/search, invoice, booking, airport/region lookup |
| Tours | listing, details, invoice, booking |
| Cars | listing/search, invoice, booking |
| Properties | listing and property details |
| Vacation rentals | listing, details, booking |
| Visa | application form and submission |
| Content | blogs, blog details, CMS pages |
| Payments | payment initiation and success callback |

The legacy router uses regular-expression route patterns, so the final route map must be verified against the actual router dispatch behavior and URL generation before route replacement.

## API route families

The API has 60 statically declared routes across these modules:

- App/global content and location lookup
- Blogs
- Cars search, booking, invoice, update, cancellation
- Flights search, booking, invoice, update, cancellation
- Hotels search, details, booking, invoice, update, cancellation, and StayingAPI availability
- Properties search and details
- Settings, modules, payment gateway settings, currencies
- Tours search, details, booking, invoice, update, cancellation
- User signup, activation, login, password reset, profile, wallet, bookings, deletion
- Vacation rental search, details, booking

The migration must preserve HTTP methods, paths, payload formats, authentication/API-key expectations, response envelopes, and callback semantics. Mobile clients or third parties may depend on these contracts.

## Database schema inventory

The checked-in install schema contains 61 table definitions. Key table families include:

- Identity and administration: `users`, `users_roles`, `settings`, `logs`
- Money and configuration: `currencies`, `transactions`, `payment_gateways`, `modules`, `markups`
- Hotels and inventory: `hotels`, `hotels_rooms`, `hotels_rooms_options`, `hotels_settings`, `hotel_rate_contracts`, `hotel_contract_rates`, hotel images/amenities/translations
- Bookings: `hotels_bookings`, `flights_bookings`, `tours_bookings`, `cars_bookings`, `vacation_rental_bookings`, `visa_bookings`
- Travel catalogue: flights, airports, airlines, routes, tours, cars, properties, vacation rentals, locations
- Content/localization: blogs, CMS, countries, languages, translations, newsletter, notifications

The current schema includes legacy conventions such as string-valued identifiers, ENUM status fields, text-serialized booking/user payloads, and inconsistent column types. Initial Laravel integration should connect to and query the existing schema without renaming tables or normalizing columns. Eloquent models can use explicit table names, primary keys, casts, and relationship definitions as they are verified.

The repository also contains SQL backup/dump files. Their contents and data sensitivity must be reviewed before any redistribution or use as test fixtures. Do not import them into production as part of this migration.

## Important integration and workflow risks

1. Booking and payment behavior is distributed across customer controllers, API routes, and gateway-specific files. A booking is not migrated until its complete lifecycle is understood.
2. Payment gateways include multiple provider handlers. Each provider's initiation, callback verification, idempotency, status updates, and refund/cancellation behavior must be mapped independently.
3. Hotel availability has custom managed-room inventory logic and a StayingAPI availability integration. This is business-critical and must not be replaced with a generic availability query.
4. User authentication is custom and session-based. Existing password hashes and account IDs must remain usable; do not switch to a new hash format without a compatibility verifier.
5. The admin application has separate authentication/session logic and fine-grained page/action permissions. It needs a dedicated permission mapping before porting.
6. Uploaded media and writable directories need an explicit persistent storage plan. Laravel Cloud's deploy filesystem must not be treated as durable user-upload storage.
7. The legacy app stores settings and some integration credentials in the database. Secrets should be moved to Laravel environment/config where appropriate, without breaking provider-specific database settings.

## Source-control security observations

- A tracked root `.env` file was found to contain a StayingAPI credential variable. It has been removed from the `laravel-migration` branch. Removing it from this branch does not erase earlier Git history or other branches; rotate that credential if it is or was active.
- `credentials.php` contains non-placeholder values assigned to OAuth/GeoIP credential variables. Treat these as potentially live secrets: move them to managed environment variables before cutover and rotate any values that have been exposed in repository history.
- Do not copy secret values into this audit, issues, commits, tests, or logs.
- The existing `.env.example` should contain names and safe placeholders only.

## Next audit tasks

- [ ] Enumerate all admin routes/pages, actions, permission checks, and login/session behavior.
- [ ] Map each booking table's state transitions and payment status updates.
- [ ] Identify all supplier and payment integrations, callback URLs, credentials sources, and sandbox/test options.
- [ ] Inspect table indexes, primary keys, foreign keys, and production schema drift.
- [ ] Identify cron/scheduled tasks, webhooks, and direct PHP endpoints.
- [ ] Inventory upload directories and current storage references.
- [ ] Establish sanitized test fixtures and a non-production database before framework cutover.


## Schema integrity observations from the checked-in install schema

- Of the 61 table definitions, 59 have a primary key in the dump. The two relationship tables `tours_exclusions_rel` and `tours_inclusions_rel` do not declare a primary key.
- Only four foreign-key constraints are declared in the checked-in schema, all around hotel rate contracts and vacation-rental records. Many logical relationships are therefore enforced by application code rather than database constraints.
- This reinforces the decision to avoid generating broad Eloquent relationship migrations or adding constraints automatically. First map real data integrity and production schema drift; then add only explicitly approved, backward-compatible constraints if needed.
- The dump header dates the schema export to August 2024. Treat it as a historical installation schema, not proof of the current production schema.
