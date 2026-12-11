<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ExceptionUpdatedAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Consignee's name for package shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $consigneeName;
    /**
     * Street number of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $streetNumberLow;
    /**
     * Street prefix of updated shipping address, e.g. N, SE. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $streetPrefix;
    /**
     * Street name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $streetName;
    /**
     * Street type of updated shipping address, e.g. ST. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $streetType;
    /**
     * Street suffix of updated shipping address, e.g. N, SE. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $streetSuffix;
    /**
     * Container for information about updated shipping address. It will be returned if there is any update due to exception.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<UpdatedAddressAddressExtendedInformation>
     */
    public array $addressExtendedInformation;
    /**
     * The neighborhood, town, barrio etc. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $politicalDivision3;
    /**
     * City name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $politicalDivision2;
    /**
     * Abbreviated state or province name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $politicalDivision1;
    /**
     * Abbreviated country or territory name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Postal Code of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $postcodePrimaryLow;
    public function definedProperties(): array
    {
        return ['consigneeName' => 'ConsigneeName', 'streetNumberLow' => 'StreetNumberLow', 'streetPrefix' => 'StreetPrefix', 'streetName' => 'StreetName', 'streetType' => 'StreetType', 'streetSuffix' => 'StreetSuffix', 'addressExtendedInformation' => 'AddressExtendedInformation', 'politicalDivision3' => 'PoliticalDivision3', 'politicalDivision2' => 'PoliticalDivision2', 'politicalDivision1' => 'PoliticalDivision1', 'countryCode' => 'CountryCode', 'postcodePrimaryLow' => 'PostcodePrimaryLow'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Consignee's name for package shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getConsigneeName(): string
    {
        return $this->consigneeName;
    }
    /**
     * Consignee's name for package shipping address. It will be returned if there is any update due to exception.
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
     * Street number of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getStreetNumberLow(): string
    {
        return $this->streetNumberLow;
    }
    /**
     * Street number of updated shipping address. It will be returned if there is any update due to exception.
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
     * Street prefix of updated shipping address, e.g. N, SE. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getStreetPrefix(): string
    {
        return $this->streetPrefix;
    }
    /**
     * Street prefix of updated shipping address, e.g. N, SE. It will be returned if there is any update due to exception.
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
     * Street name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getStreetName(): string
    {
        return $this->streetName;
    }
    /**
     * Street name of updated shipping address. It will be returned if there is any update due to exception.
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
     * Street type of updated shipping address, e.g. ST. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getStreetType(): string
    {
        return $this->streetType;
    }
    /**
     * Street type of updated shipping address, e.g. ST. It will be returned if there is any update due to exception.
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
     * Street suffix of updated shipping address, e.g. N, SE. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getStreetSuffix(): string
    {
        return $this->streetSuffix;
    }
    /**
     * Street suffix of updated shipping address, e.g. N, SE. It will be returned if there is any update due to exception.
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
     * Container for information about updated shipping address. It will be returned if there is any update due to exception.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<UpdatedAddressAddressExtendedInformation>
     */
    public function getAddressExtendedInformation(): array
    {
        return $this->addressExtendedInformation;
    }
    /**
     * Container for information about updated shipping address. It will be returned if there is any update due to exception.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<UpdatedAddressAddressExtendedInformation> $addressExtendedInformation
     *
     * @return self
     */
    public function setAddressExtendedInformation(array $addressExtendedInformation): self
    {
        $this->addressExtendedInformation = $addressExtendedInformation;
        return $this;
    }
    /**
     * The neighborhood, town, barrio etc. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getPoliticalDivision3(): string
    {
        return $this->politicalDivision3;
    }
    /**
     * The neighborhood, town, barrio etc. It will be returned if there is any update due to exception.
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
     * City name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getPoliticalDivision2(): string
    {
        return $this->politicalDivision2;
    }
    /**
     * City name of updated shipping address. It will be returned if there is any update due to exception.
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
     * Abbreviated state or province name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getPoliticalDivision1(): string
    {
        return $this->politicalDivision1;
    }
    /**
     * Abbreviated state or province name of updated shipping address. It will be returned if there is any update due to exception.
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
     * Abbreviated country or territory name of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Abbreviated country or territory name of updated shipping address. It will be returned if there is any update due to exception.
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
     * Postal Code of updated shipping address. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getPostcodePrimaryLow(): string
    {
        return $this->postcodePrimaryLow;
    }
    /**
     * Postal Code of updated shipping address. It will be returned if there is any update due to exception.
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
}