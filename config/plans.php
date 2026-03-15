<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Internet Service Plans
    |--------------------------------------------------------------------------
    |
    | This file defines the available internet service plans offered by the
    | application. Plans are grouped into "new" and "old" packages for
    | comparison, migration, or legacy support purposes.
    |
    | Each plan is represented as an object containing the plan title,
    | speed range, and monthly price.
    |
    | These values are treated as static reference data and can be safely
    | looped over in views, APIs, validation, and reports.
    |
    | Update this file whenever plan details, pricing, or offerings change.
    |
    */

    'new_plans' => [
        (object) [
            'title' => 'Basic Home Plan',
            'speed' => '15mbps-30mbps',
            'price' => 955,
        ],
        (object) [
            'title' => 'Economy PLan',
            'speed' => '35mbps-75mbps',
            'price' => 1495,
        ],
        (object) [
            'title' => 'Biz Starter Plan',
            'speed' => '50mbps-100mbps',
            'price' => 1695,
        ],
        (object) [
            'title' => 'Premium Home Plan',
            'speed' => '75mbps-150mbps',
            'price' => 1995,
        ],
        (object) [
            'title' => 'Business Plan',
            'speed' => '100mbps-200mbps',
            'price' => 2495,
        ],
    ],

    'old_plans' => [
        (object) [
            'title' => 'Basic Home Plan',
            'speed' => '15mbps',
            'price' => 955,
        ],
        (object) [
            'title' => 'Economy PLan',
            'speed' => '35mbps',
            'price' => 1495,
        ],
        (object) [
            'title' => 'Biz Starter Plan',
            'speed' => '50mbps',
            'price' => 1695,
        ],
        (object) [
            'title' => 'Premium Home Plan',
            'speed' => '75mbps',
            'price' => 1995,
        ],
        (object) [
            'title' => 'Business Plan',
            'speed' => '100mbps',
            'price' => 2495,
        ],
    ],
];
