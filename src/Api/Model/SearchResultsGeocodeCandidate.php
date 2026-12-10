<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SearchResultsGeocodeCandidate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains all of the basic information about candidate address.
     *
     * @var GeocodeCandidateAddressKeyFormat
     */
    public GeocodeCandidateAddressKeyFormat $addressKeyFormat;
    /**
     * Geocode is the latitude and longitude of the origin candidate.
     *
     * @var GeocodeCandidateGeocode
     */
    public GeocodeCandidateGeocode $geocode;
    /**
     * If a Landmark code was provided in the request, a candidate list of Landmark Names will be returned along with the corresponding address and Geocode.
     *
     * @var string
     */
    public string $landmarkName;
    public function definedProperties(): array
    {
        return ['addressKeyFormat' => 'AddressKeyFormat', 'geocode' => 'Geocode', 'landmarkName' => 'LandmarkName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains all of the basic information about candidate address.
     *
     * @return GeocodeCandidateAddressKeyFormat
     */
    public function getAddressKeyFormat(): GeocodeCandidateAddressKeyFormat
    {
        return $this->addressKeyFormat;
    }
    /**
     * Contains all of the basic information about candidate address.
     *
     * @param GeocodeCandidateAddressKeyFormat $addressKeyFormat
     *
     * @return self
     */
    public function setAddressKeyFormat(GeocodeCandidateAddressKeyFormat $addressKeyFormat): self
    {
        $this->addressKeyFormat = $addressKeyFormat;
        return $this;
    }
    /**
     * Geocode is the latitude and longitude of the origin candidate.
     *
     * @return GeocodeCandidateGeocode
     */
    public function getGeocode(): GeocodeCandidateGeocode
    {
        return $this->geocode;
    }
    /**
     * Geocode is the latitude and longitude of the origin candidate.
     *
     * @param GeocodeCandidateGeocode $geocode
     *
     * @return self
     */
    public function setGeocode(GeocodeCandidateGeocode $geocode): self
    {
        $this->geocode = $geocode;
        return $this;
    }
    /**
     * If a Landmark code was provided in the request, a candidate list of Landmark Names will be returned along with the corresponding address and Geocode.
     *
     * @return string
     */
    public function getLandmarkName(): string
    {
        return $this->landmarkName;
    }
    /**
     * If a Landmark code was provided in the request, a candidate list of Landmark Names will be returned along with the corresponding address and Geocode.
     *
     * @param string $landmarkName
     *
     * @return self
     */
    public function setLandmarkName(string $landmarkName): self
    {
        $this->landmarkName = $landmarkName;
        return $this;
    }
}