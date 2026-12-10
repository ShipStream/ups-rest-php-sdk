<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PAPERLESSDOCUMENTDeleteResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Paperless Document API response container for delete request.
     *
     * @var DeleteResponse
     */
    public DeleteResponse $deleteResponse;
    public function definedProperties(): array
    {
        return ['deleteResponse' => 'DeleteResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Paperless Document API response container for delete request.
     *
     * @return DeleteResponse
     */
    public function getDeleteResponse(): DeleteResponse
    {
        return $this->deleteResponse;
    }
    /**
     * Paperless Document API response container for delete request.
     *
     * @param DeleteResponse $deleteResponse
     *
     * @return self
     */
    public function setDeleteResponse(DeleteResponse $deleteResponse): self
    {
        $this->deleteResponse = $deleteResponse;
        return $this;
    }
}