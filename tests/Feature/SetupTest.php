<?php

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;

test('preparing a project twice preserves the application key and SQLite data', function () {
    $disk = Storage::fake('setup');
    app()->useEnvironmentPath($disk->path(''))->useDatabasePath($disk->path(''));
    $disk->put(app()->environmentFile(), "APP_KEY=\n");
    config([
        'app.key' => '',
        'database.default' => 'sqlite',
        'database.connections.sqlite.database' => database_path('database.sqlite'),
    ]);

    expect(Artisan::call('app:prepare'))->toBe(Command::SUCCESS);
    $environment = $disk->get(app()->environmentFile());
    expect($environment)->toStartWith('APP_KEY=base64:');
    $disk->assertExists('database.sqlite');
    $disk->put('database.sqlite', 'existing data');

    expect(Artisan::call('app:prepare'))->toBe(Command::SUCCESS)
        ->and($disk->get(app()->environmentFile()))->toBe($environment)
        ->and($disk->get('database.sqlite'))->toBe('existing data');
});

test('setup fails when the application key cannot be written', function () {
    $disk = Storage::fake('setup');
    app()->useEnvironmentPath($disk->path(''));
    $disk->put(app()->environmentFile(), "APP_ENV=local\n");
    config(['app.key' => '']);

    expect(Artisan::call('app:prepare'))->toBe(Command::FAILURE);
});
