<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreNotificationShipmentShipFromAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Ship From street address including name and number (when applicable).
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * The Ship From city.
     *
     * @var string
     */
    public string $city;
    /**
     * The Ship From location's state or province code.
     *
     * @var string
     */
    public string $stateProvinceCode;
    /**
     * The Ship From location's postal code. 9 characters are accepted.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * The Ship From location's country or territory code.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['addressLine' => 'AddressLine', 'city' => 'City', 'stateProvinceCode' => 'StateProvinceCode', 'postalCode' => 'PostalCode', 'countryCode' => 'CountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The Ship From street address including name and number (when applicable).
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * The Ship From street address including name and number (when applicable).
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
     * The Ship From city.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * The Ship From city.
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
     * The Ship From location's state or province code.
     *
     * @return string
     */
    public function getStateProvinceCode(): string
    {
        return $this->stateProvinceCode;
    }
    /**
     * The Ship From location's state or province code.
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
     * The Ship From location's postal code. 9 characters are accepted.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * The Ship From location's postal code. 9 characters are accepted.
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
     * The Ship From location's country or territory code.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * The Ship From location's country or territory code.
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