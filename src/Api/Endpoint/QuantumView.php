<?php

namespace ShipStream\Ups\Api\Endpoint;

class QuantumView extends \ShipStream\Ups\Api\Runtime\Client\BaseEndpoint implements \ShipStream\Ups\Api\Runtime\Client\Endpoint
{
    protected $version;
    /**
    * Get Quantum View Response
    * @param string $version Version of API.
    
    Valid values:
    - v2
    * @param \ShipStream\Ups\Api\Model\QUANTUMVIEWRequestWrapper $requestBody
    */
    public function __construct(string $version, \ShipStream\Ups\Api\Model\QUANTUMVIEWRequestWrapper $requestBody)
    {
        $this->version = $version;
        $this->body = $requestBody;
    }
    use \ShipStream\Ups\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{version}'], [rawurlencode($this->version)], '/quantumview/{version}/events');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \ShipStream\Ups\Api\Model\QUANTUMVIEWRequestWrapper) {
            return [['Content-Type' => ['application/json']], \ShipStream\Ups\Api\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ShipStream\Ups\Api\Exception\QuantumViewBadRequestException
     * @throws \ShipStream\Ups\Api\Exception\QuantumViewUnauthorizedException
     * @throws \ShipStream\Ups\Api\Exception\QuantumViewForbiddenException
     * @throws \ShipStream\Ups\Api\Exception\QuantumViewTooManyRequestsException
     * @throws \ShipStream\Ups\Api\Exception\BadResponseException
     *
     * @return \ShipStream\Ups\Api\Model\QUANTUMVIEWResponseWrapper
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ShipStream\Ups\Api\Model\QUANTUMVIEWResponseWrapper', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\QuantumViewBadRequestException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\QuantumViewUnauthorizedException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\QuantumViewForbiddenException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\QuantumViewTooManyRequestsException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        throw new \ShipStream\Ups\Api\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return ['oauth2'];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}