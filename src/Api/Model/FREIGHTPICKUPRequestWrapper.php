<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTPICKUPRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var FreightPickupRequest
     */
    public FreightPickupRequest $freightPickupRequest;
    public function definedProperties(): array
    {
        return ['freightPickupRequest' => 'FreightPickupRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return FreightPickupRequest
     */
    public function getFreightPickupRequest(): FreightPickupRequest
    {
        return $this->freightPickupRequest;
    }
    /**
     * @param FreightPickupRequest $freightPickupRequest
     *
     * @return self
     */
    public function setFreightPickupRequest(FreightPickupRequest $freightPickupRequest): self
    {
        $this->freightPickupRequest = $freightPickupRequest;
        return $this;
    }
}