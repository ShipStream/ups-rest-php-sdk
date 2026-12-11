<?php

namespace ShipStream\Ups\Http;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface as PsrResponseInterface;
use Symfony\Component\HttpClient\Exception\ClientException;
use Symfony\Component\HttpClient\Exception\JsonException;
use Symfony\Component\HttpClient\Exception\RedirectionException;
use Symfony\Component\HttpClient\Exception\ServerException;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * A Symfony HttpClient response backed by the PSR-7 response of a PSR-18 client.
 */
class Psr18Response implements ResponseInterface
{
    private ?string $content = null;

    private float $startTime;

    public function __construct(
        private readonly RequestInterface $request,
        private readonly PsrResponseInterface $response,
    ) {
        $this->startTime = microtime(true);
    }

    public function getPsrResponse(): PsrResponseInterface
    {
        return $this->response;
    }

    public function getStatusCode(): int
    {
        return $this->response->getStatusCode();
    }

    public function getHeaders(bool $throw = true): array
    {
        $headers = [];
        foreach ($this->response->getHeaders() as $name => $values) {
            $headers[strtolower($name)] = array_merge($headers[strtolower($name)] ?? [], $values);
        }
        if ($throw) {
            $this->checkStatusCode();
        }

        return $headers;
    }

    public function getContent(bool $throw = true): string
    {
        if ($this->content === null) {
            $body = $this->response->getBody();
            if ($body->isSeekable()) {
                $body->rewind();
            }
            $this->content = $body->getContents();
        }
        if ($throw) {
            $this->checkStatusCode();
        }

        return $this->content;
    }

    public function toArray(bool $throw = true): array
    {
        $content = $this->getContent($throw);
        if ($content === '') {
            throw new JsonException('Response body is empty.');
        }
        try {
            $data = json_decode($content, true, 512, JSON_BIGINT_AS_STRING | JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new JsonException($e->getMessage() . sprintf(' for "%s".', $this->request->getUri()), $e->getCode());
        }
        if ( ! is_array($data)) {
            throw new JsonException(sprintf('JSON content was expected to decode to an array, "%s" returned for "%s".', get_debug_type($data), $this->request->getUri()));
        }

        return $data;
    }

    public function cancel(): void
    {
    }

    public function getInfo(?string $type = null): mixed
    {
        $info = [
            'canceled' => false,
            'error' => null,
            'http_code' => $this->response->getStatusCode(),
            'http_method' => $this->request->getMethod(),
            'redirect_count' => 0,
            'redirect_url' => null,
            'response_headers' => $this->rawHeaders(),
            'start_time' => $this->startTime,
            'url' => (string) $this->request->getUri(),
            'user_data' => null,
        ];

        return $type === null ? $info : ($info[$type] ?? null);
    }

    private function checkStatusCode(): void
    {
        $status = $this->getStatusCode();
        if ($status >= 500) {
            throw new ServerException($this);
        }
        if ($status >= 400) {
            throw new ClientException($this);
        }
        if ($status >= 300) {
            throw new RedirectionException($this);
        }
    }

    /**
     * @return list<string>
     */
    private function rawHeaders(): array
    {
        $lines = [rtrim(sprintf('HTTP/%s %d %s', $this->response->getProtocolVersion(), $this->response->getStatusCode(), $this->response->getReasonPhrase()))];
        foreach ($this->response->getHeaders() as $name => $values) {
            foreach ($values as $value) {
                $lines[] = "$name: $value";
            }
        }

        return $lines;
    }
}
