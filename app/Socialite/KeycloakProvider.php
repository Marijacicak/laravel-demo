<?php

namespace App\Socialite;

use GuzzleHttp\RequestOptions;
use SocialiteProviders\Keycloak\Provider;

class KeycloakProvider extends Provider
{
    public static function additionalConfigKeys()
    {
        return ['base_url', 'realms', 'internal_base_url'];
    }

    protected function getInternalBaseUrl()
    {
        $internalUrl = $this->getConfig('internal_base_url');

        if ($internalUrl) {
            return rtrim(rtrim($internalUrl, '/').'/realms/'.$this->getConfig('realms', 'master'), '/');
        }

        return $this->getBaseUrl();
    }

    protected function getTokenUrl()
    {
        return $this->getInternalBaseUrl().'/protocol/openid-connect/token';
    }

    protected function getUserByToken($token)
    {
        $response = $this->getHttpClient()->get($this->getInternalBaseUrl().'/protocol/openid-connect/userinfo', [
            RequestOptions::HEADERS => [
                'Authorization' => 'Bearer '.$token,
            ],
        ]);

        return json_decode((string) $response->getBody(), true);
    }
}
