<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationRequestPickupAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Company name
     *
     * @var string
     */
    public string $companyName;
    /**
     * Name of contact person
     *
     * @var string
     */
    public string $contactName;
    /**
     * Detailed street address. For Jan. 2010 release, only one AddressLine is allowed
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * Room number
     *
     * @var string
     */
    public string $room;
    /**
     * Floor number
     *
     * @var string
     */
    public string $floor;
    /**
     * City or equivalent
     *
     * @var string
     */
    public string $city;
    /**
     * State or province for postal countries; county for Ireland (IE) and district code for Hong Kong (HK)
     *
     * @var string
     */
    public string $stateProvince;
    /**
     * - Barrio for Mexico (MX)
     * - Urbanization for Puerto Rico (PR)
     * - Shire for United Kingdom (UK)
     *
     * @var string
     */
    public string $urbanization;
    /**
     * Postal code or equivalent for postal countries
     *
     * @var string
     */
    public string $postalCode;
    /**
     * The pickup country or territory code as defined by ISO-3166.
     * Refer to Country or Territory Codes in the Appendix for valid values.
     *
     * @var string
     */
    public string $countryCode;
    /**
     * Indicates if the pickup address is commercial or residential.
     * Valid values:
     * Y = Residential address
     * N = Non-residential (Commercial) address (default)
     *
     * @var string
     */
    public string $residentialIndicator;
    /**
     * The specific spot to pickup at the address.
     *
     * @var string
     */
    public string $pickupPoint;
    /**
     * Contact telephone number.
     *
     * @var PickupAddressPhone
     */
    public PickupAddressPhone $phone;
    public function definedProperties(): array
    {
        return ['companyName' => 'CompanyName', 'contactName' => 'ContactName', 'addressLine' => 'AddressLine', 'room' => 'Room', 'floor' => 'Floor', 'city' => 'City', 'stateProvince' => 'StateProvince', 'urbanization' => 'Urbanization', 'postalCode' => 'PostalCode', 'countryCode' => 'CountryCode', 'residentialIndicator' => 'ResidentialIndicator', 'pickupPoint' => 'PickupPoint', 'phone' => 'Phone'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Company name
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Company name
     *
     * @param string $companyName
     *
     * @return self
     */
    public function setCompanyName(string $companyName): self
    {
        $this->companyName = $companyName;
        return $this;
    }
    /**
     * Name of contact person
     *
     * @return string
     */
    public function getContactName(): string
    {
        return $this->contactName;
    }
    /**
     * Name of contact person
     *
     * @param string $contactName
     *
     * @return self
     */
    public function setContactName(string $contactName): self
    {
        $this->contactName = $contactName;
        return $this;
    }
    /**
     * Detailed street address. For Jan. 2010 release, only one AddressLine is allowed
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * Detailed street address. For Jan. 2010 release, only one AddressLine is allowed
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
     * Room number
     *
     * @return string
     */
    public function getRoom(): string
    {
        return $this->room;
    }
    /**
     * Room number
     *
     * @param string $room
     *
     * @return self
     */
    public function setRoom(string $room): self
    {
        $this->room = $room;
        return $this;
    }
    /**
     * Floor number
     *
     * @return string
     */
    public function getFloor(): string
    {
        return $this->floor;
    }
    /**
     * Floor number
     *
     * @param string $floor
     *
     * @return self
     */
    public function setFloor(string $floor): self
    {
        $this->floor = $floor;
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
     * State or province for postal countries; county for Ireland (IE) and district code for Hong Kong (HK)
     *
     * @return string
     */
    public function getStateProvince(): string
    {
        return $this->stateProvince;
    }
    /**
     * State or province for postal countries; county for Ireland (IE) and district code for Hong Kong (HK)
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
     * - Barrio for Mexico (MX)
     * - Urbanization for Puerto Rico (PR)
     * - Shire for United Kingdom (UK)
     *
     * @return string
     */
    public function getUrbanization(): string
    {
        return $this->urbanization;
    }
    /**
     * - Barrio for Mexico (MX)
     * - Urbanization for Puerto Rico (PR)
     * - Shire for United Kingdom (UK)
     *
     * @param string $urbanization
     *
     * @return self
     */
    public function setUrbanization(string $urbanization): self
    {
        $this->urbanization = $urbanization;
        return $this;
    }
    /**
     * Postal code or equivalent for postal countries
     *
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }
    /**
     * Postal code or equivalent for postal countries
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
     * The pickup country or territory code as defined by ISO-3166.
     * Refer to Country or Territory Codes in the Appendix for valid values.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * The pickup country or territory code as defined by ISO-3166.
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
     * Indicates if the pickup address is commercial or residential.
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
     * Indicates if the pickup address is commercial or residential.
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
    /**
     * The specific spot to pickup at the address.
     *
     * @return string
     */
    public function getPickupPoint(): string
    {
        return $this->pickupPoint;
    }
    /**
     * The specific spot to pickup at the address.
     *
     * @param string $pickupPoint
     *
     * @return self
     */
    public function setPickupPoint(string $pickupPoint): self
    {
        $this->pickupPoint = $pickupPoint;
        return $this;
    }
    /**
     * Contact telephone number.
     *
     * @return PickupAddressPhone
     */
    public function getPhone(): PickupAddressPhone
    {
        return $this->phone;
    }
    /**
     * Contact telephone number.
     *
     * @param PickupAddressPhone $phone
     *
     * @return self
     */
    public function setPhone(PickupAddressPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
}