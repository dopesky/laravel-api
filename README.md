# @dopesky/laravel-api

A Laravel 13 starter kit for building versioned JSON APIs without a frontend
or Node.js. It includes Pest, Laravel Pint and Larastan at level 10.

## Create a project

You'll need PHP 8.4.1 or newer, Composer 2 and the PDO SQLite extension.

Install [dopesky/laravel-api](https://packagist.org/packages/dopesky/laravel-api)
with the Laravel CLI:

```sh
laravel new my-api --using=dopesky/laravel-api --no-node
```

Or install the latest development version with Composer:

```sh
composer create-project dopesky/laravel-api my-api dev-main
```

After either installation, verify the project and start the server:

```sh
cd my-api
composer check
composer dev
```

Composer creates `.env`, generates the application key and runs migrations
against a local SQLite database. `composer dev` starts the HTTP server.

## Try the API

In another terminal, request the example endpoint:

```sh
curl http://localhost:8000/v1
```

```json
{"text":"Hello, World!"}
```

Define routes in [routes/api.php](routes/api.php). The starter uses `/v1`
instead of `/api/v1` and returns JSON errors even without an `Accept` header.
Use `GET /up` for health checks.

## Development

Run these commands from the project root. Start the queue listener and log
viewer in separate terminals if needed.

| Command | Purpose |
| --- | --- |
| `composer format` | Apply Laravel Pint formatting to PHP files. |
| `composer analyse` | Run static analysis using [phpstan.neon](phpstan.neon). |
| `composer test` | Run Pest with an in-memory SQLite database. |
| `composer check` | Check formatting without rewriting files, then run static analysis and tests. |
| `php artisan queue:listen --tries=1 --timeout=0` | Process queued jobs. |
| `php artisan pail --timeout=0` | Follow application logs. |

The Laravel CLI runs `pest --init` during installation. The starter provides
[a health check](tests/Feature/ExampleTest.php) and
[a user serialization test](tests/Unit/ExampleTest.php) at Pest's default
paths so it skips generating placeholder tests.

If you cloned the repository instead of using either command above, run
`composer setup` once before `composer dev`. Don't run it on an existing
installation: it replaces the application key and migrates the configured database.
