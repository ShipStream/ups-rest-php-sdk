<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SoldToAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * SoldTo location's street address.  Applies to NAFTA CO.
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * SoldTo location's city.
     *
     * @var string
     */
    public string $city;
    /**
     * SoldTo location's state or province code.  Required for certain countries or territories.
     *
     * @var string
     */
    public string $stateProvinceCode;
    /**
     * SoldTo location's town code.
     *
     * @var string
     */
    public string $town;
    /**
     * SoldTo location's postal code.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * SoldTo location's country or territory code.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['addressLine' => 'AddressLine', 'city' => 'City', 'stateProvinceCode' => 'StateProvinceCode', 'town' => 'Town', 'postalCode' => 'PostalCode', 'countryCode' => 'CountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * SoldTo location's street address.  Applies to NAFTA CO.
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * SoldTo location's street address.  Applies to NAFTA CO.
     *
     * @param list<string> $addressLine
     *
     * @return self
     */
    public function setAddressLine(array $addressLine): self
    {
        $this->addressLine = $addressLine;
        return $this;
    }
    /**
     * SoldTo location's city.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * SoldTo location's city.
     *
     * @param string $city
     *
     * @return self
     */
    public function setCity(string $city): self
    {
        $this->city = $city;
        return $this;
    }
    /**
     * SoldTo location's state or province code.  Required for certain countries or territories.
     *
     * @return string
     */
    public function getStateProvinceCode(): string
    {
        return $this->stateProvinceCode;
    }
    /**
     * SoldTo location's state or province code.  Required for certain countries or territories.
     *
     * @param string $stateProvinceCode
     *
     * @return self
     */
    public function setStateProvinceCode(string $stateProvinceCode): self
    {
        $this->stateProvinceCode = $stateProvinceCode;
        return $this;
    }
    /**
     * SoldTo location's town code.
     *
     * @return string
     */
    public function getTown(): string
    {
        return $this->town;
    }
    /**
     * SoldTo location's town code.
     *
     * @param string $town
     *
     * @return self
     */
    public function setTown(string $town): self
    {
        $this->town = $town;
        return $this;
    }
    /**
     * SoldTo location's postal code.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * SoldTo location's postal code.
     *
     * @param string $postalCode
     *
     * @return self
     */
    public function setPostalCode(string $postalCode): self
    {
        $this->postalCode = $postalCode;
        return $this;
    }
    /**
     * SoldTo location's country or territory code.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * SoldTo location's country or territory code.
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
}