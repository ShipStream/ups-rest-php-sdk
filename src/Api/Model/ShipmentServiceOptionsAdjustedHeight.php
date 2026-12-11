<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsAdjustedHeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Adjusted Height value for the handling unit.
     *
     * @var string
     */
    public string $value;
    /**
     * Unit of Measurement container for the Adjusted height.
     *
     * @var AdjustedHeightUnitOfMeasurement
     */
    public AdjustedHeightUnitOfMeasurement $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['value' => 'Value', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Adjusted Height value for the handling unit.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Adjusted Height value for the handling unit.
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
     * Unit of Measurement container for the Adjusted height.
     *
     * @return AdjustedHeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): AdjustedHeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Unit of Measurement container for the Adjusted height.
     *
     * @param AdjustedHeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(AdjustedHeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}