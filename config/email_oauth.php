<?php

use App\Services\GmailOAuthService;
use App\Services\MicrosoftOAuthService;
use App\Services\ZohoOAuthService;

return [
    'providers' => [
        'gmail' => [
            'auth_url' => 'https://accounts.google.com/o/oauth2/auth',
            'token_url' => 'https://oauth2.googleapis.com/token',
            'client_id' => env('GMAIL_CLIENT_ID'),
            'client_secret' => env('GMAIL_CLIENT_SECRET'),
            'redirect_uri' => env('GMAIL_REDIRECT_URI'),
            'scope' => 'https://www.googleapis.com/auth/gmail.send',
            'service' => GmailOAuthService::class
        ],
        'microsoft' => [
            'auth_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize',
            'token_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
            'client_id' => env('MICROSOFT_CLIENT_ID'),
            'client_secret' => env('MICROSOFT_CLIENT_SECRET'),
            'redirect_uri' => env('MICROSOFT_REDIRECT_URI'),
            'scope' => 'https://outlook.office.com/SMTP.Send offline_access',
            'service' => MicrosoftOAuthService::class
        ],
        'zoho' => [
            'auth_url' => 'https://accounts.zoho.com/oauth/v2/auth',
            'token_url' => 'https://accounts.zoho.com/oauth/v2/token',
            'client_id' => env('ZOHO_CLIENT_ID'),
            'client_secret' => env('ZOHO_CLIENT_SECRET'),
            'redirect_uri' => env('ZOHO_REDIRECT_URI'),
            'scope' => 'ZohoMail.accounts.READ',
            'service' => ZohoOAuthService::class
        ]
    ],

    // Default settings for all providers
    'defaults' => [
        'access_type' => 'offline',
        'prompt' => 'consent',
        'response_type' => 'code'
    ]
];
