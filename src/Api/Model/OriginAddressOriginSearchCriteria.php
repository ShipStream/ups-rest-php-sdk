<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class OriginAddressOriginSearchCriteria implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Search Request range. Valied values:
     * - 1 to 200
     * 
     * Default: 200
     *
     * @var string
     */
    public string $searchRadius;
    /**
     * Unit of Measure  Required if ProximitySearchIndicator is present. Example: MI or KM
     *
     * @var string
     */
    public string $distanceUnitOfMeasure;
    /**
     * Maximum Number of locations. Valied values:
     * - 1 to 100
     * 
     * Default: 100
     *
     * @var string
     */
    public string $maximumLocation;
    public function definedProperties(): array
    {
        return ['searchRadius' => 'SearchRadius', 'distanceUnitOfMeasure' => 'DistanceUnitOfMeasure', 'maximumLocation' => 'MaximumLocation'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Search Request range. Valied values:
     * - 1 to 200
     *
     * Default: 200
     *
     * @return string
     */
    public function getSearchRadius(): string
    {
        return $this->searchRadius;
    }
    /**
     * Search Request range. Valied values:
     * - 1 to 200
     *
     * Default: 200
     *
     * @param string $searchRadius
     *
     * @return self
     */
    public function setSearchRadius(string $searchRadius): self
    {
        $this->searchRadius = $searchRadius;
        return $this;
    }
    /**
     * Unit of Measure  Required if ProximitySearchIndicator is present. Example: MI or KM
     *
     * @return string
     */
    public function getDistanceUnitOfMeasure(): string
    {
        return $this->distanceUnitOfMeasure;
    }
    /**
     * Unit of Measure  Required if ProximitySearchIndicator is present. Example: MI or KM
     *
     * @param string $distanceUnitOfMeasure
     *
     * @return self
     */
    public function setDistanceUnitOfMeasure(string $distanceUnitOfMeasure): self
    {
        $this->distanceUnitOfMeasure = $distanceUnitOfMeasure;
        return $this;
    }
    /**
     * Maximum Number of locations. Valied values:
     * - 1 to 100
     *
     * Default: 100
     *
     * @return string
     */
    public function getMaximumLocation(): string
    {
        return $this->maximumLocation;
    }
    /**
     * Maximum Number of locations. Valied values:
     * - 1 to 100
     *
     * Default: 100
     *
     * @param string $maximumLocation
     *
     * @return self
     */
    public function setMaximumLocation(string $maximumLocation): self
    {
        $this->maximumLocation = $maximumLocation;
        return $this;
    }
}