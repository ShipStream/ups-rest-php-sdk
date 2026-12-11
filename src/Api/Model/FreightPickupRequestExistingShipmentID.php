<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestExistingShipmentID implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The PRO Number assigned to the shipment.
     *
     * @var string
     */
    public string $shipmentNumber;
    /**
     * The retrieval key for the stored BOL.
     *
     * @var string
     */
    public string $bOLID;
    public function definedProperties(): array
    {
        return ['shipmentNumber' => 'ShipmentNumber', 'bOLID' => 'BOLID'];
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
     * The retrieval key for the stored BOL.
     *
     * @return string
     */
    public function getBOLID(): string
    {
        return $this->bOLID;
    }
    /**
     * The retrieval key for the stored BOL.
     *
     * @param string $bOLID
     *
     * @return self
     */
    public function setBOLID(string $bOLID): self
    {
        $this->bOLID = $bOLID;
        return $this;
    }
}