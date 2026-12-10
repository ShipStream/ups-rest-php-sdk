<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FRSShipmentDataFreightDensityRate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Density is returned if the Shipper is eligible for Density based rate.   Valid values are 0 to 999.9
     *
     * @var string
     */
    public string $density;
    /**
     * Total Cubic feet is returned if the Shipper is eligible for Density based rate.   Valid values are 0 to 99999.999
     *
     * @var string
     */
    public string $totalCubicFeet;
    public function definedProperties(): array
    {
        return ['density' => 'Density', 'totalCubicFeet' => 'TotalCubicFeet'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Density is returned if the Shipper is eligible for Density based rate.   Valid values are 0 to 999.9
     *
     * @return string
     */
    public function getDensity(): string
    {
        return $this->density;
    }
    /**
     * Density is returned if the Shipper is eligible for Density based rate.   Valid values are 0 to 999.9
     *
     * @param string $density
     *
     * @return self
     */
    public function setDensity(string $density): self
    {
        $this->density = $density;
        return $this;
    }
    /**
     * Total Cubic feet is returned if the Shipper is eligible for Density based rate.   Valid values are 0 to 99999.999
     *
     * @return string
     */
    public function getTotalCubicFeet(): string
    {
        return $this->totalCubicFeet;
    }
    /**
     * Total Cubic feet is returned if the Shipper is eligible for Density based rate.   Valid values are 0 to 99999.999
     *
     * @param string $totalCubicFeet
     *
     * @return self
     */
    public function setTotalCubicFeet(string $totalCubicFeet): self
    {
        $this->totalCubicFeet = $totalCubicFeet;
        return $this;
    }
}