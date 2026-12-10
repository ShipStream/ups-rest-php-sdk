<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Request Container
     *
     * @var VoidShipmentRequestRequest
     */
    public VoidShipmentRequestRequest $request;
    /**
     * The container for the Ship Void Request.
     *
     * @var VoidShipmentRequestVoidShipment
     */
    public VoidShipmentRequestVoidShipment $voidShipment;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'voidShipment' => 'VoidShipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Request Container
     *
     * @return VoidShipmentRequestRequest
     */
    public function getRequest(): VoidShipmentRequestRequest
    {
        return $this->request;
    }
    /**
     * Request Container
     *
     * @param VoidShipmentRequestRequest $request
     *
     * @return self
     */
    public function setRequest(VoidShipmentRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * The container for the Ship Void Request.
     *
     * @return VoidShipmentRequestVoidShipment
     */
    public function getVoidShipment(): VoidShipmentRequestVoidShipment
    {
        return $this->voidShipment;
    }
    /**
     * The container for the Ship Void Request.
     *
     * @param VoidShipmentRequestVoidShipment $voidShipment
     *
     * @return self
     */
    public function setVoidShipment(VoidShipmentRequestVoidShipment $voidShipment): self
    {
        $this->voidShipment = $voidShipment;
        return $this;
    }
}