<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestShipFrom implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contact name at the ship from location.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * The ship from locations name or company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var ShipFromAddress
     */
    public ShipFromAddress $address;
    /**
     * Phone Container
     *
     * @var ShipFromPhone
     */
    public ShipFromPhone $phone;
    /**
     * Ship from email address.
     *
     * @var string
     */
    public string $eMailAddress;
    public function definedProperties(): array
    {
        return ['attentionName' => 'AttentionName', 'name' => 'Name', 'address' => 'Address', 'phone' => 'Phone', 'eMailAddress' => 'EMailAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contact name at the ship from location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the ship from location.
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
     * The ship from locations name or company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The ship from locations name or company name.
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
     * Address Container.
     *
     * @return ShipFromAddress
     */
    public function getAddress(): ShipFromAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param ShipFromAddress $address
     *
     * @return self
     */
    public function setAddress(ShipFromAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Phone Container
     *
     * @return ShipFromPhone
     */
    public function getPhone(): ShipFromPhone
    {
        return $this->phone;
    }
    /**
     * Phone Container
     *
     * @param ShipFromPhone $phone
     *
     * @return self
     */
    public function setPhone(ShipFromPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * Ship from email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Ship from email address.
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