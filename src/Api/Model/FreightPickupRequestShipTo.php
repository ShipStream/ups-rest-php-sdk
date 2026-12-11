<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contact name at the ship to location.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Address Container.
     *
     * @var FreightPickupShipToAddress
     */
    public FreightPickupShipToAddress $address;
    /**
     * Phone Container.
     *
     * @var ShipToPhone
     */
    public ShipToPhone $phone;
    /**
     * Ship to email address.
     *
     * @var string
     */
    public string $eMailAddress;
    public function definedProperties(): array
    {
        return ['attentionName' => 'AttentionName', 'address' => 'Address', 'phone' => 'Phone', 'eMailAddress' => 'EMailAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contact name at the ship to location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the ship to location.
     *
     * @param string $attentionName
     *
     * @return self
     */
    public function setAttentionName(string $attentionName): self
    {
        $this->attentionName = $attentionName;
        return $this;
    }
    /**
     * Address Container.
     *
     * @return FreightPickupShipToAddress
     */
    public function getAddress(): FreightPickupShipToAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param FreightPickupShipToAddress $address
     *
     * @return self
     */
    public function setAddress(FreightPickupShipToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Phone Container.
     *
     * @return ShipToPhone
     */
    public function getPhone(): ShipToPhone
    {
        return $this->phone;
    }
    /**
     * Phone Container.
     *
     * @param ShipToPhone $phone
     *
     * @return self
     */
    public function setPhone(ShipToPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * Ship to email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Ship to email address.
     *
     * @param string $eMailAddress
     *
     * @return self
     */
    public function setEMailAddress(string $eMailAddress): self
    {
        $this->eMailAddress = $eMailAddress;
        return $this;
    }
}