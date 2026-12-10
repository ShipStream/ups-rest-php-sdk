<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SHIPResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipment Response.
     *
     * @var ShipmentResponse
     */
    public ShipmentResponse $shipmentResponse;
    public function definedProperties(): array
    {
        return ['shipmentResponse' => 'ShipmentResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Shipment Response.
     *
     * @return ShipmentResponse
     */
    public function getShipmentResponse(): ShipmentResponse
    {
        return $this->shipmentResponse;
    }
    /**
     * Shipment Response.
     *
     * @param ShipmentResponse $shipmentResponse
     *
     * @return self
     */
    public function setShipmentResponse(ShipmentResponse $shipmentResponse): self
    {
        $this->shipmentResponse = $shipmentResponse;
        return $this;
    }
}