<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTPICKUPResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Pickup Response Container.
     *
     * @var FreightPickupResponse
     */
    public FreightPickupResponse $freightPickupResponse;
    public function definedProperties(): array
    {
        return ['freightPickupResponse' => 'FreightPickupResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Pickup Response Container.
     *
     * @return FreightPickupResponse
     */
    public function getFreightPickupResponse(): FreightPickupResponse
    {
        return $this->freightPickupResponse;
    }
    /**
     * Freight Pickup Response Container.
     *
     * @param FreightPickupResponse $freightPickupResponse
     *
     * @return self
     */
    public function setFreightPickupResponse(FreightPickupResponse $freightPickupResponse): self
    {
        $this->freightPickupResponse = $freightPickupResponse;
        return $this;
    }
}