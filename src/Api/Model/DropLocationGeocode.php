<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationGeocode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The latitude of the location address or the center point of the area code.
     *
     * @var string
     */
    public string $latitude;
    /**
     * The longitude of the location address or the center point of the area code.
     *
     * @var string
     */
    public string $longitude;
    public function definedProperties(): array
    {
        return ['latitude' => 'Latitude', 'longitude' => 'Longitude'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The latitude of the location address or the center point of the area code.
     *
     * @return string
     */
    public function getLatitude(): string
    {
        return $this->latitude;
    }
    /**
     * The latitude of the location address or the center point of the area code.
     *
     * @param string $latitude
     *
     * @return self
     */
    public function setLatitude(string $latitude): self
    {
        $this->latitude = $latitude;
        return $this;
    }
    /**
     * The longitude of the location address or the center point of the area code.
     *
     * @return string
     */
    public function getLongitude(): string
    {
        return $this->longitude;
    }
    /**
     * The longitude of the location address or the center point of the area code.
     *
     * @param string $longitude
     *
     * @return self
     */
    public function setLongitude(string $longitude): self
    {
        $this->longitude = $longitude;
        return $this;
    }
}