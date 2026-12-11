<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AccessPointInformationAvailability implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Holds status of shipping availability.
     *
     * @var AvailabilityShippingAvailability
     */
    public AvailabilityShippingAvailability $shippingAvailability;
    /**
     * Holds status of DCR/DCO availability.
     *
     * @var AvailabilityDCRAvailability
     */
    public AvailabilityDCRAvailability $dCRAvailability;
    public function definedProperties(): array
    {
        return ['shippingAvailability' => 'ShippingAvailability', 'dCRAvailability' => 'DCRAvailability'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Holds status of shipping availability.
     *
     * @return AvailabilityShippingAvailability
     */
    public function getShippingAvailability(): AvailabilityShippingAvailability
    {
        return $this->shippingAvailability;
    }
    /**
     * Holds status of shipping availability.
     *
     * @param AvailabilityShippingAvailability $shippingAvailability
     *
     * @return self
     */
    public function setShippingAvailability(AvailabilityShippingAvailability $shippingAvailability): self
    {
        $this->shippingAvailability = $shippingAvailability;
        return $this;
    }
    /**
     * Holds status of DCR/DCO availability.
     *
     * @return AvailabilityDCRAvailability
     */
    public function getDCRAvailability(): AvailabilityDCRAvailability
    {
        return $this->dCRAvailability;
    }
    /**
     * Holds status of DCR/DCO availability.
     *
     * @param AvailabilityDCRAvailability $dCRAvailability
     *
     * @return self
     */
    public function setDCRAvailability(AvailabilityDCRAvailability $dCRAvailability): self
    {
        $this->dCRAvailability = $dCRAvailability;
        return $this;
    }
}