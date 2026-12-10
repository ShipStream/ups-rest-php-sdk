<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationDistance implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The straight line distance from the origin to the UPS location. Distance value may include one decimal and followed by one decimal place.
     *
     * @var string
     */
    public string $value;
    /**
     * The unit of measurement the user will see for the distance is based on the user input provided in the search request.
     *
     * @var DistanceUnitOfMeasurement
     */
    public DistanceUnitOfMeasurement $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['value' => 'Value', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The straight line distance from the origin to the UPS location. Distance value may include one decimal and followed by one decimal place.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * The straight line distance from the origin to the UPS location. Distance value may include one decimal and followed by one decimal place.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->value = $value;
        return $this;
    }
    /**
     * The unit of measurement the user will see for the distance is based on the user input provided in the search request.
     *
     * @return DistanceUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): DistanceUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * The unit of measurement the user will see for the distance is based on the user input provided in the search request.
     *
     * @param DistanceUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(DistanceUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}