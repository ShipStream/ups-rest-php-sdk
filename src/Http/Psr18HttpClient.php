<?php

namespace ShipStream\Ups\Http;

use Http\Discovery\Psr17FactoryDiscovery;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Symfony\Component\HttpClient\Chunk\DataChunk;
use Symfony\Component\HttpClient\Chunk\FirstChunk;
use Symfony\Component\HttpClient\Chunk\LastChunk;
use Symfony\Component\HttpClient\Response\ResponseStream;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;

/**
 * Sends the requests of the generated client through a PSR-18 HTTP client.
 *
 * Requests are sent synchronously by request(), and an exception of the PSR-18 client, such as
 * a connection failure, is thrown from there unchanged, as earlier versions of the SDK did, rather
 * than as a Symfony TransportException. Only the "headers", "body" and "query" request options
 * are supported; redirects, timeouts, proxies and the like are up to the PSR-18 client.
 */
class Psr18HttpClient implements HttpClientInterface
{
    private RequestFactoryInterface $requestFactory;

    private StreamFactoryInterface $streamFactory;

    public function __construct(
        private readonly ClientInterface $client,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
    ) {
        $this->requestFactory = $requestFactory ?? Psr17FactoryDiscovery::findRequestFactory();
        $this->streamFactory = $streamFactory ?? Psr17FactoryDiscovery::findStreamFactory();
    }

    /**
     * @throws ClientExceptionInterface when the PSR-18 client fails to send the request
     */
    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        $request = $this->createRequest($method, $url, $options);

        return new Psr18Response($request, $this->client->sendRequest($request));
    }

    public function stream(ResponseInterface|iterable $responses, ?float $timeout = null): ResponseStreamInterface
    {
        if ($responses instanceof ResponseInterface) {
            $responses = [$responses];
        }

        return new ResponseStream((static function () use ($responses) {
            foreach ($responses as $response) {
                if ( ! $response instanceof Psr18Response) {
                    throw new \TypeError(sprintf('"%s::stream()" expects responses that it created, "%s" given.', self::class, get_debug_type($response)));
                }
                $content = $response->getContent(false);
                yield $response => new FirstChunk();
                if ($content !== '') {
                    yield $response => new DataChunk(0, $content);
                }
                yield $response => new LastChunk(strlen($content));
            }
        })());
    }

    public function withOptions(array $options): static
    {
        return clone $this;
    }

    private function createRequest(string $method, string $url, array $options): RequestInterface
    {
        if ( ! empty($options['query'])) {
            $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($options['query'], '', '&', PHP_QUERY_RFC3986);
        }
        $request = $this->requestFactory->createRequest($method, $url);

        foreach ($options['headers'] ?? [] as $name => $value) {
            // Symfony also accepts a list of "Name: value" lines
            if (is_int($name)) {
                [$name, $value] = array_map('trim', explode(':', $value, 2));
            }
            $request = $request->withAddedHeader($name, $value);
        }

        $body = $options['body'] ?? '';
        if (is_resource($body)) {
            $request = $request->withBody($this->streamFactory->createStreamFromResource($body));
        } elseif (is_array($body)) {
            $request = $request->withBody($this->streamFactory->createStream(http_build_query($body, '', '&')));
            if ( ! $request->hasHeader('Content-Type')) {
                $request = $request->withHeader('Content-Type', 'application/x-www-form-urlencoded');
            }
        } elseif ( ! is_string($body)) {
            throw new \InvalidArgumentException(sprintf('"%s" only sends a string, array or resource body, "%s" given.', self::class, get_debug_type($body)));
        } elseif ($body !== '') {
            $request = $request->withBody($this->streamFactory->createStream($body));
        }

        return $request;
    }
}
