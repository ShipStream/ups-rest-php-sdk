<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This request is used to rate an on-callpickup.
     *
     * @var PickupRateRequest
     */
    public PickupRateRequest $pickupRateRequest;
    public function definedProperties(): array
    {
        return ['pickupRateRequest' => 'PickupRateRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This request is used to rate an on-callpickup.
     *
     * @return PickupRateRequest
     */
    public function getPickupRateRequest(): PickupRateRequest
    {
        return $this->pickupRateRequest;
    }
    /**
     * This request is used to rate an on-callpickup.
     *
     * @param PickupRateRequest $pickupRateRequest
     *
     * @return self
     */
    public function setPickupRateRequest(PickupRateRequest $pickupRateRequest): self
    {
        $this->pickupRateRequest = $pickupRateRequest;
        return $this;
    }
}