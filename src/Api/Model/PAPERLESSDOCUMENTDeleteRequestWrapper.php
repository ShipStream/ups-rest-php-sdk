<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PAPERLESSDOCUMENTDeleteRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Paperless Document API Request container for deleting user created forms.
     *
     * @var DeleteRequest
     */
    public DeleteRequest $deleteRequest;
    public function definedProperties(): array
    {
        return ['deleteRequest' => 'DeleteRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Paperless Document API Request container for deleting user created forms.
     *
     * @return DeleteRequest
     */
    public function getDeleteRequest(): DeleteRequest
    {
        return $this->deleteRequest;
    }
    /**
     * Paperless Document API Request container for deleting user created forms.
     *
     * @param DeleteRequest $deleteRequest
     *
     * @return self
     */
    public function setDeleteRequest(DeleteRequest $deleteRequest): self
    {
        $this->deleteRequest = $deleteRequest;
        return $this;
    }
}