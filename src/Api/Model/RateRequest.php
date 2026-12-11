<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Request container.  N/A
     *
     * @var RateRequestRequest
     */
    public RateRequestRequest $request;
    /**
     * Pickup Type container tag.
     *
     * @var RateRequestPickupType
     */
    public RateRequestPickupType $pickupType;
    /**
     * Customer classification container. Valid if ShipFrom country or territory  is "US"
     *
     * @var RateRequestCustomerClassification
     */
    public RateRequestCustomerClassification $customerClassification;
    /**
     * Container for Shipment Information.
     *
     * @var RateRequestShipment
     */
    public RateRequestShipment $shipment;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'pickupType' => 'PickupType', 'customerClassification' => 'CustomerClassification', 'shipment' => 'Shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Request container.  N/A
     *
     * @return RateRequestRequest
     */
    public function getRequest(): RateRequestRequest
    {
        return $this->request;
    }
    /**
     * Request container.  N/A
     *
     * @param RateRequestRequest $request
     *
     * @return self
     */
    public function setRequest(RateRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Pickup Type container tag.
     *
     * @return RateRequestPickupType
     */
    public function getPickupType(): RateRequestPickupType
    {
        return $this->pickupType;
    }
    /**
     * Pickup Type container tag.
     *
     * @param RateRequestPickupType $pickupType
     *
     * @return self
     */
    public function setPickupType(RateRequestPickupType $pickupType): self
    {
        $this->pickupType = $pickupType;
        return $this;
    }
    /**
     * Customer classification container. Valid if ShipFrom country or territory  is "US"
     *
     * @return RateRequestCustomerClassification
     */
    public function getCustomerClassification(): RateRequestCustomerClassification
    {
        return $this->customerClassification;
    }
    /**
     * Customer classification container. Valid if ShipFrom country or territory  is "US"
     *
     * @param RateRequestCustomerClassification $customerClassification
     *
     * @return self
     */
    public function setCustomerClassification(RateRequestCustomerClassification $customerClassification): self
    {
        $this->customerClassification = $customerClassification;
        return $this;
    }
    /**
     * Container for Shipment Information.
     *
     * @return RateRequestShipment
     */
    public function getShipment(): RateRequestShipment
    {
        return $this->shipment;
    }
    /**
     * Container for Shipment Information.
     *
     * @param RateRequestShipment $shipment
     *
     * @return self
     */
    public function setShipment(RateRequestShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}