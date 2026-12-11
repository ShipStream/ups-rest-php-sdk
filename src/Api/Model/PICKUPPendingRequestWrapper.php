<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPPendingRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This request is used to get the pending pickup status.
     *
     * @var PickupPendingStatusRequest
     */
    public PickupPendingStatusRequest $pickupPendingStatusRequest;
    public function definedProperties(): array
    {
        return ['pickupPendingStatusRequest' => 'PickupPendingStatusRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This request is used to get the pending pickup status.
     *
     * @return PickupPendingStatusRequest
     */
    public function getPickupPendingStatusRequest(): PickupPendingStatusRequest
    {
        return $this->pickupPendingStatusRequest;
    }
    /**
     * This request is used to get the pending pickup status.
     *
     * @param PickupPendingStatusRequest $pickupPendingStatusRequest
     *
     * @return self
     */
    public function setPickupPendingStatusRequest(PickupPendingStatusRequest $pickupPendingStatusRequest): self
    {
        $this->pickupPendingStatusRequest = $pickupPendingStatusRequest;
        return $this;
    }
}