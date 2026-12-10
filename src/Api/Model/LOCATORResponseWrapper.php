<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LOCATORResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for LocatorResponse.
     *
     * @var LocatorResponse
     */
    public LocatorResponse $locatorResponse;
    public function definedProperties(): array
    {
        return ['locatorResponse' => 'LocatorResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for LocatorResponse.
     *
     * @return LocatorResponse
     */
    public function getLocatorResponse(): LocatorResponse
    {
        return $this->locatorResponse;
    }
    /**
     * Container for LocatorResponse.
     *
     * @param LocatorResponse $locatorResponse
     *
     * @return self
     */
    public function setLocatorResponse(LocatorResponse $locatorResponse): self
    {
        $this->locatorResponse = $locatorResponse;
        return $this;
    }
}