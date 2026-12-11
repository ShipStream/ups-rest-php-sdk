<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ServiceCenterLocationPickupFacilities implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Name of the facility
     *
     * @var string
     */
    public string $name;
    /**
     * Address of the facility
     *
     * @var PickupFacilitiesAddress
     */
    public PickupFacilitiesAddress $address;
    /**
     * SLIC code for the UPS Pickup facility
     *
     * @var string
     */
    public string $sLIC;
    /**
     * Freight or Package.
     *
     * @var string
     */
    public string $type;
    /**
     * Facility's Timezone. Format:
     * - America/New_York
     * - Asia/Hong_Kong
     * - Europe/London
     *
     * @var string
     */
    public string $timezone;
    /**
     * Phone Number of the Pickup Facility
     *
     * @var string
     */
    public string $phone;
    /**
     * Pickup Facilities Fax Number
     *
     * @var string
     */
    public string $fax;
    /**
     * Facility Time Container
     *
     * @var PickupFacilitiesFacilityTime
     */
    public PickupFacilitiesFacilityTime $facilityTime;
    /**
     * AirPort Code for destination/pickup facility.
     * Example: ATL (Atlanta)
     * If Airport code is not present "---" will be returned.
     *
     * @var string
     */
    public string $airportCode;
    /**
     * Sort Code for destination/pickup facility.
     * Example: V1
     *
     * @var string
     */
    public string $sortCode;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'address' => 'Address', 'sLIC' => 'SLIC', 'type' => 'Type', 'timezone' => 'Timezone', 'phone' => 'Phone', 'fax' => 'Fax', 'facilityTime' => 'FacilityTime', 'airportCode' => 'AirportCode', 'sortCode' => 'SortCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Name of the facility
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Name of the facility
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    /**
     * Address of the facility
     *
     * @return PickupFacilitiesAddress
     */
    public function getAddress(): PickupFacilitiesAddress
    {
        return $this->address;
    }
    /**
     * Address of the facility
     *
     * @param PickupFacilitiesAddress $address
     *
     * @return self
     */
    public function setAddress(PickupFacilitiesAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * SLIC code for the UPS Pickup facility
     *
     * @return string
     */
    public function getSLIC(): string
    {
        return $this->sLIC;
    }
    /**
     * SLIC code for the UPS Pickup facility
     *
     * @param string $sLIC
     *
     * @return self
     */
    public function setSLIC(string $sLIC): self
    {
        $this->sLIC = $sLIC;
        return $this;
    }
    /**
     * Freight or Package.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Freight or Package.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
    /**
     * Facility's Timezone. Format:
     * - America/New_York
     * - Asia/Hong_Kong
     * - Europe/London
     *
     * @return string
     */
    public function getTimezone(): string
    {
        return $this->timezone;
    }
    /**
     * Facility's Timezone. Format:
     * - America/New_York
     * - Asia/Hong_Kong
     * - Europe/London
     *
     * @param string $timezone
     *
     * @return self
     */
    public function setTimezone(string $timezone): self
    {
        $this->timezone = $timezone;
        return $this;
    }
    /**
     * Phone Number of the Pickup Facility
     *
     * @return string
     */
    public function getPhone(): string
    {
        return $this->phone;
    }
    /**
     * Phone Number of the Pickup Facility
     *
     * @param string $phone
     *
     * @return self
     */
    public function setPhone(string $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * Pickup Facilities Fax Number
     *
     * @return string
     */
    public function getFax(): string
    {
        return $this->fax;
    }
    /**
     * Pickup Facilities Fax Number
     *
     * @param string $fax
     *
     * @return self
     */
    public function setFax(string $fax): self
    {
        $this->fax = $fax;
        return $this;
    }
    /**
     * Facility Time Container
     *
     * @return PickupFacilitiesFacilityTime
     */
    public function getFacilityTime(): PickupFacilitiesFacilityTime
    {
        return $this->facilityTime;
    }
    /**
     * Facility Time Container
     *
     * @param PickupFacilitiesFacilityTime $facilityTime
     *
     * @return self
     */
    public function setFacilityTime(PickupFacilitiesFacilityTime $facilityTime): self
    {
        $this->facilityTime = $facilityTime;
        return $this;
    }
    /**
     * AirPort Code for destination/pickup facility.
     * Example: ATL (Atlanta)
     * If Airport code is not present "---" will be returned.
     *
     * @return string
     */
    public function getAirportCode(): string
    {
        return $this->airportCode;
    }
    /**
     * AirPort Code for destination/pickup facility.
     * Example: ATL (Atlanta)
     * If Airport code is not present "---" will be returned.
     *
     * @param string $airportCode
     *
     * @return self
     */
    public function setAirportCode(string $airportCode): self
    {
        $this->airportCode = $airportCode;
        return $this;
    }
    /**
     * Sort Code for destination/pickup facility.
     * Example: V1
     *
     * @return string
     */
    public function getSortCode(): string
    {
        return $this->sortCode;
    }
    /**
     * Sort Code for destination/pickup facility.
     * Example: V1
     *
     * @param string $sortCode
     *
     * @return self
     */
    public function setSortCode(string $sortCode): self
    {
        $this->sortCode = $sortCode;
        return $this;
    }
}