<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupRateRequestPickupAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Detailed street address.
     * For Jan. 2010 release, only one AddressLine is allowed.
     *
     * @var string
     */
    public string $addressLine;
    /**
     * City or equivalent
     *
     * @var string
     */
    public string $city;
    /**
     * State province code or equivalent
     *
     * @var string
     */
    public string $stateProvince;
    /**
     * Postal code for countries with postal codes.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * Upper-case two-char long country code as defined by ISO-3166.
     * Refer to Country or Territory Codes in the Appendix for valid values.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Indicates if the pickup address is commerical or residential.
     * Valid values:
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
     * Detailed street address.
     * For Jan. 2010 release, only one AddressLine is allowed.
     *
     * @return string
     */
    public function getAddressLine(): string
    {
        return $this->addressLine;
    }
    /**
     * Detailed street address.
     * For Jan. 2010 release, only one AddressLine is allowed.
     *
     * @param string $addressLine
     *
     * @return self
     */
    public function setAddressLine(string $addressLine): self
    {
        $this->addressLine = $addressLine;
        return $this;
    }
    /**
     * City or equivalent
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * City or equivalent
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
     * State province code or equivalent
     *
     * @return string
     */
    public function getStateProvince(): string
    {
        return $this->stateProvince;
    }
    /**
     * State province code or equivalent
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
     * Postal code for countries with postal codes.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Postal code for countries with postal codes.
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
     * Upper-case two-char long country code as defined by ISO-3166.
     * Refer to Country or Territory Codes in the Appendix for valid values.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Upper-case two-char long country code as defined by ISO-3166.
     * Refer to Country or Territory Codes in the Appendix for valid values.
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
     * Indicates if the pickup address is commerical or residential.
     * Valid values:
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
     * Indicates if the pickup address is commerical or residential.
     * Valid values:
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