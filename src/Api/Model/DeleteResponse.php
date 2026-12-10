<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DeleteResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response container.
     *
     * @var DeleteResponseResponse
     */
    public DeleteResponseResponse $response;
    public function definedProperties(): array
    {
        return ['response' => 'Response'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response container.
     *
     * @return DeleteResponseResponse
     */
    public function getResponse(): DeleteResponseResponse
    {
        return $this->response;
    }
    /**
     * Response container.
     *
     * @param DeleteResponseResponse $response
     *
     * @return self
     */
    public function setResponse(DeleteResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
}