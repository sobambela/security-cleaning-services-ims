# Zingisa Laravel migration

This is the new Laravel and Vue application, developed alongside the existing PHP portal in `../online`. The legacy application and its data have not been changed or connected.

## Requirements

- PHP 8.3 or later with the extensions required by Laravel
- Composer
- Node.js and npm

## Local setup

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install
npm run build
php artisan serve
```

The local environment defaults to SQLite. Do not point the new app at production data until the live schema has been reconciled and a migration has been tested on a safe copy.
No default account is created; provision a local test user explicitly rather than relying on shared credentials.

## Current status

The first slice provides username/password sign-in, active-account checks, role-gated access to a read-only active-sites directory, and local Laravel migrations for users and sites. Site and user records currently live only in this application's configured database; no legacy connection or data import is configured.

The legacy site table stores status as text, while the new schema stores it as a boolean. Reconcile production values and password hash formats against a safe database copy before designing the import. Do not copy password hashes or personal data into local fixtures.

Next migration slices: reconcile/import master data, then roster and timesheet workflows.
