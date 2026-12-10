<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Ship Request Container.
     *
     * @var FreightShipRequestRequest
     */
    public FreightShipRequestRequest $request;
    /**
     * Shipment Container.
     *
     * @var FreightShipRequestShipment
     */
    public FreightShipRequestShipment $shipment;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'shipment' => 'Shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Ship Request Container.
     *
     * @return FreightShipRequestRequest
     */
    public function getRequest(): FreightShipRequestRequest
    {
        return $this->request;
    }
    /**
     * Freight Ship Request Container.
     *
     * @param FreightShipRequestRequest $request
     *
     * @return self
     */
    public function setRequest(FreightShipRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Shipment Container.
     *
     * @return FreightShipRequestShipment
     */
    public function getShipment(): FreightShipRequestShipment
    {
        return $this->shipment;
    }
    /**
     * Shipment Container.
     *
     * @param FreightShipRequestShipment $shipment
     *
     * @return self
     */
    public function setShipment(FreightShipRequestShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}