<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CommodityAdjustedWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Adjusted weight value for the commodity.
     *
     * @var string
     */
    public string $value;
    /**
     * Unit of Measurement container for the Adjusted weight.
     *
     * @var AdjustedWeightUnitOfMeasurement
     */
    public AdjustedWeightUnitOfMeasurement $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['value' => 'Value', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Adjusted weight value for the commodity.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Adjusted weight value for the commodity.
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
     * Unit of Measurement container for the Adjusted weight.
     *
     * @return AdjustedWeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): AdjustedWeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Unit of Measurement container for the Adjusted weight.
     *
     * @param AdjustedWeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(AdjustedWeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}