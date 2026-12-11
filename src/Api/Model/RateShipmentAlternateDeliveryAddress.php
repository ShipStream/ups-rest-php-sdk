<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateShipmentAlternateDeliveryAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UPS Access Point location name.
     *
     * @var string
     */
    public string $name;
    /**
     * Address container for Alternate Delivery Address.
     *
     * @var RateAlternateDeliveryAddressAddress
     */
    public RateAlternateDeliveryAddressAddress $address;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UPS Access Point location name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * UPS Access Point location name.
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    /**
     * Address container for Alternate Delivery Address.
     *
     * @return RateAlternateDeliveryAddressAddress
     */
    public function getAddress(): RateAlternateDeliveryAddressAddress
    {
        return $this->address;
    }
    /**
     * Address container for Alternate Delivery Address.
     *
     * @param RateAlternateDeliveryAddressAddress $address
     *
     * @return self
     */
    public function setAddress(RateAlternateDeliveryAddressAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}