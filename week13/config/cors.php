<?php

// WEEK 13 - TASK 01: Konfigurasi CORS untuk integrasi API SHIFT lintas origin

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    // WEEK 13 - TASK 01: Endpoint yang dilayani oleh middleware CORS
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // WEEK 13 - TASK 01: Izinkan seluruh method HTTP (GET, POST, PUT, PATCH, DELETE, OPTIONS)
    'allowed_methods' => ['*'],

    // WEEK 13 - TASK 01: Daftar origin frontend pengembangan lokal yang diizinkan secara eksplisit
    'allowed_origins' => [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost:5500',
        'http://127.0.0.1:5500',
        'http://localhost:8000',
        'http://127.0.0.1:8000',
    ],

    'allowed_origins_patterns' => [],

    // WEEK 13 - TASK 01: Izinkan header Content-Type, Accept, Authorization (Bearer JWT), dll.
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // WEEK 13 - TASK 01: Aktifkan dukungan credentials lintas origin
    'supports_credentials' => true,

];
