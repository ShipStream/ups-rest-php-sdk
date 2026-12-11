<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentResponsePackageLevelResult implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The package's identification number
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * Contains the status code tags.
     *
     * @var PackageLevelResultStatus
     */
    public PackageLevelResultStatus $status;
    public function definedProperties(): array
    {
        return ['trackingNumber' => 'TrackingNumber', 'status' => 'Status'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The package's identification number
     *
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
     * The package's identification number
     *
     * @param string $trackingNumber
     *
     * @return self
     */
    public function setTrackingNumber(string $trackingNumber): self
    {
        $this->trackingNumber = $trackingNumber;
        return $this;
    }
    /**
     * Contains the status code tags.
     *
     * @return PackageLevelResultStatus
     */
    public function getStatus(): PackageLevelResultStatus
    {
        return $this->status;
    }
    /**
     * Contains the status code tags.
     *
     * @param PackageLevelResultStatus $status
     *
     * @return self
     */
    public function setStatus(PackageLevelResultStatus $status): self
    {
        $this->status = $status;
        return $this;
    }
}