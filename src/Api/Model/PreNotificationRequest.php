<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreNotificationRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Request Container
     *
     * @var PreNotificationRequestRequest
     */
    public PreNotificationRequestRequest $request;
    /**
     * Shipment Container
     *
     * @var PreNotificationRequestShipment
     */
    public PreNotificationRequestShipment $shipment;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'shipment' => 'Shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Request Container
     *
     * @return PreNotificationRequestRequest
     */
    public function getRequest(): PreNotificationRequestRequest
    {
        return $this->request;
    }
    /**
     * Request Container
     *
     * @param PreNotificationRequestRequest $request
     *
     * @return self
     */
    public function setRequest(PreNotificationRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Shipment Container
     *
     * @return PreNotificationRequestShipment
     */
    public function getShipment(): PreNotificationRequestShipment
    {
        return $this->shipment;
    }
    /**
     * Shipment Container
     *
     * @param PreNotificationRequestShipment $shipment
     *
     * @return self
     */
    public function setShipment(PreNotificationRequestShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}