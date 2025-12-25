<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Test Mode
    |--------------------------------------------------------------------------
    |
    | When enabled, simulates payment success without calling PayHere.
    | Perfect for development without merchant credentials.
    |
    */

    'test_mode' => env('PAYHERE_TEST_MODE', false),

    /*
    |--------------------------------------------------------------------------
    | PayHere Merchant Configuration
    |--------------------------------------------------------------------------
    |
    | PayHere merchant credentials for Sri Lankan payment gateway
    | Sign up at https://www.payhere.lk/
    |
    | The system automatically uses sandbox or live credentials based on
    | PAYHERE_SANDBOX setting in .env file.
    |
    */

    'merchant_id' => env('PAYHERE_SANDBOX', true) 
        ? env('PAYHERE_MERCHANT_ID', '') 
        : env('PAYHERE_MERCHANT_ID_LIVE', ''),
    
    'merchant_secret' => env('PAYHERE_SANDBOX', true) 
        ? env('PAYHERE_MERCHANT_SECRET', '') 
        : env('PAYHERE_MERCHANT_SECRET_LIVE', ''),
    
    /*
    |--------------------------------------------------------------------------
    | PayHere API Endpoints
    |--------------------------------------------------------------------------
    */
    
    'sandbox_mode' => env('PAYHERE_SANDBOX', true),
    
    'endpoints' => [
        'checkout' => [
            'sandbox' => 'https://sandbox.payhere.lk/pay/checkout',
            'live' => 'https://www.payhere.lk/pay/checkout',
        ],
        'preapproval' => [
            'sandbox' => 'https://sandbox.payhere.lk/pay/preapprove',
            'live' => 'https://www.payhere.lk/pay/preapprove',
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    */
    
    'currency' => env('PAYHERE_CURRENCY', 'LKR'),
    
    /*
    |--------------------------------------------------------------------------
    | Plan Prices (in LKR)
    |--------------------------------------------------------------------------
    */
    
    'plans' => [
        'premium' => [
            'monthly' => 2500.00,  // ~$9.99 USD
            'annual' => 25000.00,  // 10 months price
        ],
        'business' => [
            'monthly' => 7500.00,  // ~$29.99 USD
            'annual' => 75000.00,  // 10 months price
        ],
    ],
    
    /*
    |--------------------------------------------------------------------------
    | Return URLs
    |--------------------------------------------------------------------------
    */
    
    'return_url' => env('PAYHERE_RETURN_URL', env('APP_URL', 'http://127.0.0.1:8000') . '/payhere/success'),
    'cancel_url' => env('PAYHERE_CANCEL_URL', env('APP_URL', 'http://127.0.0.1:8000') . '/payhere/cancel'),
    'notify_url' => env('PAYHERE_NOTIFY_URL', env('APP_URL', 'http://127.0.0.1:8000') . '/payhere/notify'),
];

