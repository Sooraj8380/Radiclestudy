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
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'msg91' => [
        'auth_key'                => env('MSG91_AUTH_KEY', '568925Apzx7sh0kxB6ab20d09P1'),
        'integrated_number'       => env('MSG91_INTEGRATED_NUMBER', '919946212346'),
        'whatsapp_namespace'      => env('MSG91_WHATSAPP_NAMESPACE', '12fc6f6b_d1b3_47fe_8d17_5df991485d78'),
        'admin_number'            => env('MSG91_ADMIN_WHATSAPP_NUMBER', '919946212346'),
        'link_base_url'           => env('MSG91_LINK_BASE_URL', env('APP_URL')),
        'demo_template_name'      => env('MSG91_DEMO_TEMPLATE_NAME', '30_minute_free_demo_class_student'),
        'email_domain'            => env('MSG91_EMAIL_DOMAIN', 'radiclestudy.com'),
        'from_email'              => env('MSG91_FROM_EMAIL', 'info@radiclestudy.com'),
        'from_name'               => env('MSG91_FROM_NAME', 'Radicle Study'),
        'credentials_template_id' => env('MSG91_CREDENTIALS_TEMPLATE_ID', 'template_11_11_2026_16_11_2'),
    ],

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect_uri'  => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/google/callback'),
    ],

    'razorpay' => [
        'key'    => env('RAZORPAY_KEY', 'rzp_test_TrJnclpH04On66'),
        'secret' => env('RAZORPAY_SECRET', 'C1xDfdo4v5WuP7BCCBXOaaiF'),
    ],

];

