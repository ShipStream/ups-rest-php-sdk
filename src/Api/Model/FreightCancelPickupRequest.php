<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightCancelPickupRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Request container.
     *
     * @var FreightCancelPickupRequestRequest
     */
    public FreightCancelPickupRequestRequest $request;
    /**
     * Confirmation number of the pickup ground freight shipment to cancel.
     *
     * @var string
     */
    public string $pickupRequestConfirmationNumber;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'pickupRequestConfirmationNumber' => 'PickupRequestConfirmationNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Request container.
     *
     * @return FreightCancelPickupRequestRequest
     */
    public function getRequest(): FreightCancelPickupRequestRequest
    {
        return $this->request;
    }
    /**
     * Request container.
     *
     * @param FreightCancelPickupRequestRequest $request
     *
     * @return self
     */
    public function setRequest(FreightCancelPickupRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Confirmation number of the pickup ground freight shipment to cancel.
     *
     * @return string
     */
    public function getPickupRequestConfirmationNumber(): string
    {
        return $this->pickupRequestConfirmationNumber;
    }
    /**
     * Confirmation number of the pickup ground freight shipment to cancel.
     *
     * @param string $pickupRequestConfirmationNumber
     *
     * @return self
     */
    public function setPickupRequestConfirmationNumber(string $pickupRequestConfirmationNumber): self
    {
        $this->pickupRequestConfirmationNumber = $pickupRequestConfirmationNumber;
        return $this;
    }
}