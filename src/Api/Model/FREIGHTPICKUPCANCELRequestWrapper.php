<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTPICKUPCANCELRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * FreightCancelPickupRequest container.
     *
     * @var FreightCancelPickupRequest
     */
    public FreightCancelPickupRequest $freightCancelPickupRequest;
    public function definedProperties(): array
    {
        return ['freightCancelPickupRequest' => 'FreightCancelPickupRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * FreightCancelPickupRequest container.
     *
     * @return FreightCancelPickupRequest
     */
    public function getFreightCancelPickupRequest(): FreightCancelPickupRequest
    {
        return $this->freightCancelPickupRequest;
    }
    /**
     * FreightCancelPickupRequest container.
     *
     * @param FreightCancelPickupRequest $freightCancelPickupRequest
     *
     * @return self
     */
    public function setFreightCancelPickupRequest(FreightCancelPickupRequest $freightCancelPickupRequest): self
    {
        $this->freightCancelPickupRequest = $freightCancelPickupRequest;
        return $this;
    }
}