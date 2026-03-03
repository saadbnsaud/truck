<?php

return [
    'base_url' => env('PETROAPP_BASE_URL'),
    'username' => env('PETROAPP_USERNAME'),
    'password' => env('PETROAPP_PASSWORD'),
    'timeout' => env('PETROAPP_TIMEOUT', 15),
    'cache_key' => env('PETROAPP_CACHE_KEY', 'petroapp.api_token'),
    'cache_ttl_fallback' => 3600,
];
