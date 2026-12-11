<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    | Only needs to cover the paths the React SPA actually calls: the API
    | routes plus Sanctum's CSRF cookie endpoint. The internal Blade portals
    | never make cross-origin requests, so they're not affected.
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // React dev server during development. Add the production React
    // origin here too once it's deployed (e.g. 'https://apply.your-domain.com').
    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
         'http://localhost:4173',
    'http://127.0.0.1:4173',
    'https://univerity-frontend.vercel.app'
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // MUST be true — Sanctum's SPA cookie auth won't work otherwise.
    'supports_credentials' => true,

];
