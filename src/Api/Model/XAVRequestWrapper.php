<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var XAVRequest
     */
    public XAVRequest $xAVRequest;
    public function definedProperties(): array
    {
        return ['xAVRequest' => 'XAVRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return XAVRequest
     */
    public function getXAVRequest(): XAVRequest
    {
        return $this->xAVRequest;
    }
    /**
     * @param XAVRequest $xAVRequest
     *
     * @return self
     */
    public function setXAVRequest(XAVRequest $xAVRequest): self
    {
        $this->xAVRequest = $xAVRequest;
        return $this;
    }
}