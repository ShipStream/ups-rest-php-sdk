<?php

namespace ShipStream\Ups\Api\Endpoint;

class PushToImageRepository extends \ShipStream\Ups\Api\Runtime\Client\BaseEndpoint implements \ShipStream\Ups\Api\Runtime\Client\Endpoint
{
    protected $version;
    /**
    * The Paperless Document API web service allows the users to upload their own customized trade documents for customs clearance to Forms History.
    * @param string $version Version of API
    
    Valid values:
    - v2
    * @param \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTRequestWrapper $requestBody
    * @param array{
    *    "transId"?: string, //An identifier unique to the request. Length 32
    *    "transactionSrc"?: string, //An identifier of the client/source application that is making the request.Length 512
    *    "ShipperNumber": string, //Shipper Number
    * } $headerParameters
    */
    public function __construct(string $version, \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTRequestWrapper $requestBody, array $headerParameters)
    {
        $this->version = $version;
        $this->body = $requestBody;
        $this->headerParameters = $headerParameters;
    }
    use \ShipStream\Ups\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{version}'], [rawurlencode($this->version)], '/paperlessdocuments/{version}/image');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTRequestWrapper) {
            return [['Content-Type' => ['application/json']], \ShipStream\Ups\Api\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['transId', 'transactionSrc', 'ShipperNumber']);
        $optionsResolver->setRequired(['ShipperNumber']);
        $optionsResolver->setDefaults(['transactionSrc' => 'testing']);
        $optionsResolver->addAllowedTypes('transId', ['string']);
        $optionsResolver->addAllowedTypes('transactionSrc', ['string']);
        $optionsResolver->addAllowedTypes('ShipperNumber', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ShipStream\Ups\Api\Exception\PushToImageRepositoryBadRequestException
     * @throws \ShipStream\Ups\Api\Exception\PushToImageRepositoryUnauthorizedException
     * @throws \ShipStream\Ups\Api\Exception\PushToImageRepositoryForbiddenException
     * @throws \ShipStream\Ups\Api\Exception\PushToImageRepositoryTooManyRequestsException
     * @throws \ShipStream\Ups\Api\Exception\BadResponseException
     *
     * @return \ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTResponseWrapper
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ShipStream\Ups\Api\Model\PAPERLESSDOCUMENTResponseWrapper', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\PushToImageRepositoryBadRequestException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\PushToImageRepositoryUnauthorizedException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\PushToImageRepositoryForbiddenException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\PushToImageRepositoryTooManyRequestsException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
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