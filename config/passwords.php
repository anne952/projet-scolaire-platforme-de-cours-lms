<?php

return [
    'default' => 'database',

    'guard' => 'web',

    'providers' => [
        'users' => [
            'driver' => 'database',
            'table' => 'password_resets',
        ],
    ],

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'throttle' => 60,
];
