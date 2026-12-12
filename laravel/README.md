# Laravel migration application

This is the new Laravel application being built alongside the legacy PHPTravel codebase.

- Framework: Laravel 13
- PHP: 8.4+
- Database: MySQL, configured to accept Laravel Cloud's \`DATABASE_URL\` or standard \`DB_*\` variables.
- Timezone default: Africa/Dar_es_Salaam

## Safety

This application is not yet a replacement for the live legacy application. Do not point production traffic at it until feature parity, integrations, authentication, data compatibility, and rollback have been tested and approved.

No migrations are configured to alter the existing PHPTravel schema. Do not run \`php artisan migrate\` against the existing production database during the foundation phase.

## Local setup

From this directory:

\`\`\`sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
\`\`\`

Set a disposable local/test database before running any future database tests.


## Current foundation scope

The initial foundation provides a health endpoint at \`/up\`, a JSON endpoint at \`/api/health\`, Laravel's standard web/API routing bootstrap, a test suite, and Laravel Cloud-friendly database URL configuration. The MySQL connection accepts \`DATABASE_URL\` first and \`DB_URL\` as a fallback, while retaining individual \`DB_*\` settings for local development.

The starter application deliberately does not include migrations for the legacy PHPTravel tables, does not connect to production during tests, and does not perform booking or payment operations. Those will be introduced only after schema and workflow mapping.

CI runs Composer validation, dependency installation, and the Laravel smoke tests on the migration branch. The automated feature tests use an isolated in-memory SQLite database and do not connect to the legacy or production database.


## MySQL TLS connection (Laravel Cloud / SSL-required MySQL)

Some managed MySQL proxies reject connections unless PDO MySQL negotiates TLS. The Laravel MySQL connection already accepts the PDO SSL options below:

- `MYSQL_ATTR_SSL_CA`: absolute path to the CA certificate or CA bundle trusted by the database endpoint.
- `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=true`: verify the database server certificate; keep verification enabled.

In the Laravel Cloud environment, set `MYSQL_ATTR_SSL_CA` to the CA bundle path available in the deployed PHP runtime (commonly `/etc/ssl/certs/ca-certificates.crt` on Debian/Ubuntu images), or to the exact CA certificate supplied by the database provider. Set `MYSQL_ATTR_SSL_VERIFY_SERVER_CERT=true`. Do not disable certificate verification as a workaround. If the host provides a private CA, use that CA file rather than assuming the system bundle trusts it.

After changing environment variables, redeploy or clear Laravel's cached configuration with `php artisan config:clear` from the Laravel application root, then verify the connection with a read-only health check. Never put database credentials or private CA contents in Git.

This Laravel configuration only affects the Laravel application. If the error is emitted by the legacy PHPTravel runtime (outside `laravel/`), its own PDO/mysqli connection bootstrap must also be configured to use the same provider-approved CA and TLS settings; changing Laravel's `.env` alone will not repair the legacy connector.

## Read-only production schema comparison

After this Laravel application is connected to the intended MySQL database in a controlled environment, run:

```sh
php artisan legacy:schema-audit --json
```

The command reads only MySQL `INFORMATION_SCHEMA` metadata (table names, column definitions, and foreign-key metadata). It does not read application rows, change schema, create migrations, or modify data. Use the output to compare the actual database with the historical install schema, especially the unresolved `users_roles.user_id` discrepancy. Do not run migrations as part of this check.


## Customer account system

The customer account foundation now includes:

- Legacy-compatible customer registration and the existing /signup, /signup_success, and /account/activation/{user_id}/{email_code} URLs.
- Customer login/logout and the existing /login and /dashboard URLs.
- Existing MD5 password verification with automatic hash upgrade after successful login; newly registered and password-reset accounts use Laravel password hashing.
- Secure, throttled password reset links using Laravel's password broker and an additive password_reset_tokens table migration.
- Protected customer profile, bookings, and wallet pages at /profile, /bookings, and /wallet.

Before testing email delivery, configure MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, and MAIL_FROM_ADDRESS in the Laravel Cloud environment. Optional Google reCAPTCHA v2 settings are RECAPTCHA_SITE_KEY and RECAPTCHA_SECRET_KEY; server-side verification is enabled only when both are configured.

The password reset migration is not deployed or executed. The new customer account routes must be tested against a staging copy of the legacy database before production cutover.


The customer-facing account pages now share a responsive Umepata/PHPTravel-style layout (Bootstrap 5, Inter typography, dark navy and gold accents). The activation flow includes a throttled resend endpoint. CI feature coverage includes screen rendering, registration, activation, resend activation, legacy-password login and upgrade, password recovery, profile updates, booking isolation, dashboard totals, and wallet balance display.


## Public inventory image storage

Inventory uploads are written to Laravel's `public` disk under `storage/app/public/inventory`. The public URL is served through `public/storage`.

Composer's `post-autoload-dump` script runs `php artisan storage:link --force` after dependency installation, so the storage symlink is created or refreshed during a normal Laravel Cloud build/deploy. If the deployment process skips Composer scripts, add this command to its deployment commands and run it from the Laravel application root:

```sh
php artisan storage:link --force
```

The web process must have write access to `storage/app/public`. Uploaded files are not stored in the database; legacy image paths remain supported and are not deleted by the new gallery manager.

## Managed inventory content

The admin inventory manager now supports hotel and room amenities, tour inclusions/exclusions, hotel/tour/car galleries, per-language hotel/tour/car name-description-policy translations, and managed hotel room blocked dates. Hotel and tour galleries/translations use the legacy PHPTravel tables. Car gallery and translation storage and the hotel room calendar use additive tables created by `2026_12_12_000004_create_inventory_content_tables`.

The blocked-date calendar is enforced by the managed hotel quote and reservation service. A blocked night makes the entire selected room category unavailable for the stay; checkout dates are exclusive, matching the booking date-range convention. Admin date ranges are inclusive at both ends.

Apply additive migrations only to a reviewed staging database first, after a backup and a schema comparison. Do not run migrations against production until the deployment and rollback plan is approved.
