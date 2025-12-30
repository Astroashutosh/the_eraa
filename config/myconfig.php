<?php


return [
    'MAIL_HOST' => env('MAIL_HOST', 'smtp.mailgun.org'),
    'MAIL_PORT' => env('MAIL_PORT', 587),
    'MAIL_ENCRYPTION' => env('MAIL_ENCRYPTION', 'tls'),
    'MAIL_USERNAME' => env('MAIL_USERNAME'),
    'MAIL_PASSWORD' => env('MAIL_PASSWORD'),
    'MAIL_DRIVER' => env('MAIL_DRIVER'),
    'MAIL_FROM_ADDRESS' => env('MAIL_FROM_ADDRESS')
];

