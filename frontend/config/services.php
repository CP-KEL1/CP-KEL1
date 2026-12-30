<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'qris' => [
        'mode' => env('QRIS_MODE', 'merchant'),
        'static_payload' => env('QRIS_STATIC_PAYLOAD', '00020101021126610014COM.GO-JEK.WWW01189360091432555190890210G2555190890303UMI51440014ID.CO.QRIS.WWW0215ID10265076498990303UMI5204581253033605802ID5914KEDAI KARO NEW6006SLEMAN61055528162070703A026304F09F'),
        'nmid' => env('QRIS_NMID', 'ID1026507649899'),
        'admin_fee' => (int) env('QRIS_ADMIN_FEE', 500),
    ],

];
