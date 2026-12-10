<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CandidateAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Spelled out country name.
     *
     * @var string
     */
    public string $countryName;
    /**
     * Country code, follows ISO-defined country codes.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Present on response when candidate value has a political division 1 value available.
     *
     * @var string
     */
    public string $stateProvince;
    /**
     * Present on response when candidate value has a political division 2 value available.
     *
     * @var string
     */
    public string $city;
    /**
     * Present on response when candidate value has a political division 3 value available.
     *
     * @var string
     */
    public string $town;
    /**
     * Present on response when candidate has a postal code value available
     *
     * @var string
     */
    public string $postalCode;
    /**
     * Present on response when candidate value has a postal code range value available. This is the postal range low value.
     *
     * @var string
     */
    public string $postalCodeLow;
    /**
     * Present on response when candidate value has a postal code range value available. This is the postal range high value.
     *
     * @var string
     */
    public string $postalCodeHigh;
    public function definedProperties(): array
    {
        return ['countryName' => 'countryName', 'countryCode' => 'countryCode', 'stateProvince' => 'stateProvince', 'city' => 'city', 'town' => 'town', 'postalCode' => 'postalCode', 'postalCodeLow' => 'postalCodeLow', 'postalCodeHigh' => 'postalCodeHigh'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Spelled out country name.
     *
     * @return string
     */
    public function getCountryName(): string
    {
        return $this->countryName;
    }
    /**
     * Spelled out country name.
     *
     * @param string $countryName
     *
     * @return self
     */
    public function setCountryName(string $countryName): self
    {
        $this->countryName = $countryName;
        return $this;
    }
    /**
     * Country code, follows ISO-defined country codes.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Country code, follows ISO-defined country codes.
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
     * Present on response when candidate value has a political division 1 value available.
     *
     * @return string
     */
    public function getStateProvince(): string
    {
        return $this->stateProvince;
    }
    /**
     * Present on response when candidate value has a political division 1 value available.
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
     * Present on response when candidate value has a political division 2 value available.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * Present on response when candidate value has a political division 2 value available.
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
     * Present on response when candidate value has a political division 3 value available.
     *
     * @return string
     */
    public function getTown(): string
    {
        return $this->town;
    }
    /**
     * Present on response when candidate value has a political division 3 value available.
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
     * Present on response when candidate has a postal code value available
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Present on response when candidate has a postal code value available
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
     * Present on response when candidate value has a postal code range value available. This is the postal range low value.
     *
     * @return string
     */
    public function getPostalCodeLow(): string
    {
        return $this->postalCodeLow;
    }
    /**
     * Present on response when candidate value has a postal code range value available. This is the postal range low value.
     *
     * @param string $postalCodeLow
     *
     * @return self
     */
    public function setPostalCodeLow(string $postalCodeLow): self
    {
        $this->postalCodeLow = $postalCodeLow;
        return $this;
    }
    /**
     * Present on response when candidate value has a postal code range value available. This is the postal range high value.
     *
     * @return string
     */
    public function getPostalCodeHigh(): string
    {
        return $this->postalCodeHigh;
    }
    /**
     * Present on response when candidate value has a postal code range value available. This is the postal range high value.
     *
     * @param string $postalCodeHigh
     *
     * @return self
     */
    public function setPostalCodeHigh(string $postalCodeHigh): self
    {
        $this->postalCodeHigh = $postalCodeHigh;
        return $this;
    }
}