<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DeliveryLocationAddressArtifactFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Consignee's name at the location where package is delivered.
     *
     * @var string
     */
    public string $consigneeName;
    /**
     * Street number where package is delivered.
     *
     * @var string
     */
    public string $streetNumberLow;
    /**
     * Street prefix where package is delivered, e.g. N, SE.
     *
     * @var string
     */
    public string $streetPrefix;
    /**
     * Street name where package is delivered.
     *
     * @var string
     */
    public string $streetName;
    /**
     * Street type where package is delivered.
     *
     * @var string
     */
    public string $streetType;
    /**
     * Street suffix where package is delivered, e.g. N, SE.
     *
     * @var string
     */
    public string $streetSuffix;
    /**
     * Building name where package is delivered.
     *
     * @var string
     */
    public string $buildingName;
    /**
     * Container tag for additional address information where package is delivered.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<AddressArtifactFormatAddressExtendedInformation>
     */
    public array $addressExtendedInformation;
    /**
     * The neighborhood, town, barrio etc.
     *
     * @var string
     */
    public string $politicalDivision3;
    /**
     * City name where package is delivered.
     *
     * @var string
     */
    public string $politicalDivision2;
    /**
     * Abbreviated state or province name where package is delivered.
     *
     * @var string
     */
    public string $politicalDivision1;
    /**
     * Abbreviated country or territory name where package is delivered.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Postal Code where package is delivered. Required if the user does not submit the City, Alphanumeric State/Province address combination.
     *
     * @var string
     */
    public string $postcodePrimaryLow;
    /**
     * 4 Digit postal code extension where package is delivered. Valid for US only.
     *
     * @var string
     */
    public string $postcodeExtendedLow;
    /**
     * Residential address indicator for the location where package is delivered. The presence indicates residential address, the absence indicates a business address.
     *
     * @var string
     */
    public string $residentialAddressIndicator;
    public function definedProperties(): array
    {
        return ['consigneeName' => 'ConsigneeName', 'streetNumberLow' => 'StreetNumberLow', 'streetPrefix' => 'StreetPrefix', 'streetName' => 'StreetName', 'streetType' => 'StreetType', 'streetSuffix' => 'StreetSuffix', 'buildingName' => 'BuildingName', 'addressExtendedInformation' => 'AddressExtendedInformation', 'politicalDivision3' => 'PoliticalDivision3', 'politicalDivision2' => 'PoliticalDivision2', 'politicalDivision1' => 'PoliticalDivision1', 'countryCode' => 'CountryCode', 'postcodePrimaryLow' => 'PostcodePrimaryLow', 'postcodeExtendedLow' => 'PostcodeExtendedLow', 'residentialAddressIndicator' => 'ResidentialAddressIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Consignee's name at the location where package is delivered.
     *
     * @return string
     */
    public function getConsigneeName(): string
    {
        return $this->consigneeName;
    }
    /**
     * Consignee's name at the location where package is delivered.
     *
     * @param string $consigneeName
     *
     * @return self
     */
    public function setConsigneeName(string $consigneeName): self
    {
        $this->consigneeName = $consigneeName;
        return $this;
    }
    /**
     * Street number where package is delivered.
     *
     * @return string
     */
    public function getStreetNumberLow(): string
    {
        return $this->streetNumberLow;
    }
    /**
     * Street number where package is delivered.
     *
     * @param string $streetNumberLow
     *
     * @return self
     */
    public function setStreetNumberLow(string $streetNumberLow): self
    {
        $this->streetNumberLow = $streetNumberLow;
        return $this;
    }
    /**
     * Street prefix where package is delivered, e.g. N, SE.
     *
     * @return string
     */
    public function getStreetPrefix(): string
    {
        return $this->streetPrefix;
    }
    /**
     * Street prefix where package is delivered, e.g. N, SE.
     *
     * @param string $streetPrefix
     *
     * @return self
     */
    public function setStreetPrefix(string $streetPrefix): self
    {
        $this->streetPrefix = $streetPrefix;
        return $this;
    }
    /**
     * Street name where package is delivered.
     *
     * @return string
     */
    public function getStreetName(): string
    {
        return $this->streetName;
    }
    /**
     * Street name where package is delivered.
     *
     * @param string $streetName
     *
     * @return self
     */
    public function setStreetName(string $streetName): self
    {
        $this->streetName = $streetName;
        return $this;
    }
    /**
     * Street type where package is delivered.
     *
     * @return string
     */
    public function getStreetType(): string
    {
        return $this->streetType;
    }
    /**
     * Street type where package is delivered.
     *
     * @param string $streetType
     *
     * @return self
     */
    public function setStreetType(string $streetType): self
    {
        $this->streetType = $streetType;
        return $this;
    }
    /**
     * Street suffix where package is delivered, e.g. N, SE.
     *
     * @return string
     */
    public function getStreetSuffix(): string
    {
        return $this->streetSuffix;
    }
    /**
     * Street suffix where package is delivered, e.g. N, SE.
     *
     * @param string $streetSuffix
     *
     * @return self
     */
    public function setStreetSuffix(string $streetSuffix): self
    {
        $this->streetSuffix = $streetSuffix;
        return $this;
    }
    /**
     * Building name where package is delivered.
     *
     * @return string
     */
    public function getBuildingName(): string
    {
        return $this->buildingName;
    }
    /**
     * Building name where package is delivered.
     *
     * @param string $buildingName
     *
     * @return self
     */
    public function setBuildingName(string $buildingName): self
    {
        $this->buildingName = $buildingName;
        return $this;
    }
    /**
     * Container tag for additional address information where package is delivered.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<AddressArtifactFormatAddressExtendedInformation>
     */
    public function getAddressExtendedInformation(): array
    {
        return $this->addressExtendedInformation;
    }
    /**
     * Container tag for additional address information where package is delivered.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<AddressArtifactFormatAddressExtendedInformation> $addressExtendedInformation
     *
     * @return self
     */
    public function setAddressExtendedInformation(array $addressExtendedInformation): self
    {
        $this->addressExtendedInformation = $addressExtendedInformation;
        return $this;
    }
    /**
     * The neighborhood, town, barrio etc.
     *
     * @return string
     */
    public function getPoliticalDivision3(): string
    {
        return $this->politicalDivision3;
    }
    /**
     * The neighborhood, town, barrio etc.
     *
     * @param string $politicalDivision3
     *
     * @return self
     */
    public function setPoliticalDivision3(string $politicalDivision3): self
    {
        $this->politicalDivision3 = $politicalDivision3;
        return $this;
    }
    /**
     * City name where package is delivered.
     *
     * @return string
     */
    public function getPoliticalDivision2(): string
    {
        return $this->politicalDivision2;
    }
    /**
     * City name where package is delivered.
     *
     * @param string $politicalDivision2
     *
     * @return self
     */
    public function setPoliticalDivision2(string $politicalDivision2): self
    {
        $this->politicalDivision2 = $politicalDivision2;
        return $this;
    }
    /**
     * Abbreviated state or province name where package is delivered.
     *
     * @return string
     */
    public function getPoliticalDivision1(): string
    {
        return $this->politicalDivision1;
    }
    /**
     * Abbreviated state or province name where package is delivered.
     *
     * @param string $politicalDivision1
     *
     * @return self
     */
    public function setPoliticalDivision1(string $politicalDivision1): self
    {
        $this->politicalDivision1 = $politicalDivision1;
        return $this;
    }
    /**
     * Abbreviated country or territory name where package is delivered.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Abbreviated country or territory name where package is delivered.
     *
     * @param string $countryCode
     *
     * @return self
     */
    public function setCountryCode(string $countryCode): self
    {
        $this->countryCode = $countryCode;
        return $this;
    }
    /**
     * Postal Code where package is delivered. Required if the user does not submit the City, Alphanumeric State/Province address combination.
     *
     * @return string
     */
    public function getPostcodePrimaryLow(): string
    {
        return $this->postcodePrimaryLow;
    }
    /**
     * Postal Code where package is delivered. Required if the user does not submit the City, Alphanumeric State/Province address combination.
     *
     * @param string $postcodePrimaryLow
     *
     * @return self
     */
    public function setPostcodePrimaryLow(string $postcodePrimaryLow): self
    {
        $this->postcodePrimaryLow = $postcodePrimaryLow;
        return $this;
    }
    /**
     * 4 Digit postal code extension where package is delivered. Valid for US only.
     *
     * @return string
     */
    public function getPostcodeExtendedLow(): string
    {
        return $this->postcodeExtendedLow;
    }
    /**
     * 4 Digit postal code extension where package is delivered. Valid for US only.
     *
     * @param string $postcodeExtendedLow
     *
     * @return self
     */
    public function setPostcodeExtendedLow(string $postcodeExtendedLow): self
    {
        $this->postcodeExtendedLow = $postcodeExtendedLow;
        return $this;
    }
    /**
     * Residential address indicator for the location where package is delivered. The presence indicates residential address, the absence indicates a business address.
     *
     * @return string
     */
    public function getResidentialAddressIndicator(): string
    {
        return $this->residentialAddressIndicator;
    }
    /**
     * Residential address indicator for the location where package is delivered. The presence indicates residential address, the absence indicates a business address.
     *
     * @param string $residentialAddressIndicator
     *
     * @return self
     */
    public function setResidentialAddressIndicator(string $residentialAddressIndicator): self
    {
        $this->residentialAddressIndicator = $residentialAddressIndicator;
        return $this;
    }
}