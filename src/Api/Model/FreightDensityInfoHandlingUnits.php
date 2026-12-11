<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightDensityInfoHandlingUnits implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Handling Unit Quantity for Density based rating.
     *
     * @var string
     */
    public string $quantity;
    /**
     * Handling Unit Type for Density based Rating.
     *
     * @var HandlingUnitsType
     */
    public HandlingUnitsType $type;
    /**
     * Dimension of the handling unit for density based pricing.
     *
     * @var HandlingUnitsDimensions
     */
    public HandlingUnitsDimensions $dimensions;
    public function definedProperties(): array
    {
        return ['quantity' => 'Quantity', 'type' => 'Type', 'dimensions' => 'Dimensions'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Handling Unit Quantity for Density based rating.
     *
     * @return string
     */
    public function getQuantity(): string
    {
        return $this->quantity;
    }
    /**
     * Handling Unit Quantity for Density based rating.
     *
     * @param string $quantity
     *
     * @return self
     */
    public function setQuantity(string $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }
    /**
     * Handling Unit Type for Density based Rating.
     *
     * @return HandlingUnitsType
     */
    public function getType(): HandlingUnitsType
    {
        return $this->type;
    }
    /**
     * Handling Unit Type for Density based Rating.
     *
     * @param HandlingUnitsType $type
     *
     * @return self
     */
    public function setType(HandlingUnitsType $type): self
    {
        $this->type = $type;
        return $this;
    }
    /**
     * Dimension of the handling unit for density based pricing.
     *
     * @return HandlingUnitsDimensions
     */
    public function getDimensions(): HandlingUnitsDimensions
    {
        return $this->dimensions;
    }
    /**
     * Dimension of the handling unit for density based pricing.
     *
     * @param HandlingUnitsDimensions $dimensions
     *
     * @return self
     */
    public function setDimensions(HandlingUnitsDimensions $dimensions): self
    {
        $this->dimensions = $dimensions;
        return $this;
    }
}