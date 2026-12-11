<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var FreightPickupResponseResponse
     */
    public FreightPickupResponseResponse $response;
    /**
     * Shipment pickup number.
     *
     * @var string
     */
    public string $pickupRequestConfirmationNumber;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'pickupRequestConfirmationNumber' => 'PickupRequestConfirmationNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return FreightPickupResponseResponse
     */
    public function getResponse(): FreightPickupResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param FreightPickupResponseResponse $response
     *
     * @return self
     */
    public function setResponse(FreightPickupResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Shipment pickup number.
     *
     * @return string
     */
    public function getPickupRequestConfirmationNumber(): string
    {
        return $this->pickupRequestConfirmationNumber;
    }
    /**
     * Shipment pickup number.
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