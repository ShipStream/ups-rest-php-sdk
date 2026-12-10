<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VOIDSHIPMENTRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Void Shipment Request Container
     *
     * @var VoidShipmentRequest
     */
    public VoidShipmentRequest $voidShipmentRequest;
    public function definedProperties(): array
    {
        return ['voidShipmentRequest' => 'VoidShipmentRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Void Shipment Request Container
     *
     * @return VoidShipmentRequest
     */
    public function getVoidShipmentRequest(): VoidShipmentRequest
    {
        return $this->voidShipmentRequest;
    }
    /**
     * Void Shipment Request Container
     *
     * @param VoidShipmentRequest $voidShipmentRequest
     *
     * @return self
     */
    public function setVoidShipmentRequest(VoidShipmentRequest $voidShipmentRequest): self
    {
        $this->voidShipmentRequest = $voidShipmentRequest;
        return $this;
    }
}