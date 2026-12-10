<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsOverSeasLeg implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dimensions Container.
     *
     * @var OverSeasLegDimensions
     */
    public OverSeasLegDimensions $dimensions;
    /**
     * Dimensions Value Container.
     *
     * @var OverSeasLegValue
     */
    public OverSeasLegValue $value;
    public function definedProperties(): array
    {
        return ['dimensions' => 'Dimensions', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dimensions Container.
     *
     * @return OverSeasLegDimensions
     */
    public function getDimensions(): OverSeasLegDimensions
    {
        return $this->dimensions;
    }
    /**
     * Dimensions Container.
     *
     * @param OverSeasLegDimensions $dimensions
     *
     * @return self
     */
    public function setDimensions(OverSeasLegDimensions $dimensions): self
    {
        $this->dimensions = $dimensions;
        return $this;
    }
    /**
     * Dimensions Value Container.
     *
     * @return OverSeasLegValue
     */
    public function getValue(): OverSeasLegValue
    {
        return $this->value;
    }
    /**
     * Dimensions Value Container.
     *
     * @param OverSeasLegValue $value
     *
     * @return self
     */
    public function setValue(OverSeasLegValue $value): self
    {
        $this->value = $value;
        return $this;
    }
}