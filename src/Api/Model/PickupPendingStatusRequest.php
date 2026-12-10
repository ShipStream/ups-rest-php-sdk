<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupPendingStatusRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Common element for all services.
     *
     * @var PickupPendingStatusRequestRequest
     */
    public PickupPendingStatusRequestRequest $request;
    /**
     * Specify the type of pending pickup.
     * 01 = On-Call Pickup
     *
     * @var string
     */
    public string $pickupType;
    /**
     * The specific account number belongs to the shipper
     *
     * @var string
     */
    public string $accountNumber;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'pickupType' => 'PickupType', 'accountNumber' => 'AccountNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Common element for all services.
     *
     * @return PickupPendingStatusRequestRequest
     */
    public function getRequest(): PickupPendingStatusRequestRequest
    {
        return $this->request;
    }
    /**
     * Common element for all services.
     *
     * @param PickupPendingStatusRequestRequest $request
     *
     * @return self
     */
    public function setRequest(PickupPendingStatusRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Specify the type of pending pickup.
     * 01 = On-Call Pickup
     *
     * @return string
     */
    public function getPickupType(): string
    {
        return $this->pickupType;
    }
    /**
     * Specify the type of pending pickup.
     * 01 = On-Call Pickup
     *
     * @param string $pickupType
     *
     * @return self
     */
    public function setPickupType(string $pickupType): self
    {
        $this->pickupType = $pickupType;
        return $this;
    }
    /**
     * The specific account number belongs to the shipper
     *
     * @return string
     */
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    /**
     * The specific account number belongs to the shipper
     *
     * @param string $accountNumber
     *
     * @return self
     */
    public function setAccountNumber(string $accountNumber): self
    {
        $this->accountNumber = $accountNumber;
        return $this;
    }
}