<?php

namespace ShipStream\Ups;

use Psr\Http\Client\ClientInterface;
use ShipStream\Ups\Api\Client as ApiClient;
use ShipStream\Ups\Api\Runtime\Client\FormEncoder;
use ShipStream\Ups\Endpoint\AuthorizeClient;
use ShipStream\Ups\Authentication\AccessToken;
use ShipStream\Ups\Authentication\AuthenticationManager;
use ShipStream\Ups\Exception\AuthenticationException;
use ShipStream\Ups\Http\Psr18HttpClient;
use ShipStream\Ups\Model\AuthorizeClientResponse;
use ShipStream\Ups\Normalizer\CustomJaneObjectNormalizer;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\Serializer\Encoder\JsonDecode;
use Symfony\Component\Serializer\Encoder\JsonEncode;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class Client extends ApiClient
{
    protected AuthenticationManager $authManager;

    protected Config $config;

    /**
     * Set Config instance on the client. For internal use only.
     */
    public function setConfig(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Retrieve the Config object that was used to instantiate this client instance.
     */
    public function getConfig(): Config
    {
        return $this->config;
    }

    /**
     * Set Authentication Manager instance on the client. For internal use only.
     */
    public function setAuthManager(AuthenticationManager $authManager)
    {
        $this->authManager = $authManager;
    }

    /**
     * Exchange the authorization code acquired from UPS login redirection with an access token and cache it.
     *
     * @param string $code Authorization code obtained from the UPS login redirection request.
     * @throws AuthenticationException
     */
    public function exchangeAuthorizationCode(string $code)
    {
        $this->authManager->exchangeAuthorizationCode($code);
    }

    /**
     * Retrieve access token from the cache if it exists, otherwise tries to generate/refresh it.
     *
     * @param bool $skipCache Whether to ignore the cached access token if any and regenerate/refresh it.
     * @throws AuthenticationException
     */
    public function getAccessToken(bool $skipCache = false): AccessToken
    {
        return $this->authManager->requestAccessToken($skipCache);
    }

    /**
     * @inheritDoc
     *
     * @return AuthorizeClientResponse
     */
    public function authorizeClient(array $queryParameters)
    {
        return $this->executeEndpoint(new AuthorizeClient($queryParameters));
    }

    /**
     * Create a client without authentication or a base URL. Use ClientFactory::create() for a client ready to call the API.
     *
     * @param HttpClientInterface|ClientInterface|null $httpClient A Symfony or PSR-18 HTTP client. Defaults to a Symfony
     *        HTTP client that does not follow redirects.
     * @param array<callable(HttpClientInterface): HttpClientInterface> $additionalPlugins Decorators applied to the HTTP client in order.
     */
    public static function create(HttpClientInterface|ClientInterface|null $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = []): static
    {
        if ($httpClient === null) {
            // OAuth authorization answers with a redirect the SDK reads instead of following.
            $httpClient = HttpClient::create(['max_redirects' => 0]);
        } elseif ($httpClient instanceof ClientInterface) {
            $httpClient = new Psr18HttpClient($httpClient);
        }
        foreach ($additionalPlugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        // Use the custom object normalizer to override the generated normalizers
        $normalizers = [new ArrayDenormalizer(), new CustomJaneObjectNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new Serializer($normalizers, [
            new JsonEncoder(new JsonEncode(), new JsonDecode(['json_decode_associative' => true])),
            new FormEncoder(),
        ]);
        return new static($httpClient, $serializer);
    }
}
