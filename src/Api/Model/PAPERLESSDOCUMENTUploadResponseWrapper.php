<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PAPERLESSDOCUMENTUploadResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Paperless Document API Response Container for upload request.
     *
     * @var UploadResponse
     */
    public UploadResponse $uploadResponse;
    public function definedProperties(): array
    {
        return ['uploadResponse' => 'UploadResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Paperless Document API Response Container for upload request.
     *
     * @return UploadResponse
     */
    public function getUploadResponse(): UploadResponse
    {
        return $this->uploadResponse;
    }
    /**
     * Paperless Document API Response Container for upload request.
     *
     * @param UploadResponse $uploadResponse
     *
     * @return self
     */
    public function setUploadResponse(UploadResponse $uploadResponse): self
    {
        $this->uploadResponse = $uploadResponse;
        return $this;
    }
}