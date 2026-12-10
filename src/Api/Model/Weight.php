<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Weight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The weight units of measurement. Valid values: 'LBS' - pounds. 'KGS' - kilograms.
     *
     * @var string
     */
    public string $unitOfMeasurement;
    /**
     * The weight units of measurement. Valid values: 'LBS' - pounds. 'KGS' - kilograms.
     *
     * @var string
     */
    public string $weight;
    public function definedProperties(): array
    {
        return ['unitOfMeasurement' => 'unitOfMeasurement', 'weight' => 'weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The weight units of measurement. Valid values: 'LBS' - pounds. 'KGS' - kilograms.
     *
     * @return string
     */
    public function getUnitOfMeasurement(): string
    {
        return $this->unitOfMeasurement;
    }
    /**
     * The weight units of measurement. Valid values: 'LBS' - pounds. 'KGS' - kilograms.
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
    /**
     * The weight units of measurement. Valid values: 'LBS' - pounds. 'KGS' - kilograms.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * The weight units of measurement. Valid values: 'LBS' - pounds. 'KGS' - kilograms.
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