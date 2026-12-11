<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCancelResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container
     *
     * @var PickupCancelResponseResponse
     */
    public PickupCancelResponseResponse $response;
    /**
     * The type of pickup that has been cancelled.
     * - 01 = On-Call Pickup
     *
     * @var string
     */
    public string $pickupType;
    /**
     * The status of Smart Pickup that has been cancelled.
     *
     * @var PickupCancelResponseGWNStatus
     */
    public PickupCancelResponseGWNStatus $gWNStatus;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'pickupType' => 'PickupType', 'gWNStatus' => 'GWNStatus'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container
     *
     * @return PickupCancelResponseResponse
     */
    public function getResponse(): PickupCancelResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container
     *
     * @param PickupCancelResponseResponse $response
     *
     * @return self
     */
    public function setResponse(PickupCancelResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * The type of pickup that has been cancelled.
     * - 01 = On-Call Pickup
     *
     * @return string
     */
    public function getPickupType(): string
    {
        return $this->pickupType;
    }
    /**
     * The type of pickup that has been cancelled.
     * - 01 = On-Call Pickup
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
     * The status of Smart Pickup that has been cancelled.
     *
     * @return PickupCancelResponseGWNStatus
     */
    public function getGWNStatus(): PickupCancelResponseGWNStatus
    {
        return $this->gWNStatus;
    }
    /**
     * The status of Smart Pickup that has been cancelled.
     *
     * @param PickupCancelResponseGWNStatus $gWNStatus
     *
     * @return self
     */
    public function setGWNStatus(PickupCancelResponseGWNStatus $gWNStatus): self
    {
        $this->gWNStatus = $gWNStatus;
        return $this;
    }
}