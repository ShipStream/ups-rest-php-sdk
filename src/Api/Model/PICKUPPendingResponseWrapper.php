<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPPendingResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The response of the pending status for on-callpickup.
     *
     * @var PickupPendingStatusResponse
     */
    public PickupPendingStatusResponse $pickupPendingStatusResponse;
    public function definedProperties(): array
    {
        return ['pickupPendingStatusResponse' => 'PickupPendingStatusResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The response of the pending status for on-callpickup.
     *
     * @return PickupPendingStatusResponse
     */
    public function getPickupPendingStatusResponse(): PickupPendingStatusResponse
    {
        return $this->pickupPendingStatusResponse;
    }
    /**
     * The response of the pending status for on-callpickup.
     *
     * @param PickupPendingStatusResponse $pickupPendingStatusResponse
     *
     * @return self
     */
    public function setPickupPendingStatusResponse(PickupPendingStatusResponse $pickupPendingStatusResponse): self
    {
        $this->pickupPendingStatusResponse = $pickupPendingStatusResponse;
        return $this;
    }
}