<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropOffFacilitiesAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Address Line of the Facility.
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * Facilities City.
     *
     * @var string
     */
    public string $city;
    /**
     * Facility state or province code.
     *
     * @var string
     */
    public string $stateProvince;
    /**
     * Facility Postal Code.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * UPS Drop Off facility country or territory code.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Indicates if the pickup address is a residential place or not.
     * Valid Values:
     * Y = Residential address
     * N = Non-residential (Commercial) address (default)
     *
     * @var string
     */
    public string $residentialIndicator;
    public function definedProperties(): array
    {
        return ['addressLine' => 'AddressLine', 'city' => 'City', 'stateProvince' => 'StateProvince', 'postalCode' => 'PostalCode', 'countryCode' => 'CountryCode', 'residentialIndicator' => 'ResidentialIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Address Line of the Facility.
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * Address Line of the Facility.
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
     * Facilities City.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * Facilities City.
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
     * Facility state or province code.
     *
     * @return string
     */
    public function getStateProvince(): string
    {
        return $this->stateProvince;
    }
    /**
     * Facility state or province code.
     *
     * @param string $stateProvince
     *
     * @return self
     */
    public function setStateProvince(string $stateProvince): self
    {
        $this->stateProvince = $stateProvince;
        return $this;
    }
    /**
     * Facility Postal Code.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Facility Postal Code.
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
     * UPS Drop Off facility country or territory code.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * UPS Drop Off facility country or territory code.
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
     * Indicates if the pickup address is a residential place or not.
     * Valid Values:
     * Y = Residential address
     * N = Non-residential (Commercial) address (default)
     *
     * @return string
     */
    public function getResidentialIndicator(): string
    {
        return $this->residentialIndicator;
    }
    /**
     * Indicates if the pickup address is a residential place or not.
     * Valid Values:
     * Y = Residential address
     * N = Non-residential (Commercial) address (default)
     *
     * @param string $residentialIndicator
     *
     * @return self
     */
    public function setResidentialIndicator(string $residentialIndicator): self
    {
        $this->residentialIndicator = $residentialIndicator;
        return $this;
    }
}