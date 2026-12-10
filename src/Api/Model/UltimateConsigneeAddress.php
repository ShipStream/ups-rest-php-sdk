<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UltimateConsigneeAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Address line of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * City of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @var string
     */
    public string $city;
    /**
     * State of the Ultimate consignee.  Applicable for EEI form only. Required for certain countries or territories. The length of the postal code depends on the country or territory code
     *
     * @var string
     */
    public string $stateProvinceCode;
    /**
     * Town of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @var string
     */
    public string $town;
    /**
     * Postal code of the Ultimate consignee.  Applicable for EEI form only. Required for certain countries or territories. The length of the postal code depends on the country or territory code.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * Country or Territory code of the Ultimate consignee.  Applicable for EEI form only.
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
     * Address line of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * Address line of the Ultimate consignee.  Applicable for EEI form only.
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
     * City of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * City of the Ultimate consignee.  Applicable for EEI form only.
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
     * State of the Ultimate consignee.  Applicable for EEI form only. Required for certain countries or territories. The length of the postal code depends on the country or territory code
     *
     * @return string
     */
    public function getStateProvinceCode(): string
    {
        return $this->stateProvinceCode;
    }
    /**
     * State of the Ultimate consignee.  Applicable for EEI form only. Required for certain countries or territories. The length of the postal code depends on the country or territory code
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
     * Town of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getTown(): string
    {
        return $this->town;
    }
    /**
     * Town of the Ultimate consignee.  Applicable for EEI form only.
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
     * Postal code of the Ultimate consignee.  Applicable for EEI form only. Required for certain countries or territories. The length of the postal code depends on the country or territory code.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Postal code of the Ultimate consignee.  Applicable for EEI form only. Required for certain countries or territories. The length of the postal code depends on the country or territory code.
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
     * Country or Territory code of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Country or Territory code of the Ultimate consignee.  Applicable for EEI form only.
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