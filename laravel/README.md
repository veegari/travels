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

CI runs Composer validation, dependency installation, and the Laravel smoke tests on the migration branch. The smoke tests do not connect to a database.


## Read-only production schema comparison

After this Laravel application is connected to the intended MySQL database in a controlled environment, run:

```sh
php artisan legacy:schema-audit --json
```

The command reads only MySQL `INFORMATION_SCHEMA` metadata (table names, column definitions, and foreign-key metadata). It does not read application rows, change schema, create migrations, or modify data. Use the output to compare the actual database with the historical install schema, especially the unresolved `users_roles.user_id` discrepancy. Do not run migrations as part of this check.
