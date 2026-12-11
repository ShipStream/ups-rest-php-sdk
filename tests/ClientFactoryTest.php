<?php

namespace Tests;

use Nyholm\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use ShipStream\Ups\Api\Exception\AddressValidationUnauthorizedException;
use ShipStream\Ups\Api\Exception\UnexpectedStatusCodeException;
use ShipStream\Ups\Api\Model\XAVRequest;
use ShipStream\Ups\Api\Model\XAVRequestAddressKeyFormat;
use ShipStream\Ups\Api\Model\XAVRequestRequest;
use ShipStream\Ups\Api\Model\XAVRequestWrapper;
use ShipStream\Ups\Client;
use ShipStream\Ups\ClientFactory;
use ShipStream\Ups\Config;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * @covers \ShipStream\Ups\ClientFactory
 * @covers \ShipStream\Ups\Client
 * @covers \ShipStream\Ups\Http\Psr18HttpClient
 * @covers \ShipStream\Ups\Http\Psr18Response
 */
final class ClientFactoryTest extends TestCase
{
    private const TOKEN_RESPONSE = [
        'client_id' => 'dummy_client_id',
        'access_token' => 'dummy_access_token',
        'expires_in' => '14399',
        'issued_at' => '1700000000000',
        'status' => 'approved',
    ];

    private const XAV_RESPONSE = [
        'XAVResponse' => [
            'Response' => ['ResponseStatus' => ['Code' => '1', 'Description' => 'Success']],
            'ValidAddressIndicator' => '',
            // UPS returns a single candidate as an object instead of a list
            'Candidate' => [
                'AddressKeyFormat' => [
                    'AddressLine' => '26601 ALISO CREEK RD',
                    'PoliticalDivision2' => 'ALISO VIEJO',
                    'PoliticalDivision1' => 'CA',
                    'PostcodePrimaryLow' => '92656',
                    'CountryCode' => 'US',
                ],
            ],
        ],
    ];

    /**
     * @dataProvider httpClients
     */
    public function testItAuthenticatesAndCallsTheApi(callable $createHttpClient)
    {
        $requests = [];
        $client = $this->createClient($createHttpClient(function (string $method, string $url, array $headers, string $body) use (&$requests) {
            $requests[] = compact('method', 'url', 'headers', 'body');
            return str_contains($url, '/security/v1/oauth/token')
                ? [200, json_encode(self::TOKEN_RESPONSE)]
                : [200, json_encode(self::XAV_RESPONSE)];
        }));

        $response = $client->addressValidation(1, 'v2', $this->createXavRequest(), ['maximumcandidatelistsize' => 1]);

        self::assertCount(2, $requests);
        [$token, $xav] = $requests;
        self::assertSame('POST', $token['method']);
        self::assertSame('https://wwwcie.ups.com/security/v1/oauth/token', $token['url']);
        self::assertSame('Basic ' . base64_encode('dummy_client_id:dummy_client_secret'), $token['headers']['authorization']);
        self::assertSame('grant_type=client_credentials', $token['body']);

        self::assertSame('POST', $xav['method']);
        self::assertSame('https://wwwcie.ups.com/api/addressvalidation/v2/1?maximumcandidatelistsize=1', $xav['url']);
        self::assertSame('Bearer dummy_access_token', $xav['headers']['authorization']);
        self::assertSame([
            'XAVRequest' => [
                'Request' => ['RequestOption' => '1'],
                'AddressKeyFormat' => [[
                    'AddressLine' => ['26601 Aliso Creek Road'],
                    'PoliticalDivision2' => 'Aliso Viejo',
                    'PoliticalDivision1' => 'CA',
                    'PostcodePrimaryLow' => '92656',
                    'CountryCode' => 'US',
                ]],
            ],
        ], json_decode($xav['body'], true));

        $xavResponse = $response->getXAVResponse();
        self::assertSame('1', $xavResponse->getResponse()->getResponseStatus()->getCode());
        self::assertSame('', $xavResponse->getValidAddressIndicator());
        self::assertNull($xavResponse->getNoCandidatesIndicator());
        self::assertFalse($xavResponse->isInitialized('noCandidatesIndicator'));
        self::assertCount(1, $xavResponse->getCandidate());
        $address = $xavResponse->getCandidate()[0]->getAddressKeyFormat()[0];
        self::assertSame(['26601 ALISO CREEK RD'], $address->getAddressLine());
        self::assertSame('92656', $address->getPostcodePrimaryLow());
    }

    /**
     * @dataProvider httpClients
     */
    public function testItThrowsTheOperationExceptionForAnErrorResponse(callable $createHttpClient)
    {
        $client = $this->createClient($createHttpClient(fn (string $method, string $url) => str_contains($url, '/security/')
            ? [200, json_encode(self::TOKEN_RESPONSE)]
            : [401, json_encode(['response' => ['errors' => [['code' => '250002', 'message' => 'Invalid Authentication Information.']]]])]
        ));

        try {
            $client->addressValidation(1, 'v2', $this->createXavRequest());
            self::fail('The error response did not throw.');
        } catch (AddressValidationUnauthorizedException $e) {
            $error = $e->getErrorResponse()->getResponse()->getErrors()[0];
            self::assertSame('250002', $error->getCode());
            self::assertSame('Invalid Authentication Information.', $error->getMessage());
            self::assertSame(401, $e->getResponse()->getStatusCode());
        }
    }

