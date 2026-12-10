<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ErrorResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ErrorResponseWrapper
     */
    public ErrorResponseWrapper $response;
    public function definedProperties(): array
    {
        return ['response' => 'response'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return ErrorResponseWrapper
     */
    public function getResponse(): ErrorResponseWrapper
    {
        return $this->response;
    }
    /**
     * @param ErrorResponseWrapper $response
     *
     * @return self
     */
    public function setResponse(ErrorResponseWrapper $response): self
    {
        $this->response = $response;
        return $this;
    }
}