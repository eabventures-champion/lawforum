<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Stripe, Mailgun, SparkPost and others. This file provides a sane
    | default location for this type of information, allowing packages
    | to have a conventional place to find your various credentials.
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

    'sparkpost' => [
        'secret' => env('SPARKPOST_SECRET'),
    ],

    'stripe' => [
        'model' => App\User::class,
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook' => [
            'secret' => env('STRIPE_WEBHOOK_SECRET'),
            'tolerance' => env('STRIPE_WEBHOOK_TOLERANCE', 300),
        ],
    ],

    'flutterwave' => [
        'public_key' => env('FLUTTERWAVE_PUBLIC_KEY', 'FLWPUBK-8f9fbb57646670b5149ef0af2fd24834-X'),
        'secret_key' => env('FLUTTERWAVE_SECRET_KEY', ''),
        'encryption_key' => env('FLUTTERWAVE_ENCRYPTION_KEY', ''),
    ],

    'alexpay' => [
        'mode' => env('ALEXPAY_MODE', 'test'),
        'public_key' => env('ALEXPAY_PUBLIC_KEY', ''),
        'secret_key' => env('ALEXPAY_SECRET_KEY', ''),
        'api_base_url' => env('ALEXPAY_API_BASE_URL', 'https://api.alexpay.com/'),
    ],

    'turnstile' => [
        'enabled' => filter_var(env('TURNSTILE_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'site_key' => env('TURNSTILE_SITE_KEY'),
        'secret_key' => env('TURNSTILE_SECRET_KEY'),
        'verify_url' => env('TURNSTILE_VERIFY_URL', 'https://challenges.cloudflare.com/turnstile/v0/siteverify'),
    ],

    'adwoa' => [
        'provider' => env('ADWOA_LLM_PROVIDER', 'auto'),
        'gemini_api_key' => env('GEMINI_API_KEY'),
        'gemini_model' => env('ADWOA_GEMINI_MODEL', 'gemini-2.0-flash'),
        'openai_api_key' => env('OPENAI_API_KEY'),
        'openai_model' => env('ADWOA_OPENAI_MODEL', 'gpt-4o-mini'),
    ],

];
