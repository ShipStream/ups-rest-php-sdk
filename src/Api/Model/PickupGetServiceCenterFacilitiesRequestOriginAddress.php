<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupGetServiceCenterFacilitiesRequestOriginAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search.  Conditionally required if proximitySearchIndicator is present.
     *
     * @var string
     */
    public string $streetAddress;
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search  Conditionally required if proximitySearchIndicator is present.
     *
     * @var string
     */
    public string $city;
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search.  Conditionally required if proximitySearchIndicator is present and if country or territory is US/CA/IE/HK.
     *
     * @var string
     */
    public string $stateProvince;
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search  Conditionally required if proximitySearchIndicator is present and if country or territory has postal code.It does not apply to non-postal countries such as IE and HK.
     *
     * @var string
     */
    public string $postalCode;
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Origin Search Criteria Container  Required if Proximity SearchIndicator is present.
     *
     * @var OriginAddressOriginSearchCriteria
     */
    public OriginAddressOriginSearchCriteria $originSearchCriteria;
    public function definedProperties(): array
    {
        return ['streetAddress' => 'StreetAddress', 'city' => 'City', 'stateProvince' => 'StateProvince', 'postalCode' => 'PostalCode', 'countryCode' => 'CountryCode', 'originSearchCriteria' => 'OriginSearchCriteria'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search.  Conditionally required if proximitySearchIndicator is present.
     *
     * @return string
     */
    public function getStreetAddress(): string
    {
        return $this->streetAddress;
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search.  Conditionally required if proximitySearchIndicator is present.
     *
     * @param string $streetAddress
     *
     * @return self
     */
    public function setStreetAddress(string $streetAddress): self
    {
        $this->streetAddress = $streetAddress;
        return $this;
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search  Conditionally required if proximitySearchIndicator is present.
     *
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search  Conditionally required if proximitySearchIndicator is present.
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
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search.  Conditionally required if proximitySearchIndicator is present and if country or territory is US/CA/IE/HK.
     *
     * @return string
     */
    public function getStateProvince(): string
    {
        return $this->stateProvince;
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search.  Conditionally required if proximitySearchIndicator is present and if country or territory is US/CA/IE/HK.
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
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search  Conditionally required if proximitySearchIndicator is present and if country or territory has postal code.It does not apply to non-postal countries such as IE and HK.
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search  Conditionally required if proximitySearchIndicator is present and if country or territory has postal code.It does not apply to non-postal countries such as IE and HK.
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
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Indicates the address of the shipper to allow for the nearest Drop off facility Search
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
     * Origin Search Criteria Container  Required if Proximity SearchIndicator is present.
     *
     * @return OriginAddressOriginSearchCriteria
     */
    public function getOriginSearchCriteria(): OriginAddressOriginSearchCriteria
    {
        return $this->originSearchCriteria;
    }
    /**
     * Origin Search Criteria Container  Required if Proximity SearchIndicator is present.
     *
     * @param OriginAddressOriginSearchCriteria $originSearchCriteria
     *
     * @return self
     */
    public function setOriginSearchCriteria(OriginAddressOriginSearchCriteria $originSearchCriteria): self
    {
        $this->originSearchCriteria = $originSearchCriteria;
        return $this;
    }
}