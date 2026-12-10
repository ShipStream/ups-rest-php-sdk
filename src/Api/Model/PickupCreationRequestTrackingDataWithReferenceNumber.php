<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationRequestTrackingDataWithReferenceNumber implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Tracking number for shipment packages.
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * The reference number associated with the tracking number.
     *
     * @var list<string>
     */
    public array $referenceNumber;
    public function definedProperties(): array
    {
        return ['trackingNumber' => 'TrackingNumber', 'referenceNumber' => 'ReferenceNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Tracking number for shipment packages.
     *
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
     * Tracking number for shipment packages.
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
     * The reference number associated with the tracking number.
     *
     * @return list<string>
     */
    public function getReferenceNumber(): array
    {
        return $this->referenceNumber;
    }
    /**
     * The reference number associated with the tracking number.
     *
     * @param list<string> $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(array $referenceNumber): self
    {
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
}