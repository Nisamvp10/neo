<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class GoogleAuth extends BaseConfig
{
    public string $clientId = '';
    public string $clientSecret = '';
    public string $redirectUri = '';

    public function __construct()
    {
        parent::__construct();

        $this->clientId     = trim((string) env('google.clientId', ''));
        $this->clientSecret = trim((string) env('google.clientSecret', ''));
        $this->redirectUri  = trim((string) env('google.redirectUri', ''));
    }

    public function getRedirectUri(): string
    {
        if ($this->redirectUri !== '') {
            return $this->redirectUri;
        }

        return base_url('auth/google/callback');
    }

    public function isConfigured(): bool
    {
        return $this->clientId !== '';
    }

    public function isOAuthRedirectConfigured(): bool
    {
        return $this->clientId !== '' && $this->clientSecret !== '';
    }
}
