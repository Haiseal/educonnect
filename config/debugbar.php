<?php

return [
    'enabled' => env('DEBUGBAR_ENABLED', true),

    'collectors' => [
        'db' => true,
        'queries' => true,
    ],
];