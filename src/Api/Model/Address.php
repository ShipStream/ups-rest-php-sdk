<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Address implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The physical street address line 1.
     *
     * @var string|null
     */
    public ?string $addressLine1;
    /**
     * The physical street address line 2.
     *
     * @var string|null
     */
    public ?string $addressLine2;
    /**
     * The physical street address line 3.
     *
     * @var string|null
     */
    public ?string $addressLine3;
    /**
     * The physical address city.
     *
     * @var string|null
     */
    public ?string $city;
    /**
     * The physical address country.
     *
     * @var string
     */
    public string $country;
    /**
     * The physical address country code.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * The physical address postal code.
     *
     * @var string|null
     */
    public ?string $postalCode;
    /**
     * The physical address state or province.
     *
     * @var string|null
     */
    public ?string $stateProvince;
    public function definedProperties(): array
    {
        return ['addressLine1' => 'addressLine1', 'addressLine2' => 'addressLine2', 'addressLine3' => 'addressLine3', 'city' => 'city', 'country' => 'country', 'countryCode' => 'countryCode', 'postalCode' => 'postalCode', 'stateProvince' => 'stateProvince'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The physical street address line 1.
     *
     * @return string|null
     */
    public function getAddressLine1(): ?string
    {
        return $this->addressLine1 ?? null;
    }
    /**
     * The physical street address line 1.
     *
     * @param string|null $addressLine1
     *
     * @return self
     */
    public function setAddressLine1(?string $addressLine1): self
    {
        $this->addressLine1 = $addressLine1;
        return $this;
    }
    /**
     * The physical street address line 2.
     *
     * @return string|null
     */
    public function getAddressLine2(): ?string
    {
        return $this->addressLine2 ?? null;
    }
    /**
     * The physical street address line 2.
     *
     * @param string|null $addressLine2
     *
     * @return self
     */
    public function setAddressLine2(?string $addressLine2): self
    {
        $this->addressLine2 = $addressLine2;
        return $this;
    }
    /**
     * The physical street address line 3.
     *
     * @return string|null
     */
    public function getAddressLine3(): ?string
    {
        return $this->addressLine3 ?? null;
    }
    /**
     * The physical street address line 3.
     *
     * @param string|null $addressLine3
     *
     * @return self
     */
    public function setAddressLine3(?string $addressLine3): self
    {
        $this->addressLine3 = $addressLine3;
        return $this;
    }
    /**
     * The physical address city.
     *
     * @return string|null
     */
    public function getCity(): ?string
    {
        return $this->city ?? null;
    }
    /**
     * The physical address city.
     *
     * @param string|null $city
     *
     * @return self
     */
    public function setCity(?string $city): self
    {
        $this->city = $city;
        return $this;
    }
    /**
     * The physical address country.
     *
     * @return string
     */
    public function getCountry(): string
    {
        return $this->country;
    }
    /**
     * The physical address country.
     *
     * @param string $country
     *
     * @return self
     */
    public function setCountry(string $country): self
    {
        $this->country = $country;
        return $this;
    }
    /**
     * The physical address country code.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * The physical address country code.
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
     * The physical address postal code.
     *
     * @return string|null
     */
    public function getPostalCode(): ?string
    {
        return $this->postalCode ?? null;
    }
    /**
     * The physical address postal code.
     *
     * @param string|null $postalCode
     *
     * @return self
     */
    public function setPostalCode(?string $postalCode): self
    {
        $this->postalCode = $postalCode;
        return $this;
    }
    /**
     * The physical address state or province.
     *
     * @return string|null
     */
    public function getStateProvince(): ?string
    {
        return $this->stateProvince ?? null;
    }
    /**
     * The physical address state or province.
     *
     * @param string|null $stateProvince
     *
     * @return self
     */
    public function setStateProvince(?string $stateProvince): self
    {
        $this->stateProvince = $stateProvince;
        return $this;
    }
}