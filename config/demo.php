<?php

return [
    'seed' => (bool) env('DEMO_SEED_ENABLED', false),
    'email' => env('DEMO_USER_EMAIL'),
    'password' => env('DEMO_USER_PASSWORD'),
];
