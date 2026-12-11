<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationRequestTotalWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The weight of the package.
     * One decimal digit is allowed. Example: 10.9
     *
     * @var string
     */
    public string $weight;
    /**
     * The code representing the unit of measurement associated with the package.
     * LBS = Pounds
     * KGS = Kilograms
     *
     * @var string
     */
    public string $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['weight' => 'Weight', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The weight of the package.
     * One decimal digit is allowed. Example: 10.9
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * The weight of the package.
     * One decimal digit is allowed. Example: 10.9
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
    /**
     * The code representing the unit of measurement associated with the package.
     * LBS = Pounds
     * KGS = Kilograms
     *
     * @return string
     */
    public function getUnitOfMeasurement(): string
    {
        return $this->unitOfMeasurement;
    }
    /**
     * The code representing the unit of measurement associated with the package.
     * LBS = Pounds
     * KGS = Kilograms
     *
     * @param string $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(string $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}