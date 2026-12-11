<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LOCATORRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * N/A
     *
     * @var LocatorRequest
     */
    public LocatorRequest $locatorRequest;
    public function definedProperties(): array
    {
        return ['locatorRequest' => 'LocatorRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * N/A
     *
     * @return LocatorRequest
     */
    public function getLocatorRequest(): LocatorRequest
    {
        return $this->locatorRequest;
    }
    /**
     * N/A
     *
     * @param LocatorRequest $locatorRequest
     *
     * @return self
     */
    public function setLocatorRequest(LocatorRequest $locatorRequest): self
    {
        $this->locatorRequest = $locatorRequest;
        return $this;
    }
}