<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TrackResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<Shipment>
     */
    public array $shipment;
    public function definedProperties(): array
    {
        return ['shipment' => 'shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<Shipment>
     */
    public function getShipment(): array
    {
        return $this->shipment;
    }
    /**
     * @param list<Shipment> $shipment
     *
     * @return self
     */
    public function setShipment(array $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}