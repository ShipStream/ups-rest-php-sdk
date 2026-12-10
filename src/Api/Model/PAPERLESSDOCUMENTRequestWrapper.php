<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PAPERLESSDOCUMENTRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Paperless Document API request container for push to Image Repository.
     *
     * @var PushToImageRepositoryRequest
     */
    public PushToImageRepositoryRequest $pushToImageRepositoryRequest;
    public function definedProperties(): array
    {
        return ['pushToImageRepositoryRequest' => 'PushToImageRepositoryRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Paperless Document API request container for push to Image Repository.
     *
     * @return PushToImageRepositoryRequest
     */
    public function getPushToImageRepositoryRequest(): PushToImageRepositoryRequest
    {
        return $this->pushToImageRepositoryRequest;
    }
    /**
     * Paperless Document API request container for push to Image Repository.
     *
     * @param PushToImageRepositoryRequest $pushToImageRepositoryRequest
     *
     * @return self
     */
    public function setPushToImageRepositoryRequest(PushToImageRepositoryRequest $pushToImageRepositoryRequest): self
    {
        $this->pushToImageRepositoryRequest = $pushToImageRepositoryRequest;
        return $this;
    }
}