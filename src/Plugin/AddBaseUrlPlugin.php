<?php

namespace ShipStream\Ups\Plugin;

use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;

/**
 * Add API base URL to the request.
 *
 * Pass an instance as a client plugin: the client applies it to its HTTP client through __invoke().
 */
class AddBaseUrlPlugin implements HttpClientInterface
{
    private string $scheme;

    private string $host;

    private ?int $port;

    private string $basePath;

    public function __construct(string $baseUrl, private readonly ?HttpClientInterface $httpClient = null)
    {
        $parts = parse_url($baseUrl);
        if ( ! is_array($parts) || ! isset($parts['scheme'], $parts['host'])) {
            throw new \InvalidArgumentException(sprintf('Invalid base URL "%s": an absolute URL with a scheme and a host is required.', $baseUrl));
        }
        $this->scheme = $parts['scheme'];
        $this->host = $parts['host'];
        $this->port = $parts['port'] ?? null;
        $this->basePath = rtrim($parts['path'] ?? '', '/');
    }

    public function __invoke(HttpClientInterface $httpClient): self
    {
        return new self($this->getBaseUrl(), $httpClient);
    }

    public function getBaseUrl(): string
    {
        return $this->scheme . '://' . $this->host . ($this->port !== null ? ':' . $this->port : '') . $this->basePath;
    }

    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        return $this->inner()->request($method, $this->resolveUrl($url), $options);
    }

    public function stream(ResponseInterface|iterable $responses, ?float $timeout = null): ResponseStreamInterface
    {
        return $this->inner()->stream($responses, $timeout);
    }

    public function withOptions(array $options): static
    {
        return new static($this->getBaseUrl(), $this->inner()->withOptions($options));
    }

    private function resolveUrl(string $url): string
    {
        $parts = parse_url($url);
        $path = $parts['path'] ?? '';
        if ($path === '' || $path[0] !== '/') {
            $path = '/' . $path;
        }

        // Don't append base path for OAuth requests
        if ( ! preg_match('/^\/security/', $path) && ! str_starts_with($path, $this->basePath . '/')) {
            $path = $this->basePath . $path;
        }

        $resolved = $this->scheme . '://' . $this->host . ($this->port !== null ? ':' . $this->port : '') . $path;
        if (isset($parts['query']) && $parts['query'] !== '') {
            $resolved .= '?' . $parts['query'];
        }

        return $resolved;
    }

    private function inner(): HttpClientInterface
    {
        return $this->httpClient ?? throw new \LogicException(sprintf('Apply "%s" to an HTTP client through __invoke() before use.', self::class));
    }
}
