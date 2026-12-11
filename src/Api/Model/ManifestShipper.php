<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestShipper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipper's company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Shipper's Attention Name.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Shipper's Tax Identification Number.
     *
     * @var string
     */
    public string $taxIdentificationNumber;
    /**
     * Shipper's Phone Number. US Phone numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @var string
     */
    public string $phoneNumber;
    /**
     * Shipper's Fax Number. US Fax numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @var string
     */
    public string $faxNumber;
    /**
     * Shipper's six digit alphanumeric account number.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * Shipper's designated contact eMail address.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Information that specifies a physical location.
     *
     * @var ManifestShipperAddress
     */
    public ManifestShipperAddress $address;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'attentionName' => 'AttentionName', 'taxIdentificationNumber' => 'TaxIdentificationNumber', 'phoneNumber' => 'PhoneNumber', 'faxNumber' => 'FaxNumber', 'shipperNumber' => 'ShipperNumber', 'eMailAddress' => 'EMailAddress', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Shipper's company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Shipper's company name.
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
     * Shipper's Attention Name.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Shipper's Attention Name.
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
     * Shipper's Tax Identification Number.
     *
     * @return string
     */
    public function getTaxIdentificationNumber(): string
    {
        return $this->taxIdentificationNumber;
    }
    /**
     * Shipper's Tax Identification Number.
     *
     * @param string $taxIdentificationNumber
     *
     * @return self
     */
    public function setTaxIdentificationNumber(string $taxIdentificationNumber): self
    {
        $this->taxIdentificationNumber = $taxIdentificationNumber;
        return $this;
    }
    /**
     * Shipper's Phone Number. US Phone numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    /**
     * Shipper's Phone Number. US Phone numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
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
     * Shipper's Fax Number. US Fax numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @return string
     */
    public function getFaxNumber(): string
    {
        return $this->faxNumber;
    }
    /**
     * Shipper's Fax Number. US Fax numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @param string $faxNumber
     *
     * @return self
     */
    public function setFaxNumber(string $faxNumber): self
    {
        $this->faxNumber = $faxNumber;
        return $this;
    }
    /**
     * Shipper's six digit alphanumeric account number.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Shipper's six digit alphanumeric account number.
     *
     * @param string $shipperNumber
     *
     * @return self
     */
    public function setShipperNumber(string $shipperNumber): self
    {
        $this->shipperNumber = $shipperNumber;
        return $this;
    }
    /**
     * Shipper's designated contact eMail address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Shipper's designated contact eMail address.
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
     * Information that specifies a physical location.
     *
     * @return ManifestShipperAddress
     */
    public function getAddress(): ManifestShipperAddress
    {
        return $this->address;
    }
    /**
     * Information that specifies a physical location.
     *
     * @param ManifestShipperAddress $address
     *
     * @return self
     */
    public function setAddress(ManifestShipperAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}