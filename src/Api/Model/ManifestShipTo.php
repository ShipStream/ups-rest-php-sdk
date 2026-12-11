<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * An identification number specified by shipper.
     *
     * @var string
     */
    public string $shipperAssignedIdentificationNumber;
    /**
     * Consignee's company name.
     *
     * @var string
     */
    public string $companyName;
    /**
     * Contact name at the consignee's location.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Consignee's Phone Number. US Phone numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @var string
     */
    public string $phoneNumber;
    /**
     * Consignee's Tax Identification Number.
     *
     * @var string
     */
    public string $taxIdentificationNumber;
    /**
     * Consignee's Fax Number. US Fax numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @var string
     */
    public string $faxNumber;
    /**
     * Consignee's email address.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Information that specifies a physical location.
     *
     * @var ManifestShipToAddress
     */
    public ManifestShipToAddress $address;
    /**
     * Location name that the package is shipped to.
     *
     * @var string
     */
    public string $locationID;
    /**
     * Name of the location where the package is received.
     *
     * @var string
     */
    public string $receivingAddressName;
    public function definedProperties(): array
    {
        return ['shipperAssignedIdentificationNumber' => 'ShipperAssignedIdentificationNumber', 'companyName' => 'CompanyName', 'attentionName' => 'AttentionName', 'phoneNumber' => 'PhoneNumber', 'taxIdentificationNumber' => 'TaxIdentificationNumber', 'faxNumber' => 'FaxNumber', 'eMailAddress' => 'EMailAddress', 'address' => 'Address', 'locationID' => 'LocationID', 'receivingAddressName' => 'ReceivingAddressName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * An identification number specified by shipper.
     *
     * @return string
     */
    public function getShipperAssignedIdentificationNumber(): string
    {
        return $this->shipperAssignedIdentificationNumber;
    }
    /**
     * An identification number specified by shipper.
     *
     * @param string $shipperAssignedIdentificationNumber
     *
     * @return self
     */
    public function setShipperAssignedIdentificationNumber(string $shipperAssignedIdentificationNumber): self
    {
        $this->shipperAssignedIdentificationNumber = $shipperAssignedIdentificationNumber;
        return $this;
    }
    /**
     * Consignee's company name.
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Consignee's company name.
     *
     * @param string $companyName
     *
     * @return self
     */
    public function setCompanyName(string $companyName): self
    {
        $this->companyName = $companyName;
        return $this;
    }
    /**
     * Contact name at the consignee's location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the consignee's location.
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
     * Consignee's Phone Number. US Phone numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    /**
     * Consignee's Phone Number. US Phone numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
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
     * Consignee's Tax Identification Number.
     *
     * @return string
     */
    public function getTaxIdentificationNumber(): string
    {
        return $this->taxIdentificationNumber;
    }
    /**
     * Consignee's Tax Identification Number.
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
     * Consignee's Fax Number. US Fax numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
     *
     * @return string
     */
    public function getFaxNumber(): string
    {
        return $this->faxNumber;
    }
    /**
     * Consignee's Fax Number. US Fax numbers must be 10 digits. No formatting is allowed. Required if origin and destination countries or territories are different.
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
     * Consignee's email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Consignee's email address.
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
     * @return ManifestShipToAddress
     */
    public function getAddress(): ManifestShipToAddress
    {
        return $this->address;
    }
    /**
     * Information that specifies a physical location.
     *
     * @param ManifestShipToAddress $address
     *
     * @return self
     */
    public function setAddress(ManifestShipToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Location name that the package is shipped to.
     *
     * @return string
     */
    public function getLocationID(): string
    {
        return $this->locationID;
    }
    /**
     * Location name that the package is shipped to.
     *
     * @param string $locationID
     *
     * @return self
     */
    public function setLocationID(string $locationID): self
    {
        $this->locationID = $locationID;
        return $this;
    }
    /**
     * Name of the location where the package is received.
     *
     * @return string
     */
    public function getReceivingAddressName(): string
    {
        return $this->receivingAddressName;
    }
    /**
     * Name of the location where the package is received.
     *
     * @param string $receivingAddressName
     *
     * @return self
     */
    public function setReceivingAddressName(string $receivingAddressName): self
    {
        $this->receivingAddressName = $receivingAddressName;
        return $this;
    }
}