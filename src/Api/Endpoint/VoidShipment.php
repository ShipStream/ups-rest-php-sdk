<?php

namespace ShipStream\Ups\Api\Endpoint;

class VoidShipment extends \ShipStream\Ups\Api\Runtime\Client\BaseEndpoint implements \ShipStream\Ups\Api\Runtime\Client\Endpoint
{
    protected $version;
    protected $shipmentidentificationnumber;
    /**
    * The Void Shipping API is used to cancel the previously scheduled shipment
    * @param string $version API Version
    
    Valid values:
    - v2403
    * @param string $shipmentidentificationnumber The shipment's identification number 
    Alpha-numeric. Must pass 1Z rules. Must be 
    upper case. Length 18
    * @param array{
    *    "trackingnumber"?: string, //The package's tracking number. You may have
    *                               //up to 20 different tracking numbers listed.
    *                               //If more than one tracking number, pass this
    *                               //value as: trackingnumber=
    *                               //["1ZISUS010330563105","1ZISUS01033056310
    *                               //8"] with a coma separating each number.
    *                               //Alpha-numeric. Must pass 1Z rules. Must be
    *                               //upper case. Length 18
    * } $queryParameters
    * @param array{
    *    "transId"?: string, //An identifier unique to the request. Length 32
    *    "transactionSrc"?: string, //An identifier of the client/source application that is making the request.Length 512
    * } $headerParameters
    */
    public function __construct(string $version, string $shipmentidentificationnumber, array $queryParameters = [], array $headerParameters = [])
    {
        $this->version = $version;
        $this->shipmentidentificationnumber = $shipmentidentificationnumber;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \ShipStream\Ups\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{version}', '{shipmentidentificationnumber}'], [rawurlencode($this->version), rawurlencode($this->shipmentidentificationnumber)], '/shipments/{version}/void/cancel/{shipmentidentificationnumber}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['trackingnumber']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('trackingnumber', ['string']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['transId', 'transactionSrc']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['transactionSrc' => 'testing']);
        $optionsResolver->addAllowedTypes('transId', ['string']);
        $optionsResolver->addAllowedTypes('transactionSrc', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \ShipStream\Ups\Api\Exception\VoidShipmentBadRequestException
     * @throws \ShipStream\Ups\Api\Exception\VoidShipmentUnauthorizedException
     * @throws \ShipStream\Ups\Api\Exception\VoidShipmentForbiddenException
     * @throws \ShipStream\Ups\Api\Exception\VoidShipmentTooManyRequestsException
     * @throws \ShipStream\Ups\Api\Exception\BadResponseException
     *
     * @return \ShipStream\Ups\Api\Model\VOIDSHIPMENTResponseWrapper
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $serializer->deserialize($body, 'ShipStream\Ups\Api\Model\VOIDSHIPMENTResponseWrapper', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\VoidShipmentBadRequestException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\VoidShipmentUnauthorizedException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (403 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\VoidShipmentForbiddenException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \ShipStream\Ups\Api\Exception\VoidShipmentTooManyRequestsException($serializer->deserialize($body, 'ShipStream\Ups\Api\Model\ErrorResponse', 'json'), $response);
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