    /**
     * @dataProvider httpClients
     */
    public function testItThrowsAnUnexpectedStatusCodeExceptionForAnUndeclaredResponse(callable $createHttpClient)
    {
        $client = $this->createClient($createHttpClient(fn (string $method, string $url) => str_contains($url, '/security/')
            ? [200, json_encode(self::TOKEN_RESPONSE)]
            : [502, '<html>Bad Gateway</html>']
        ));

        $this->expectException(UnexpectedStatusCodeException::class);
        $this->expectExceptionCode(502);
        $client->addressValidation(1, 'v2', $this->createXavRequest());
    }

    public function testItReturnsTheRawResponseOfAnEndpoint()
    {
        $client = $this->createClient($this->psr18Client(fn (string $method, string $url) => str_contains($url, '/security/')
            ? [200, json_encode(self::TOKEN_RESPONSE)]
            : [503, '{"response":{"errors":[]}}']
        ));

        $response = $client->executeRawEndpoint(new \ShipStream\Ups\Api\Endpoint\VoidShipment('v1', '1ZISDE016691676846'));

        self::assertSame(503, $response->getStatusCode());
        self::assertSame('{"response":{"errors":[]}}', $response->getContent(false));
        self::assertSame(['application/json'], $response->getHeaders(false)['content-type']);
    }

    public function testItLetsAPsr18NetworkFailureThrough()
    {
        $networkError = new class ('Could not resolve host: wwwcie.ups.com') extends \RuntimeException implements NetworkExceptionInterface {
            public function getRequest(): RequestInterface
            {
                throw new \LogicException('Not used');
            }
        };
        $client = $this->createClient($this->psr18Client(function (string $method, string $url) use ($networkError) {
            if (str_contains($url, '/security/')) {
                return [200, json_encode(self::TOKEN_RESPONSE)];
            }
            throw $networkError;
        }));

        try {
            $client->addressValidation(1, 'v2', $this->createXavRequest());
            self::fail('The network failure did not throw.');
        } catch (NetworkExceptionInterface $e) {
            self::assertSame($networkError, $e);
        }
    }

    public static function httpClients(): array
    {
        return [
            'Symfony HTTP client' => [fn (callable $handler) => self::symfonyClient($handler)],
            'PSR-18 HTTP client' => [fn (callable $handler) => self::psr18Client($handler)],
        ];
    }

    /**
     * @param callable(string, string, array<string, string>, string): array{int, string} $handler
     */
    private static function symfonyClient(callable $handler): HttpClientInterface
    {
        return new MockHttpClient(function (string $method, string $url, array $options) use ($handler) {
            $headers = [];
            foreach ($options['headers'] as $line) {
                [$name, $value] = explode(': ', $line, 2);
                $headers[strtolower($name)] = $value;
            }
            [$status, $body] = $handler($method, $url, $headers, (string) ($options['body'] ?? ''));
            return new MockResponse($body, ['http_code' => $status, 'response_headers' => ['Content-Type' => 'application/json']]);
        });
    }

    /**
     * @param callable(string, string, array<string, string>, string): array{int, string} $handler
     */
    private static function psr18Client(callable $handler): ClientInterface
    {
        return new class ($handler) implements ClientInterface {
            public function __construct(private $handler)
            {
            }

            public function sendRequest(RequestInterface $request): \Psr\Http\Message\ResponseInterface
            {
                $headers = array_map(fn (array $values) => implode(', ', $values), array_change_key_case($request->getHeaders()));
                [$status, $body] = ($this->handler)($request->getMethod(), (string) $request->getUri(), $headers, (string) $request->getBody());
                return new Response($status, ['Content-Type' => 'application/json'], $body);
            }
        };
    }

    private function createClient(HttpClientInterface|ClientInterface $httpClient): Client
    {
        return ClientFactory::create(new Config([
            'use_testing_environment' => true,
            'client_id' => 'dummy_client_id',
            'client_secret' => 'dummy_client_secret',
        ]), null, $httpClient);
    }

    private function createXavRequest(): XAVRequestWrapper
    {
        $address = (new XAVRequestAddressKeyFormat())
            ->setAddressLine(['26601 Aliso Creek Road'])
            ->setPoliticalDivision2('Aliso Viejo')
            ->setPoliticalDivision1('CA')
            ->setPostcodePrimaryLow('92656')
            ->setCountryCode('US');

        return (new XAVRequestWrapper())->setXAVRequest((new XAVRequest())
            ->setRequest((new XAVRequestRequest())->setRequestOption('1'))
            ->setAddressKeyFormat([$address]));
    }
}
