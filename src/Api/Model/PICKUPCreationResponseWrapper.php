<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPCreationResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The response for scheduling an on-callpickup.
     *
     * @var PickupCreationResponse
     */
    public PickupCreationResponse $pickupCreationResponse;
    public function definedProperties(): array
    {
        return ['pickupCreationResponse' => 'PickupCreationResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The response for scheduling an on-callpickup.
     *
     * @return PickupCreationResponse
     */
    public function getPickupCreationResponse(): PickupCreationResponse
    {
        return $this->pickupCreationResponse;
    }
    /**
     * The response for scheduling an on-callpickup.
     *
     * @param PickupCreationResponse $pickupCreationResponse
     *
     * @return self
     */
    public function setPickupCreationResponse(PickupCreationResponse $pickupCreationResponse): self
    {
        $this->pickupCreationResponse = $pickupCreationResponse;
        return $this;
    }
}