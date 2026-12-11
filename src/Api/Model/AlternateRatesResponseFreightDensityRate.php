<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AlternateRatesResponseFreightDensityRate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Density is returned if the Shipper is eligible for Density based rate.
     *
     * @var string
     */
    public string $density;
    /**
     * TotalCubic feet is returned if the Shipper is eligible for Density based rate.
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
     * Density is returned if the Shipper is eligible for Density based rate.
     *
     * @return string
     */
    public function getDensity(): string
    {
        return $this->density;
    }
    /**
     * Density is returned if the Shipper is eligible for Density based rate.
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
     * TotalCubic feet is returned if the Shipper is eligible for Density based rate.
     *
     * @return string
     */
    public function getTotalCubicFeet(): string
    {
        return $this->totalCubicFeet;
    }
    /**
     * TotalCubic feet is returned if the Shipper is eligible for Density based rate.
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