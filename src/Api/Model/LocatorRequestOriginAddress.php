<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorRequestOriginAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Geocode is the latitude and longitude of the origin address.
     *
     * @var OriginAddressGeocode
     */
    public OriginAddressGeocode $geocode;
    /**
     * Contains all of the basic information about the origin such as: Address Lines, City, State/Province, Postal Code and Country or Territory Code.
     * The element CountryCode is required.
     *
     * @var OriginAddressAddressKeyFormat
     */
    public OriginAddressAddressKeyFormat $addressKeyFormat;
    /**
     * If present, indicates the maximum number of locations the client wishes to receive in an address candidate response where the provided origin information is insufficient to accurately establish location.
     * 
     * Valid values: 1-50, default 10
     *
     * @var string
     */
    public string $maximumListSize;
    public function definedProperties(): array
    {
        return ['geocode' => 'Geocode', 'addressKeyFormat' => 'AddressKeyFormat', 'maximumListSize' => 'MaximumListSize'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Geocode is the latitude and longitude of the origin address.
     *
     * @return OriginAddressGeocode
     */
    public function getGeocode(): OriginAddressGeocode
    {
        return $this->geocode;
    }
    /**
     * Geocode is the latitude and longitude of the origin address.
     *
     * @param OriginAddressGeocode $geocode
     *
     * @return self
     */
    public function setGeocode(OriginAddressGeocode $geocode): self
    {
        $this->geocode = $geocode;
        return $this;
    }
    /**
     * Contains all of the basic information about the origin such as: Address Lines, City, State/Province, Postal Code and Country or Territory Code.
     * The element CountryCode is required.
     *
     * @return OriginAddressAddressKeyFormat
     */
    public function getAddressKeyFormat(): OriginAddressAddressKeyFormat
    {
        return $this->addressKeyFormat;
    }
    /**
     * Contains all of the basic information about the origin such as: Address Lines, City, State/Province, Postal Code and Country or Territory Code.
     * The element CountryCode is required.
     *
     * @param OriginAddressAddressKeyFormat $addressKeyFormat
     *
     * @return self
     */
    public function setAddressKeyFormat(OriginAddressAddressKeyFormat $addressKeyFormat): self
    {
        $this->addressKeyFormat = $addressKeyFormat;
        return $this;
    }
    /**
     * If present, indicates the maximum number of locations the client wishes to receive in an address candidate response where the provided origin information is insufficient to accurately establish location.
     *
     * Valid values: 1-50, default 10
     *
     * @return string
     */
    public function getMaximumListSize(): string
    {
        return $this->maximumListSize;
    }
    /**
     * If present, indicates the maximum number of locations the client wishes to receive in an address candidate response where the provided origin information is insufficient to accurately establish location.
     *
     * Valid values: 1-50, default 10
     *
     * @param string $maximumListSize
     *
     * @return self
     */
    public function setMaximumListSize(string $maximumListSize): self
    {
        $this->maximumListSize = $maximumListSize;
        return $this;
    }
}