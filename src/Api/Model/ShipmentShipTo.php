<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Consignee's company name.  All other accounts must be either a daily pickup account or an occasional account.
     *
     * @var string
     */
    public string $name;
    /**
     * Contact name at the consignee's location.  Required for: UPS Next Day Air® Early service, and when ShipTo country or territory is different than ShipFrom country or territory.
     * 
     * Required if Invoice International form is requested.
     * 
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Not applicable for ShipTo
     *
     * @var string
     */
    public string $companyDisplayableName;
    /**
     * Consignee's tax identification number.
     *
     * @var string
     */
    public string $taxIdentificationNumber;
    /**
     * Phone Container.
     *
     * @var ShipToPhone
     */
    public ShipToPhone $phone;
    /**
     * Consignee's fax number.  If ShipTo country or territory is US 10 digits allowed, otherwise 1-15 digits allowed.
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
     * Address Container.
     *
     * @var ShipToAddress
     */
    public ShipToAddress $address;
    /**
     * Location ID is a unique identifier referring to a specific shipping/receiving location.  Location ID must be alphanumeric characters. All letters must be capitalized.
     *
     * @var string
     */
    public string $locationID;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'attentionName' => 'AttentionName', 'companyDisplayableName' => 'CompanyDisplayableName', 'taxIdentificationNumber' => 'TaxIdentificationNumber', 'phone' => 'Phone', 'faxNumber' => 'FaxNumber', 'eMailAddress' => 'EMailAddress', 'address' => 'Address', 'locationID' => 'LocationID'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Consignee's company name.  All other accounts must be either a daily pickup account or an occasional account.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Consignee's company name.  All other accounts must be either a daily pickup account or an occasional account.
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
     * Contact name at the consignee's location.  Required for: UPS Next Day Air® Early service, and when ShipTo country or territory is different than ShipFrom country or territory.
     *
     * Required if Invoice International form is requested.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the consignee's location.  Required for: UPS Next Day Air® Early service, and when ShipTo country or territory is different than ShipFrom country or territory.
     *
     * Required if Invoice International form is requested.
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
     * Not applicable for ShipTo
     *
     * @return string
     */
    public function getCompanyDisplayableName(): string
    {
        return $this->companyDisplayableName;
    }
    /**
     * Not applicable for ShipTo
     *
     * @param string $companyDisplayableName
     *
     * @return self
     */
    public function setCompanyDisplayableName(string $companyDisplayableName): self
    {
        $this->companyDisplayableName = $companyDisplayableName;
        return $this;
    }
    /**
     * Consignee's tax identification number.
     *
     * @return string
     */
    public function getTaxIdentificationNumber(): string
    {
        return $this->taxIdentificationNumber;
    }
    /**
     * Consignee's tax identification number.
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
     * Consignee's fax number.  If ShipTo country or territory is US 10 digits allowed, otherwise 1-15 digits allowed.
     *
     * @return string
     */
    public function getFaxNumber(): string
    {
        return $this->faxNumber;
    }
    /**
     * Consignee's fax number.  If ShipTo country or territory is US 10 digits allowed, otherwise 1-15 digits allowed.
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
     * Address Container.
     *
     * @return ShipToAddress
     */
    public function getAddress(): ShipToAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param ShipToAddress $address
     *
     * @return self
     */
    public function setAddress(ShipToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Location ID is a unique identifier referring to a specific shipping/receiving location.  Location ID must be alphanumeric characters. All letters must be capitalized.
     *
     * @return string
     */
    public function getLocationID(): string
    {
        return $this->locationID;
    }
    /**
     * Location ID is a unique identifier referring to a specific shipping/receiving location.  Location ID must be alphanumeric characters. All letters must be capitalized.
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
}