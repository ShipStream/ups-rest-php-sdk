<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SHIPRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipment Request.
     *
     * @var ShipmentRequest
     */
    public ShipmentRequest $shipmentRequest;
    public function definedProperties(): array
    {
        return ['shipmentRequest' => 'ShipmentRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Shipment Request.
     *
     * @return ShipmentRequest
     */
    public function getShipmentRequest(): ShipmentRequest
    {
        return $this->shipmentRequest;
    }
    /**
     * Shipment Request.
     *
     * @param ShipmentRequest $shipmentRequest
     *
     * @return self
     */
    public function setShipmentRequest(ShipmentRequest $shipmentRequest): self
    {
        $this->shipmentRequest = $shipmentRequest;
        return $this;
    }
}