<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackingListShipFrom implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The shipper�s name or company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Contact name at the ship from location.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Shipper�s Address Container.
     *
     * @var FreightShipShipFromAddress
     */
    public FreightShipShipFromAddress $address;
    /**
     * The shipper�s phone number.  �
     *
     * @var string
     */
    public string $phoneNumber;
    /**
     * Shipper�s email address.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * The shipper�s phone extension.
     *
     * @var string
     */
    public string $phoneExtension;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'attentionName' => 'AttentionName', 'address' => 'Address', 'phoneNumber' => 'PhoneNumber', 'eMailAddress' => 'EMailAddress', 'phoneExtension' => 'PhoneExtension'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The shipper�s name or company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The shipper�s name or company name.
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
     * Shipper�s Address Container.
     *
     * @return FreightShipShipFromAddress
     */
    public function getAddress(): FreightShipShipFromAddress
    {
        return $this->address;
    }
    /**
     * Shipper�s Address Container.
     *
     * @param FreightShipShipFromAddress $address
     *
     * @return self
     */
    public function setAddress(FreightShipShipFromAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * The shipper�s phone number.  �
     *
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    /**
     * The shipper�s phone number.  �
     *
     * @param string $phoneNumber
     *
     * @return self
     */
    public function setPhoneNumber(string $phoneNumber): self
    {
        $this->phoneNumber = $phoneNumber;
        return $this;
    }
    /**
     * Shipper�s email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Shipper�s email address.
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
    /**
     * The shipper�s phone extension.
     *
     * @return string
     */
    public function getPhoneExtension(): string
    {
        return $this->phoneExtension;
    }
    /**
     * The shipper�s phone extension.
     *
     * @param string $phoneExtension
     *
     * @return self
     */
    public function setPhoneExtension(string $phoneExtension): self
    {
        $this->phoneExtension = $phoneExtension;
        return $this;
    }
}