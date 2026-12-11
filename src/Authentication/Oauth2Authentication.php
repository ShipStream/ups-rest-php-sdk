<?php

namespace ShipStream\Ups\Authentication;

use Jane\Component\OpenApiRuntime\Client\AuthenticationPlugin;
use ShipStream\Ups\Exception\AuthenticationException;

class Oauth2Authentication implements AuthenticationPlugin
{
    protected AuthenticationManager $authManager;

    public function __construct(AuthenticationManager $authManager)
    {
        $this->authManager = $authManager;
    }

    /**
     * @throws AuthenticationException
     */
    public function decorate(string $method, string $url, array &$options): void
    {
        $accessToken = $this->authManager->requestAccessToken();
        $options['headers']['Authorization'] = 'Bearer ' . $accessToken->getAccessToken();
    }

    public function getScope(): string
    {
        return 'oauth2';
    }
}
