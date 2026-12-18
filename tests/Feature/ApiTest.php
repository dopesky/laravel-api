<?php

use function Pest\Laravel\get;
use function Pest\Laravel\getJson;

test('the v1 endpoint returns a JSON greeting', function () {
    getJson('/v1')
        ->assertOk()
        ->assertExactJson(['text' => 'Hello, World!']);
});

test('missing routes return JSON without an Accept header', function () {
    get('/v1/missing')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});
