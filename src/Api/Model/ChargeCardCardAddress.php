<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChargeCardCardAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Address Lines of the credit card billing address.  Max of three address lines can be provided.
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * Charge card billing city
     *
     * @var string
     */
    public string $city;
    /**
     * Charge card billing State province code
     *
     * @var string
     */
    public string $stateProvince;
    /**
     * Charge card billing address postal code.  This is a required field for postal countries.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * Charge card billing address country or territory code defined by ISO-3166.
     * 
     * Upper-case two letter string. For Discover card it should be US.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['addressLine' => 'AddressLine', 'city' => 'City', 'stateProvince' => 'StateProvince', 'postalCode' => 'PostalCode', 'countryCode' => 'CountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Address Lines of the credit card billing address.  Max of three address lines can be provided.
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * Address Lines of the credit card billing address.  Max of three address lines can be provided.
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
     * Charge card billing city
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * Charge card billing city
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
     * Charge card billing State province code
     *
     * @return string
     */
    public function getStateProvince(): string
    {
        return $this->stateProvince;
    }
    /**
     * Charge card billing State province code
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
     * Charge card billing address postal code.  This is a required field for postal countries.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Charge card billing address postal code.  This is a required field for postal countries.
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
     * Charge card billing address country or territory code defined by ISO-3166.
     *
     * Upper-case two letter string. For Discover card it should be US.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Charge card billing address country or territory code defined by ISO-3166.
     *
     * Upper-case two letter string. For Discover card it should be US.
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