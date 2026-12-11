<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LandedCostResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Every Landed Cost response must be based on a shipment.
     *
     * @var LandedCostResponseShipment
     */
    public LandedCostResponseShipment $shipment;
    public function definedProperties(): array
    {
        return ['shipment' => 'shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Every Landed Cost response must be based on a shipment.
     *
     * @return LandedCostResponseShipment
     */
    public function getShipment(): LandedCostResponseShipment
    {
        return $this->shipment;
    }
    /**
     * Every Landed Cost response must be based on a shipment.
     *
     * @param LandedCostResponseShipment $shipment
     *
     * @return self
     */
    public function setShipment(LandedCostResponseShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}