<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AvailabilityShippingAvailability implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Presence or absence indicator. Presence means the location is available for shipping.
     *
     * @var string
     */
    public string $availableIndicator;
    /**
     * Container to hold shipping unavailable reason.
     *
     * @var ShippingAvailabilityUnavailableReason
     */
    public ShippingAvailabilityUnavailableReason $unavailableReason;
    public function definedProperties(): array
    {
        return ['availableIndicator' => 'AvailableIndicator', 'unavailableReason' => 'UnavailableReason'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Presence or absence indicator. Presence means the location is available for shipping.
     *
     * @return string
     */
    public function getAvailableIndicator(): string
    {
        return $this->availableIndicator;
    }
    /**
     * Presence or absence indicator. Presence means the location is available for shipping.
     *
     * @param string $availableIndicator
     *
     * @return self
     */
    public function setAvailableIndicator(string $availableIndicator): self
    {
        $this->availableIndicator = $availableIndicator;
        return $this;
    }
    /**
     * Container to hold shipping unavailable reason.
     *
     * @return ShippingAvailabilityUnavailableReason
     */
    public function getUnavailableReason(): ShippingAvailabilityUnavailableReason
    {
        return $this->unavailableReason;
    }
    /**
     * Container to hold shipping unavailable reason.
     *
     * @param ShippingAvailabilityUnavailableReason $unavailableReason
     *
     * @return self
     */
    public function setUnavailableReason(ShippingAvailabilityUnavailableReason $unavailableReason): self
    {
        $this->unavailableReason = $unavailableReason;
        return $this;
    }
}