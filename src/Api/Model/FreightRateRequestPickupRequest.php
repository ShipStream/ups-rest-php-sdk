<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestPickupRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Date of the Pickup.
     * Format: YYYYMMDD
     *
     * @var string
     */
    public string $pickupDate;
    /**
     * Additional Pickup comments or instructions.
     *
     * @var string
     */
    public string $additionalComments;
    public function definedProperties(): array
    {
        return ['pickupDate' => 'PickupDate', 'additionalComments' => 'AdditionalComments'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Date of the Pickup.
     * Format: YYYYMMDD
     *
     * @return string
     */
    public function getPickupDate(): string
    {
        return $this->pickupDate;
    }
    /**
     * Date of the Pickup.
     * Format: YYYYMMDD
     *
     * @param string $pickupDate
     *
     * @return self
     */
    public function setPickupDate(string $pickupDate): self
    {
        $this->pickupDate = $pickupDate;
        return $this;
    }
    /**
     * Additional Pickup comments or instructions.
     *
     * @return string
     */
    public function getAdditionalComments(): string
    {
        return $this->additionalComments;
    }
    /**
     * Additional Pickup comments or instructions.
     *
     * @param string $additionalComments
     *
     * @return self
     */
    public function setAdditionalComments(string $additionalComments): self
    {
        $this->additionalComments = $additionalComments;
        return $this;
    }
}