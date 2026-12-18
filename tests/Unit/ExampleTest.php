<?php

use App\Models\User;

test('serialized users omit passwords and remember tokens', function () {
    $user = new User;
    $user->setRawAttributes([
        'name' => 'Taylor',
        'password' => 'hashed-password',
        'remember_token' => 'remember-token',
    ]);

    expect($user->toArray())->toBe(['name' => 'Taylor']);
});
