<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('app:prepare', function (): void {
    if (blank(config('app.key'))) {
        $this->call('key:generate');
    }

    // key:generate can report a missing .env entry without a failing exit code.
    if (blank(config('app.key'))) {
        $this->fail('Could not initialize APP_KEY. Check the APP_KEY entry in your environment file.');
    }

    $database = database_path('database.sqlite');

    if (config('database.default') === 'sqlite'
        && config('database.connections.sqlite.database') === $database
        && ! file_exists($database)) {
        touch($database);
    }
})->purpose('Initialize a missing application key and default SQLite file');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
