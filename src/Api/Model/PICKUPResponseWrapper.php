<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The response of rating on-callpickup.
     *
     * @var PickupRateResponse
     */
    public PickupRateResponse $pickupRateResponse;
    public function definedProperties(): array
    {
        return ['pickupRateResponse' => 'PickupRateResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The response of rating on-callpickup.
     *
     * @return PickupRateResponse
     */
    public function getPickupRateResponse(): PickupRateResponse
    {
        return $this->pickupRateResponse;
    }
    /**
     * The response of rating on-callpickup.
     *
     * @param PickupRateResponse $pickupRateResponse
     *
     * @return self
     */
    public function setPickupRateResponse(PickupRateResponse $pickupRateResponse): self
    {
        $this->pickupRateResponse = $pickupRateResponse;
        return $this;
    }
}