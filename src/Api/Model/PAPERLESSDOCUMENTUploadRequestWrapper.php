<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PAPERLESSDOCUMENTUploadRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Paperless Document API Request container for uploading User Created Forms.
     *
     * @var UploadRequest
     */
    public UploadRequest $uploadRequest;
    public function definedProperties(): array
    {
        return ['uploadRequest' => 'UploadRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Paperless Document API Request container for uploading User Created Forms.
     *
     * @return UploadRequest
     */
    public function getUploadRequest(): UploadRequest
    {
        return $this->uploadRequest;
    }
    /**
     * Paperless Document API Request container for uploading User Created Forms.
     *
     * @param UploadRequest $uploadRequest
     *
     * @return self
     */
    public function setUploadRequest(UploadRequest $uploadRequest): self
    {
        $this->uploadRequest = $uploadRequest;
        return $this;
    }
}