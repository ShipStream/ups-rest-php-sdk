<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RemitToAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Payee Street address for the COD charges.
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * Payee city code for the COD charges.
     *
     * @var string
     */
    public string $city;
    /**
     * Payee state or province code for the COD charges.
     *
     * @var string
     */
    public string $stateProvinceCode;
    /**
     * Payee town code for the COD charges.
     *
     * @var string
     */
    public string $town;
    /**
     * Payee postal code for the COD charges.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * Payee country or territory code for the COD charges.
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
     * Payee Street address for the COD charges.
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * Payee Street address for the COD charges.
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
     * Payee city code for the COD charges.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * Payee city code for the COD charges.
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
     * Payee state or province code for the COD charges.
     *
     * @return string
     */
    public function getStateProvinceCode(): string
    {
        return $this->stateProvinceCode;
    }
    /**
     * Payee state or province code for the COD charges.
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
     * Payee town code for the COD charges.
     *
     * @return string
     */
    public function getTown(): string
    {
        return $this->town;
    }
    /**
     * Payee town code for the COD charges.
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
     * Payee postal code for the COD charges.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Payee postal code for the COD charges.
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
     * Payee country or territory code for the COD charges.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Payee country or territory code for the COD charges.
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