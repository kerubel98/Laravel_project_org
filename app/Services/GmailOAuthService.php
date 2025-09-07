<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GmailOAuthService
{
    public static function getAuthUrl($state)
    {
        $config = config('email_oauth.providers.gmail');

        return $config['auth_url'] . '?' . http_build_query([
                'client_id' => $config['client_id'],
                'redirect_uri' => $config['redirect_uri'],
                'response_type' => 'code',
                'scope' => $config['scope'],
                'state' => $state,
                'access_type' => 'offline',
                'prompt' => 'consent'
            ]);
    }

    public static function exchangeCode($code)
    {
        $config = config('email_oauth.providers.gmail');

        return Http::asForm()->post($config['token_url'], [
            'code' => $code,
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'redirect_uri' => $config['redirect_uri'],
            'grant_type' => 'authorization_code'
        ]);
    }
}
