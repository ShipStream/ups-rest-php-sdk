# UPS REST PHP SDK

A PHP SDK for the UPS REST API, brought to you by [ShipStream](https://shipstream.io).

## Installation

```shell
composer require shipstream/ups-rest-php-sdk
```

**Note:** The latest version supports PHP 8.3 or above. For PHP 8.1 and 8.2, use the `^2.0` version constraint, and for PHP 7.4 use `^1.0`. See [Upgrading from 2.x](#upgrading-from-2x) when moving to 3.0.

## Basic Usage

Create a UPS Client instance using a configuration object:

```php
$config = new \ShipStream\Ups\Config([
    // Whether to send the requests to the UPS Customer Integration Environment instead of the production environment.
    // Optional, defaults to false.
    'use_testing_environment' => true,
    // The grant type to use for obtaining an access token. Available options: 'client_credentials', 'authorization_code'.
    // Optional, defaults to 'client_credentials'.
    'grant_type' => \ShipStream\Ups\Config::GRANT_TYPE_CLIENT_CREDENTIALS,
    // Your Client ID obtained from UPS Developer portal.
    'client_id' => 'your_client_id',
    // Your Client Secret obtained from UPS Developer portal.
    'client_secret' => 'your_client_secret',
    // The URL to redirect to after authenticating with UPS using Authorization Code flow.
    // Required only when using Authorization Code flow, defaults to an empty string.
    'redirect_uri' => 'https://example.com/oauth/callback',
]);

$client = \ShipStream\Ups\ClientFactory::create($config);
```

The Client object contains methods for every endpoint available in the [UPS OpenAPI definition files](./openapi) with 
PHPDoc comments that describe the parameters and return types, as well as any thrown exceptions. 
Method names for each endpoint is based on the `operationId` property of the OpenAPI specification.

Here's an example using the Tracking API:

```php
try {
    $response = $client->getSingleTrackResponseUsingGET('1ZXXXXXXXXXXXXXXXX', $queryParams = [], $headers = [
        'transId' => 'Track-1ZXXXXXXXXXXXXXXXX-'.time(),
        'transactionSrc' => 'testing'
    ]);
    // Do something with the response
} catch (
    \ShipStream\Ups\Api\Exception\GetSingleTrackResponseUsingGETNotFoundException |
    \ShipStream\Ups\Api\Exception\GetSingleTrackResponseUsingGETBadRequestException |
    \ShipStream\Ups\Api\Exception\GetSingleTrackResponseUsingGETInternalServerErrorException |
    \ShipStream\Ups\Api\Exception\GetSingleTrackResponseUsingGETServiceUnavailableException $e
) {
    $errors = $e->getErrorResponse()->getResponse()->getErrors();
    $errors = array_map(fn ($error) => $error->getMessage(), $errors);
    echo 'Error: '.implode(' - ', $errors)."\n";
} catch (\ShipStream\Ups\Api\Exception\UnexpectedStatusCodeException $e) {
    echo "Unexpected response received from UPS: {$e->getMessage()}\n";
} catch (\ShipStream\Ups\Exception\AuthenticationException $e) {
    echo "Authentication error: {$e->getMessage()}\n";
}
```

## Authentication

### Client Credentials

Using Client Credentials flow works out of the box and requires no additional steps as the access token generation and refresh is handled internally.

### Authorization Code

To start using the Authorization Code flow set `grant_type` config to `Config::GRANT_TYPE_AUTHORIZATION_CODE`, then call the `authorizeClient` endpoint 
and redirect the user to the returned login URL:

```php
$response = $client->authorizeClient([
    'client_id' => $client->getConfig()->getClientId(),
    'redirect_uri' => $client->getConfig()->getRedirectUri(),
    'response_type' => 'code'
]);

// Redirect the user to the login page
header('Location: ' . $response->getLocation());
```

The user will be redirected back to your app after login with the authorization code that will be used to generate an access token:

```php
$client->exchangeAuthorizationCode($_GET['code']);
```

The access token refresh will be handled internally so long that the refresh token is still valid. 
You can check if the client is authenticated at any time by calling `$client->getAccessToken()` which attempts to retrieve 
the access token from the cache and refresh it if it has already expired, otherwise it throws an `AuthenticationException`.

#### Preventing race conditions when refreshing expired tokens

When multiple PHP processes attempt to call an endpoint while the access token is expired, a race condition may occur resulting in one process refreshing the token successfully, while the other processes will fail with `Invalid Refresh Token` or a similar error. To help prevent this, locking can be enabled by passing a fourth argument to Client factory that can be any class implementing the [`AccessTokenLock`](./src/Authentication/AccessTokenLock.php) interface. A built-in implementation called [`FileAccessTokenLock`](./src/Authentication/FileAccessTokenLock.php) is provided for convenience, it takes a writable file path and uses it for locking. Example:

```php
$client = \ShipStream\Ups\ClientFactory::create(
    $config,
    null,
    null,
    new \ShipStream\Ups\Authentication\FileAccessTokenLock('/tmp/ups-sdk-token.lock')
);
```

### Caching Access Tokens

The library uses an in-memory cache for access tokens by default which is useful when doing quick tests, but for a production 
environment you'd want to use something like Redis or a filesystem cache to avoid doing round trips to generate an access token on every request.
To achieve this, the Client factory accepts a second parameter which can be any object that implements the [`AccessTokenCache`](./src/Authentication/AccessTokenCache.php) interface.
For example, a Redis implementation could look like this:

```php
class RedisAccessTokenCache implements \ShipStream\Ups\Authentication\AccessTokenCache
{
    private $predis;

    public function __construct(\Predis\Client $predis)
    {
        $this->predis = $predis;
    }
    public function save(\ShipStream\Ups\Authentication\AccessToken $accessToken)
    {
        $clientId = $accessToken->getClientId();
        $accessTokenKey = "access_token:$clientId";
        $this->predis->set($accessTokenKey, serialize($accessToken));
    }
    public function retrieve(string $clientId): ?\ShipStream\Ups\Authentication\AccessToken
    {
        $accessTokenKey = "access_token:$clientId";
        $cachedAccessToken = $this->predis->get($accessTokenKey);
        if ($cachedAccessToken !== false) {
            return unserialize($cachedAccessToken, ['allowed_classes' => [\ShipStream\Ups\Authentication\AccessToken::class]]);
        }
        return null;
    }
}
$client = \ShipStream\Ups\ClientFactory::create($config, new RedisAccessTokenCache(new \Predis\Client()));
```

## Using a custom HTTP Client

By default the SDK sends requests with [Symfony HttpClient](https://symfony.com/doc/current/http_client.html), configured not to follow redirects.
If you wish to customize how HTTP requests are made, perhaps for logging or to add additional headers, the Client factory supports
a third parameter that can be a Symfony `HttpClientInterface` or any HTTP Client that implements the [PSR-18](https://www.php-fig.org/psr/psr-18/) standard. E.g.:

```php
$client = \ShipStream\Ups\ClientFactory::create($config, null, \Symfony\Component\HttpClient\HttpClient::create(['timeout' => 30, 'max_redirects' => 0]));
// or
$client = \ShipStream\Ups\ClientFactory::create($config, null, new \GuzzleHttp\Client(['http_errors' => false, 'allow_redirects' => false]));
```

The HTTP Client **must not** throw exceptions for 4xx and 5xx responses, as those should be handled by the SDK, and should not follow
redirects, as the `authorizeClient` endpoint returns the UPS login URL in a redirect response.

A PSR-18 client needs a [PSR-17](https://www.php-fig.org/psr/psr-17/) factory implementation installed, such as `guzzlehttp/psr7` or `nyholm/psr7`.
Its requests are sent synchronously, and its exceptions, such as a connection failure, are thrown unchanged by the client method.

## Raw responses

To read the HTTP response of an endpoint yourself instead of the model the SDK builds from it, pass the endpoint to `executeRawEndpoint()`:

```php
$response = $client->executeRawEndpoint(new \ShipStream\Ups\Api\Endpoint\VoidShipment('v1', $shipmentIdentificationNumber));
$status = $response->getStatusCode();
$body = $response->getContent(false); // false: return the body of 4xx and 5xx responses instead of throwing
```

The response is a Symfony `ResponseInterface`. With a PSR-18 client it is a `ShipStream\Ups\Http\Psr18Response`, whose `getPsrResponse()` returns the PSR-7 response.

## Upgrading from 2.x

Version 3.0 generates the API classes with Jane 8, which sends requests through Symfony HttpClient instead of HTTPlug.

- PHP 8.3 or above is required.
- The `$fetch` argument of the client methods and the `Client::FETCH_OBJECT` and `Client::FETCH_RESPONSE` constants are gone. Use `executeRawEndpoint()` for the raw response, see [Raw responses](#raw-responses).
- The `getResponse()` method of the API exceptions returns a Symfony `ResponseInterface` instead of a PSR-7 response. Read the body with `getContent(false)`.
- A response with an undocumented status code throws `ShipStream\Ups\Api\Exception\BadResponseException`, which extends the `UnexpectedStatusCodeException` thrown before, so existing `catch` blocks still apply.
- `Client::create()` and `ClientFactory::create()` accept a Symfony `HttpClientInterface` as well as a PSR-18 client, and `php-http/curl-client` is no longer installed. Client plugins are HTTP client decorators: callables that take and return a Symfony `HttpClientInterface`, instead of HTTPlug plugins. `AddBaseUrlPlugin` takes the base URL as a string.
- Models keep their getters, setters and `isInitialized()`, and also expose their values as public typed properties. A property with a default value in the API definition counts as initialized.
- Models no longer extend `\ArrayObject`. They still support array access, `foreach` and `count()` over their properties and the additional properties UPS returns.

## Development

The classes under the `ShipStream\Ups\Api` namespace are all generated using [janephp](https://jane.readthedocs.io/en/latest/index.html).
Run `composer install`, then the `generate.sh` script to regenerate them. It needs Docker and PHP 8.3 or above, and works on amd64 and arm64.

The script merges the definitions in [`openapi/`](./openapi) into `openapi.yaml`, generates the classes with Jane, then adds the model getters and
setters with [`tools/generate-model-accessors.php`](./tools/generate-model-accessors.php). Fix a UPS definition by editing its file in `openapi/`
and regenerating, never by editing the generated classes, so the fix survives the next generation. Responses that don't match their definition,
such as a single object where the definition has a list, are handled by the normalizers under [`src/Normalizer`](./src/Normalizer).
