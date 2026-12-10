<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestShipmentServiceOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * A flag indicating if the shipment requires a Saturday pickup. True if tag exists, false otherwise.
     *
     * @var string
     */
    public string $saturdayPickup;
    /**
     * A flag indicating if the shipment requires a Saturday Delivery. True if tag exists, false otherwise.
     *
     * @var string
     */
    public string $saturdayDelivery;
    /**
     * Container for Call Tag service.
     *
     * @var ShipmentServiceOptionsCallTagARS
     */
    public ShipmentServiceOptionsCallTagARS $callTagARS;
    public function definedProperties(): array
    {
        return ['saturdayPickup' => 'SaturdayPickup', 'saturdayDelivery' => 'SaturdayDelivery', 'callTagARS' => 'CallTagARS'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * A flag indicating if the shipment requires a Saturday pickup. True if tag exists, false otherwise.
     *
     * @return string
     */
    public function getSaturdayPickup(): string
    {
        return $this->saturdayPickup;
    }
    /**
     * A flag indicating if the shipment requires a Saturday pickup. True if tag exists, false otherwise.
     *
     * @param string $saturdayPickup
     *
     * @return self
     */
    public function setSaturdayPickup(string $saturdayPickup): self
    {
        $this->saturdayPickup = $saturdayPickup;
        return $this;
    }
    /**
     * A flag indicating if the shipment requires a Saturday Delivery. True if tag exists, false otherwise.
     *
     * @return string
     */
    public function getSaturdayDelivery(): string
    {
        return $this->saturdayDelivery;
    }
    /**
     * A flag indicating if the shipment requires a Saturday Delivery. True if tag exists, false otherwise.
     *
     * @param string $saturdayDelivery
     *
     * @return self
     */
    public function setSaturdayDelivery(string $saturdayDelivery): self
    {
        $this->saturdayDelivery = $saturdayDelivery;
        return $this;
    }
    /**
     * Container for Call Tag service.
     *
     * @return ShipmentServiceOptionsCallTagARS
     */
    public function getCallTagARS(): ShipmentServiceOptionsCallTagARS
    {
        return $this->callTagARS;
    }
    /**
     * Container for Call Tag service.
     *
     * @param ShipmentServiceOptionsCallTagARS $callTagARS
     *
     * @return self
     */
    public function setCallTagARS(ShipmentServiceOptionsCallTagARS $callTagARS): self
    {
        $this->callTagARS = $callTagARS;
        return $this;
    }
}