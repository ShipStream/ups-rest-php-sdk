<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VOIDSHIPMENTResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Void Response Container.
     *
     * @var VoidShipmentResponse
     */
    public VoidShipmentResponse $voidShipmentResponse;
    public function definedProperties(): array
    {
        return ['voidShipmentResponse' => 'VoidShipmentResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Void Response Container.
     *
     * @return VoidShipmentResponse
     */
    public function getVoidShipmentResponse(): VoidShipmentResponse
    {
        return $this->voidShipmentResponse;
    }
    /**
     * Void Response Container.
     *
     * @param VoidShipmentResponse $voidShipmentResponse
     *
     * @return self
     */
    public function setVoidShipmentResponse(VoidShipmentResponse $voidShipmentResponse): self
    {
        $this->voidShipmentResponse = $voidShipmentResponse;
        return $this;
    }
}