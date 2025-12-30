<?php

return [

    /*
    |----------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |----------------------------------------------------------------------
    |
    | This is the configuration file for CORS, which controls what cross-origin
    | operations are allowed on your Laravel application. You can adjust the
    | settings here depending on your needs.
    |
    | Learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'], // Allows all API and CSRF routes

    'allowed_methods' => ['*'], // Allows all HTTP methods (GET, POST, PUT, DELETE, etc.)

    'allowed_origins' => ['*'], // Allows all origins (replace with specific domains if needed)

    'allowed_origins_patterns' => [], // Optional: You can use regex patterns to match origins if needed

    'allowed_headers' => ['*'], // Allows all headers (like Authorization, Content-Type, etc.)

    'exposed_headers' => [], // Optional: You can specify headers to expose (e.g., Cache-Control)

    'max_age' => 0, // Cache duration for preflight requests (set to 0 for no caching)

    'supports_credentials' => false, // Set to true if you want to allow cookies, authorization headers, or client-side certificates

];
