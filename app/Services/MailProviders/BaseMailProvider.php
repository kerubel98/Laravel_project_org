<?php

namespace App\Services\MailProviders;

use App\Contracts\MailProvider;
use League\OAuth2\Client\Provider\AbstractProvider;
use League\OAuth2\Client\Token\AccessToken;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

abstract class BaseMailProvider implements MailProvider
{
    protected AbstractProvider $provider;
    protected string $providerName;
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        $this->providerName = $this->getProviderName();
        $this->provider = $this->createProvider();
    }

    abstract protected function createProvider(): AbstractProvider;
    abstract protected function getProviderName(): string;

    public function getTokenData(): ?array
    {
        return Cache::get("mailbox_token_{$this->providerName}");
    }

    protected function storeToken(AccessToken $token): void
    {
        $expiresIn = $token->getExpires() ? $token->getExpires() - time() - 3600 : 3600;

        Cache::put("mailbox_token_{$this->providerName}", [
            'access_token' => $token->getToken(),
            'refresh_token' => $token->getRefreshToken(),
            'expires' => $token->getExpires(),
        ], $expiresIn);
    }

    protected function getAuthenticatedRequest(string $method, string $url, AccessToken $token)
    {
        return $this->provider->getAuthenticatedRequest($method, $url, $token);
    }
}
