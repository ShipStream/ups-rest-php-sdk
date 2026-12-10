<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * XAV Response Container.
     *
     * @var XAVResponse
     */
    public XAVResponse $xAVResponse;
    public function definedProperties(): array
    {
        return ['xAVResponse' => 'XAVResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * XAV Response Container.
     *
     * @return XAVResponse
     */
    public function getXAVResponse(): XAVResponse
    {
        return $this->xAVResponse;
    }
    /**
     * XAV Response Container.
     *
     * @param XAVResponse $xAVResponse
     *
     * @return self
     */
    public function setXAVResponse(XAVResponse $xAVResponse): self
    {
        $this->xAVResponse = $xAVResponse;
        return $this;
    }
}