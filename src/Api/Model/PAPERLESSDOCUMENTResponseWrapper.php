<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PAPERLESSDOCUMENTResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Paperless Document API response container for Push To Image Repository request.
     *
     * @var PushToImageRepositoryResponse
     */
    public PushToImageRepositoryResponse $pushToImageRepositoryResponse;
    public function definedProperties(): array
    {
        return ['pushToImageRepositoryResponse' => 'PushToImageRepositoryResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Paperless Document API response container for Push To Image Repository request.
     *
     * @return PushToImageRepositoryResponse
     */
    public function getPushToImageRepositoryResponse(): PushToImageRepositoryResponse
    {
        return $this->pushToImageRepositoryResponse;
    }
    /**
     * Paperless Document API response container for Push To Image Repository request.
     *
     * @param PushToImageRepositoryResponse $pushToImageRepositoryResponse
     *
     * @return self
     */
    public function setPushToImageRepositoryResponse(PushToImageRepositoryResponse $pushToImageRepositoryResponse): self
    {
        $this->pushToImageRepositoryResponse = $pushToImageRepositoryResponse;
        return $this;
    }
}