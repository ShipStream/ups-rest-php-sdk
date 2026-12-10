<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightOptionsShipmentServiceOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Presence indicates OriginLiftGateRequiredIndicator is present.  Conditionally requirements. Must not be present if DropOffAtUPSFacilityIndicator is true
     *
     * @var string
     */
    public string $originLiftGateIndicator;
    /**
     * Identifies service center location information for Origin List of UPS Facilities.
     *
     * @var string
     */
    public string $dropoffAtUPSFacilityIndicator;
    /**
     * Identifies service center location information for Destination of UPS Facilities.
     *
     * @var string
     */
    public string $holdForPickupIndicator;
    public function definedProperties(): array
    {
        return ['originLiftGateIndicator' => 'OriginLiftGateIndicator', 'dropoffAtUPSFacilityIndicator' => 'DropoffAtUPSFacilityIndicator', 'holdForPickupIndicator' => 'HoldForPickupIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Presence indicates OriginLiftGateRequiredIndicator is present.  Conditionally requirements. Must not be present if DropOffAtUPSFacilityIndicator is true
     *
     * @return string
     */
    public function getOriginLiftGateIndicator(): string
    {
        return $this->originLiftGateIndicator;
    }
    /**
     * Presence indicates OriginLiftGateRequiredIndicator is present.  Conditionally requirements. Must not be present if DropOffAtUPSFacilityIndicator is true
     *
     * @param string $originLiftGateIndicator
     *
     * @return self
     */
    public function setOriginLiftGateIndicator(string $originLiftGateIndicator): self
    {
        $this->originLiftGateIndicator = $originLiftGateIndicator;
        return $this;
    }
    /**
     * Identifies service center location information for Origin List of UPS Facilities.
     *
     * @return string
     */
    public function getDropoffAtUPSFacilityIndicator(): string
    {
        return $this->dropoffAtUPSFacilityIndicator;
    }
    /**
     * Identifies service center location information for Origin List of UPS Facilities.
     *
     * @param string $dropoffAtUPSFacilityIndicator
     *
     * @return self
     */
    public function setDropoffAtUPSFacilityIndicator(string $dropoffAtUPSFacilityIndicator): self
    {
        $this->dropoffAtUPSFacilityIndicator = $dropoffAtUPSFacilityIndicator;
        return $this;
    }
    /**
     * Identifies service center location information for Destination of UPS Facilities.
     *
     * @return string
     */
    public function getHoldForPickupIndicator(): string
    {
        return $this->holdForPickupIndicator;
    }
    /**
     * Identifies service center location information for Destination of UPS Facilities.
     *
     * @param string $holdForPickupIndicator
     *
     * @return self
     */
    public function setHoldForPickupIndicator(string $holdForPickupIndicator): self
    {
        $this->holdForPickupIndicator = $holdForPickupIndicator;
        return $this;
    }
}