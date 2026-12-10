<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPCancelRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This request is to cancel an on-callpickup.
     *
     * @var PickupCancelRequest
     */
    public PickupCancelRequest $pickupCancelRequest;
    public function definedProperties(): array
    {
        return ['pickupCancelRequest' => 'PickupCancelRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This request is to cancel an on-callpickup.
     *
     * @return PickupCancelRequest
     */
    public function getPickupCancelRequest(): PickupCancelRequest
    {
        return $this->pickupCancelRequest;
    }
    /**
     * This request is to cancel an on-callpickup.
     *
     * @param PickupCancelRequest $pickupCancelRequest
     *
     * @return self
     */
    public function setPickupCancelRequest(PickupCancelRequest $pickupCancelRequest): self
    {
        $this->pickupCancelRequest = $pickupCancelRequest;
        return $this;
    }
}