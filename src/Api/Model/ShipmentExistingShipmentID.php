<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentExistingShipmentID implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The PRO Number assigned to the shipment.
     *
     * @var string
     */
    public string $shipmentNumber;
    /**
     * Container for the existing shipment pickup confirmation number.
     * Required only for Shipment Updates.
     *
     * @var ExistingShipmentIDConfirmationNumber
     */
    public ExistingShipmentIDConfirmationNumber $confirmationNumber;
    public function definedProperties(): array
    {
        return ['shipmentNumber' => 'ShipmentNumber', 'confirmationNumber' => 'ConfirmationNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The PRO Number assigned to the shipment.
     *
     * @return string
     */
    public function getShipmentNumber(): string
    {
        return $this->shipmentNumber;
    }
    /**
     * The PRO Number assigned to the shipment.
     *
     * @param string $shipmentNumber
     *
     * @return self
     */
    public function setShipmentNumber(string $shipmentNumber): self
    {
        $this->shipmentNumber = $shipmentNumber;
        return $this;
    }
    /**
     * Container for the existing shipment pickup confirmation number.
     * Required only for Shipment Updates.
     *
     * @return ExistingShipmentIDConfirmationNumber
     */
    public function getConfirmationNumber(): ExistingShipmentIDConfirmationNumber
    {
        return $this->confirmationNumber;
    }
    /**
     * Container for the existing shipment pickup confirmation number.
     * Required only for Shipment Updates.
     *
     * @param ExistingShipmentIDConfirmationNumber $confirmationNumber
     *
     * @return self
     */
    public function setConfirmationNumber(ExistingShipmentIDConfirmationNumber $confirmationNumber): self
    {
        $this->confirmationNumber = $confirmationNumber;
        return $this;
    }
}