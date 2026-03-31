<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for Midtrans payment gateway
    |
    */

    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),
    'is_3ds' => env('MIDTRANS_IS_3DS', true),

    /*
    |--------------------------------------------------------------------------
    | Payment Methods
    |--------------------------------------------------------------------------
    |
    | Available payment methods for Midtrans
    |
    */
    'payment_methods' => [
        'credit_card',
        'bca_va',
        'bni_va',
        'bri_va',
        'echannel',
        'permata_va',
        'gopay',
        'shopeepay',
        'qris',
        'dana',
        'linkaja',
        'indomaret',
        'alfamart',
        'kioson',
        'akulaku'
    ],

    /*
    |--------------------------------------------------------------------------
    | Webhook Configuration
    |--------------------------------------------------------------------------
    |
    | Webhook settings for payment notifications
    |
    */
    'webhook' => [
        'endpoint' => env('MIDTRANS_WEBHOOK_ENDPOINT', '/payment/webhook'),
        'verify_signature' => env('MIDTRANS_VERIFY_SIGNATURE', true),
    ],
];
