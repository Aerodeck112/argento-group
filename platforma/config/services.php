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

    // Conectorul panoului VITIM AI (app/Support/Vitim.php). Fără cod de conectare nu face nimic.
    // Codul conține secretul site-ului: se pune doar în .env pe server, de echipa VITIM, niciodată în depozit.
    'vitim' => [
        'code' => env('VITIM_CONNECTION_CODE'),
        'remote_fixes' => env('VITIM_REMOTE_FIXES', true),
        // Cererile din formulare ajung și în panoul VITIM (mențiune în politica de confidențialitate, 28.12.2026).
        'leads' => env('VITIM_LEADS', true),
        // Căi publice pe care HTML-ul nu se atinge (pe lângă cele excluse de conector): confirmarea cererii în
        // fiecare limbă și dezabonarea afișează date ale unei persoane; au deja „noindex”, aici sunt excluse explicit.
        'except' => [
            'solicita-oferta/*', 'en/request-sent', 'de/anfrage-gesendet', 'hu/ajanlatkeres-elkuldve',
            'bg/zapitvane-izprateno', 'it/richiesta-inviata', 'fr/demande-envoyee',
            'dezabonare/*', 'asistent/*', 'documente/*', 'health',
        ],
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
