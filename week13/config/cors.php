<?php
/*
 * =========================================================================
 * // WEEK 13 - TASK 01: Configure CORS (Cross-Origin Resource Sharing)
 * Mengonfigurasi kebijakan CORS Laravel untuk mendukung integrasi frontend
 * lintas origin secara aman dengan Bearer JWT Token & kredensial.
 * =========================================================================
 */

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

    // WEEK 13 - TASK 01: Terapkan CORS pada seluruh endpoint API & CSRF cookie
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    // WEEK 13 - TASK 01: Izinkan seluruh HTTP method (GET, POST, PUT, PATCH, DELETE, OPTIONS)
    'allowed_methods' => ['*'],

    // WEEK 13 - TASK 01: Daftarkan origin frontend pengembangan lokal secara spesifik & aman
    'allowed_origins' => [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://127.0.0.1:5500',
        'http://localhost:5500',
        'http://localhost:8000',
        'http://127.0.0.1:8000',
    ],

    'allowed_origins_patterns' => [],

    // WEEK 13 - TASK 01: Izinkan header Content-Type, Accept, Authorization (Bearer JWT Token), dll.
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // WEEK 13 - TASK 01: Dukung pengiriman kredensial / cookie / Authorization header lintas origin
    'supports_credentials' => true,

];
