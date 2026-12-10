<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackingListShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Consignee�s name or company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Contact name at the ship to location.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Consignee�s Address Container.
     *
     * @var FreightShipShipToAddress
     */
    public FreightShipShipToAddress $address;
    /**
     * The consignee�s phone number.
     *
     * @var string
     */
    public string $phoneNumber;
    /**
     * Consignee�s email address.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * The consignee�s phone extension.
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
     * The Consignee�s name or company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The Consignee�s name or company name.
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
     * Consignee�s Address Container.
     *
     * @return FreightShipShipToAddress
     */
    public function getAddress(): FreightShipShipToAddress
    {
        return $this->address;
    }
    /**
     * Consignee�s Address Container.
     *
     * @param FreightShipShipToAddress $address
     *
     * @return self
     */
    public function setAddress(FreightShipShipToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * The consignee�s phone number.
     *
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    /**
     * The consignee�s phone number.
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
     * Consignee�s email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Consignee�s email address.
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
     * The consignee�s phone extension.
     *
     * @return string
     */
    public function getPhoneExtension(): string
    {
        return $this->phoneExtension;
    }
    /**
     * The consignee�s phone extension.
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