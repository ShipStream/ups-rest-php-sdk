<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPCreationRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This request is for scheduling an on-call pickup
     *
     * @var PickupCreationRequest
     */
    public PickupCreationRequest $pickupCreationRequest;
    public function definedProperties(): array
    {
        return ['pickupCreationRequest' => 'PickupCreationRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This request is for scheduling an on-call pickup
     *
     * @return PickupCreationRequest
     */
    public function getPickupCreationRequest(): PickupCreationRequest
    {
        return $this->pickupCreationRequest;
    }
    /**
     * This request is for scheduling an on-call pickup
     *
     * @param PickupCreationRequest $pickupCreationRequest
     *
     * @return self
     */
    public function setPickupCreationRequest(PickupCreationRequest $pickupCreationRequest): self
    {
        $this->pickupCreationRequest = $pickupCreationRequest;
        return $this;
    }
}