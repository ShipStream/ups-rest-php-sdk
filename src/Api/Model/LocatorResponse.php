<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for Response.
     *
     * @var LocatorResponseResponse
     */
    public LocatorResponseResponse $response;
    /**
     * Geocode is the latitude and longitude of the origin address. The Geocode is provided in the first successful response. Required to be returned when the origin address or phone number is submitted in the request.Will not be returned when the  requestoption =64
     *
     * @var LocatorResponseGeocode
     */
    public LocatorResponseGeocode $geocode;
    /**
     * Container for search results.
     *
     * @var LocatorResponseSearchResults
     */
    public LocatorResponseSearchResults $searchResults;
    /**
     * Confidence level.
     * Valid values: True or False
     *
     * @var string
     */
    public string $allowAllConfidenceLevels;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'geocode' => 'Geocode', 'searchResults' => 'SearchResults', 'allowAllConfidenceLevels' => 'AllowAllConfidenceLevels'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for Response.
     *
     * @return LocatorResponseResponse
     */
    public function getResponse(): LocatorResponseResponse
    {
        return $this->response;
    }
    /**
     * Container for Response.
     *
     * @param LocatorResponseResponse $response
     *
     * @return self
     */
    public function setResponse(LocatorResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Geocode is the latitude and longitude of the origin address. The Geocode is provided in the first successful response. Required to be returned when the origin address or phone number is submitted in the request.Will not be returned when the  requestoption =64
     *
     * @return LocatorResponseGeocode
     */
    public function getGeocode(): LocatorResponseGeocode
    {
        return $this->geocode;
    }
    /**
     * Geocode is the latitude and longitude of the origin address. The Geocode is provided in the first successful response. Required to be returned when the origin address or phone number is submitted in the request.Will not be returned when the  requestoption =64
     *
     * @param LocatorResponseGeocode $geocode
     *
     * @return self
     */
    public function setGeocode(LocatorResponseGeocode $geocode): self
    {
        $this->geocode = $geocode;
        return $this;
    }
    /**
     * Container for search results.
     *
     * @return LocatorResponseSearchResults
     */
    public function getSearchResults(): LocatorResponseSearchResults
    {
        return $this->searchResults;
    }
    /**
     * Container for search results.
     *
     * @param LocatorResponseSearchResults $searchResults
     *
     * @return self
     */
    public function setSearchResults(LocatorResponseSearchResults $searchResults): self
    {
        $this->searchResults = $searchResults;
        return $this;
    }
    /**
     * Confidence level.
     * Valid values: True or False
     *
     * @return string
     */
    public function getAllowAllConfidenceLevels(): string
    {
        return $this->allowAllConfidenceLevels;
    }
    /**
     * Confidence level.
     * Valid values: True or False
     *
     * @param string $allowAllConfidenceLevels
     *
     * @return self
     */
    public function setAllowAllConfidenceLevels(string $allowAllConfidenceLevels): self
    {
        $this->allowAllConfidenceLevels = $allowAllConfidenceLevels;
        return $this;
    }
}