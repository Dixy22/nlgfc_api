<?php

return [
    // apply CORS on all API endpoints (fine to keep 'api/*' if all your calls are under /api)
    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    // add BOTH localhost and 127.0.0.1 for 3000 and 3001
    'allowed_origins' => [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost:3001',
        'http://127.0.0.1:3001',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // if you’re sending cookies/auth headers, set this to true
    // and DO NOT use '*' in allowed_origins.
    'supports_credentials' => false,
];
