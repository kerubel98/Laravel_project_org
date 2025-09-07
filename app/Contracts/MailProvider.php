<?php

namespace App\Contracts;

use League\OAuth2\Client\Token\AccessToken;

interface MailProvider
{
    public function getAuthUrl(): string;
    public function getAccessToken(string $code): AccessToken;
    public function refreshToken(AccessToken $token): AccessToken;
    public function getEmails(int $limit = 10): array;
    public function getTokenData(): ?array;
}
