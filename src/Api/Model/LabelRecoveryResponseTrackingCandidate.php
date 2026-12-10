<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryResponseTrackingCandidate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Packaging Tracking Number  Only supported for the web small package shipment so only supported 18 digit
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * Destination postal code candidate
     *
     * @var string
     */
    public string $destinationPostalCode;
    /**
     * Destination country or territory code candidate, like US = USA, CA = Canada  Must be valid ups country or territory code
     *
     * @var string
     */
    public string $destinationCountryCode;
    /**
     * A range of time the package was picked up.
     *
     * @var TrackingCandidatePickupDateRange
     */
    public TrackingCandidatePickupDateRange $pickupDateRange;
    public function definedProperties(): array
    {
        return ['trackingNumber' => 'TrackingNumber', 'destinationPostalCode' => 'DestinationPostalCode', 'destinationCountryCode' => 'DestinationCountryCode', 'pickupDateRange' => 'PickupDateRange'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Packaging Tracking Number  Only supported for the web small package shipment so only supported 18 digit
     *
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
     * Packaging Tracking Number  Only supported for the web small package shipment so only supported 18 digit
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
     * Destination postal code candidate
     *
     * @return string
     */
    public function getDestinationPostalCode(): string
    {
        return $this->destinationPostalCode;
    }
    /**
     * Destination postal code candidate
     *
     * @param string $destinationPostalCode
     *
     * @return self
     */
    public function setDestinationPostalCode(string $destinationPostalCode): self
    {
        $this->destinationPostalCode = $destinationPostalCode;
        return $this;
    }
    /**
     * Destination country or territory code candidate, like US = USA, CA = Canada  Must be valid ups country or territory code
     *
     * @return string
     */
    public function getDestinationCountryCode(): string
    {
        return $this->destinationCountryCode;
    }
    /**
     * Destination country or territory code candidate, like US = USA, CA = Canada  Must be valid ups country or territory code
     *
     * @param string $destinationCountryCode
     *
     * @return self
     */
    public function setDestinationCountryCode(string $destinationCountryCode): self
    {
        $this->destinationCountryCode = $destinationCountryCode;
        return $this;
    }
    /**
     * A range of time the package was picked up.
     *
     * @return TrackingCandidatePickupDateRange
     */
    public function getPickupDateRange(): TrackingCandidatePickupDateRange
    {
        return $this->pickupDateRange;
    }
    /**
     * A range of time the package was picked up.
     *
     * @param TrackingCandidatePickupDateRange $pickupDateRange
     *
     * @return self
     */
    public function setPickupDateRange(TrackingCandidatePickupDateRange $pickupDateRange): self
    {
        $this->pickupDateRange = $pickupDateRange;
        return $this;
    }
}