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
