<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],
    'movider' => [
        'api_key' => env('MOVIDER_API_KEY'),
        'api_secret' => env('MOVIDER_API_SECRET'),
        'from' => env('MOVIDER_FROM'),
        'enable' => (bool) env('MOVIDER_ENABLE', false),
    ],
    'm360' => [
        'api_key' => env('M360_API_KEY'),
        'api_secret' => env('M360_API_SECRET'),
        'from' => env('M360_FROM'),
        'enable' => (bool) env('M360_ENABLE', false),
    ],
    'mikrotik' => [
        'host' => env('MIKROTIK_HOST'),
        'user' => env('MIKROTIK_USER'),
        'pass' => env('MIKROTIK_PASS'),
        'port' => (int) env('MIKROTIK_PORT')
    ],
    'branch' => [
        'id' => env('DEFAULT_BRANCH'),
    ],
    'messenger' => [
        'page_id' => env('MESSENGER_PAGE_ID'),
        'is_enable' => (bool) env('MESSENGER_IS_ENABLE', true),
    ],

];
