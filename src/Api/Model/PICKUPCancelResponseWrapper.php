<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPCancelResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The response for cancelling pickup(s)
     *
     * @var PickupCancelResponse
     */
    public PickupCancelResponse $pickupCancelResponse;
    public function definedProperties(): array
    {
        return ['pickupCancelResponse' => 'PickupCancelResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The response for cancelling pickup(s)
     *
     * @return PickupCancelResponse
     */
    public function getPickupCancelResponse(): PickupCancelResponse
    {
        return $this->pickupCancelResponse;
    }
    /**
     * The response for cancelling pickup(s)
     *
     * @param PickupCancelResponse $pickupCancelResponse
     *
     * @return self
     */
    public function setPickupCancelResponse(PickupCancelResponse $pickupCancelResponse): self
    {
        $this->pickupCancelResponse = $pickupCancelResponse;
        return $this;
    }
}