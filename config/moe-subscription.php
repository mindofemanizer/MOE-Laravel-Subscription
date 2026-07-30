<?php

return [
    'currency' => env('SUBSCRIPTION_CURRENCY', 'IDR'),

    'trial' => [
        'enabled' => true,
        'days' => env('SUBSCRIPTION_TRIAL_DAYS', 14),
    ],

    'grace' => [
        'days' => env('SUBSCRIPTION_GRACE_DAYS', 3),
    ],

    'billing' => [
        'auto_invoice' => env('SUBSCRIPTION_AUTO_INVOICE', true),
        'invoice_prefix' => env('SUBSCRIPTION_INVOICE_PREFIX', 'SUB'),
    ],

    'metered' => [
        'enabled' => true,
        'reset_monthly' => true,
    ],

    'default_plan' => env('SUBSCRIPTION_DEFAULT_PLAN'),
];
