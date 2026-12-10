<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageDimensionalWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UnitOfMeasurement Container.
     *
     * @var DimensionalWeightUnitOfMeasurement
     */
    public DimensionalWeightUnitOfMeasurement $unitOfMeasurement;
    /**
     * The value of package dimensional weight. A value of zero should be used for letters.
     *
     * @var string
     */
    public string $weight;
    public function definedProperties(): array
    {
        return ['unitOfMeasurement' => 'UnitOfMeasurement', 'weight' => 'Weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @return DimensionalWeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): DimensionalWeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @param DimensionalWeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(DimensionalWeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * The value of package dimensional weight. A value of zero should be used for letters.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * The value of package dimensional weight. A value of zero should be used for letters.
     *
     * @param string $weight
     *
     * @return self
     */
    public function setWeight(string $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}