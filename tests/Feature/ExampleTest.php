<?php

use function Pest\Laravel\get;

test('the health endpoint reports a healthy application', function () {
    get('/up')->assertOk();
});
