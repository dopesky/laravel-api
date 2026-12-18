# @dopesky/laravel-api

A Laravel 13 API starter kit. Its Composer package name is `dopesky/laravel-api`.

## Local setup

Use PHP 8.4 or newer for development (Pest 5 requires it), Composer 2 and
PDO SQLite. No Node.js installation is needed.

From a fresh checkout of the monorepo:

```sh
cd backend/laravel/startup
composer setup
composer dev
```

`composer setup` installs dependencies, creates `.env` if missing, generates
an application key and runs migrations. Use it for initial setup only:
rerunning it replaces the application key and migrates the configured database.

`composer dev` runs the HTTP server at `http://localhost:8000`. To process
queued jobs or follow logs, run these in separate terminals as needed:

```sh
php artisan queue:listen --tries=1 --timeout=0
php artisan pail --timeout=0
```

## Endpoints

- `GET /v1` returns `{"text":"Hello, World!"}`.
- `GET /up` checks application health.

API routes are defined in [routes/api.php](routes/api.php) without an `/api`
prefix. Exceptions render as JSON even without an `Accept` header.

## Code quality

Run these commands from the starter directory:

| Command | Purpose |
| --- | --- |
| `composer format` | Apply Laravel Pint formatting to PHP files. |
| `composer analyse` | Run PHPStan with Larastan at level 10 on all PHP files except dependencies (`vendor`), cache (`bootstrap/cache`) and runtime files (`storage`). |
| `composer test` | Run Pest with an in-memory SQLite database. |
| `composer check` | Check formatting without rewriting files, then run static analysis and tests. |
