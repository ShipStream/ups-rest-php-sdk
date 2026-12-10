<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ReferenceWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Reference Weight UnitOfMeasurement Container.
     *
     * @var WeightUnitOfMeasurement
     */
    public WeightUnitOfMeasurement $unitOfMeasurement;
    /**
     * The value for the total weight associated with this reference.
     * 
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @var string
     */
    public string $value;
    public function definedProperties(): array
    {
        return ['unitOfMeasurement' => 'UnitOfMeasurement', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Reference Weight UnitOfMeasurement Container.
     *
     * @return WeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): WeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Reference Weight UnitOfMeasurement Container.
     *
     * @param WeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(WeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * The value for the total weight associated with this reference.
     *
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * The value for the total weight associated with this reference.
     *
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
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
}