<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AccessPointInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $pickupByDate;
    public function definedProperties(): array
    {
        return ['pickupByDate' => 'pickupByDate'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return string
     */
    public function getPickupByDate(): string
    {
        return $this->pickupByDate;
    }
    /**
     * @param string $pickupByDate
     *
     * @return self
     */
    public function setPickupByDate(string $pickupByDate): self
    {
        $this->pickupByDate = $pickupByDate;
        return $this;
    }
}