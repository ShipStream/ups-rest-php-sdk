<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTPICKUPCANCELResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Cancel response container.
     *
     * @var FreightCancelPickupResponse
     */
    public FreightCancelPickupResponse $freightCancelPickupResponse;
    public function definedProperties(): array
    {
        return ['freightCancelPickupResponse' => 'FreightCancelPickupResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Cancel response container.
     *
     * @return FreightCancelPickupResponse
     */
    public function getFreightCancelPickupResponse(): FreightCancelPickupResponse
    {
        return $this->freightCancelPickupResponse;
    }
    /**
     * Freight Cancel response container.
     *
     * @param FreightCancelPickupResponse $freightCancelPickupResponse
     *
     * @return self
     */
    public function setFreightCancelPickupResponse(FreightCancelPickupResponse $freightCancelPickupResponse): self
    {
        $this->freightCancelPickupResponse = $freightCancelPickupResponse;
        return $this;
    }
}