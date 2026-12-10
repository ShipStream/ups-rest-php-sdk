<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CommodityDimensions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UnitOfMeasurement Container.
     *
     * @var DimensionsUnitOfMeasurement
     */
    public DimensionsUnitOfMeasurement $unitOfMeasurement;
    /**
     * The length of the line item used to determine dimensional weight.
     * Valid characters: 0-9 and "." (Decimal point).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @var string
     */
    public string $length;
    /**
     * The width of the line item used to determine dimensional weight.
     * Format: See Length Description.
     *
     * @var string
     */
    public string $width;
    /**
     * The height of the line item used to determine dimensional weight.
     * Format: See Length Description.
     *
     * @var string
     */
    public string $height;
    public function definedProperties(): array
    {
        return ['unitOfMeasurement' => 'UnitOfMeasurement', 'length' => 'Length', 'width' => 'Width', 'height' => 'Height'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @return DimensionsUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): DimensionsUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @param DimensionsUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(DimensionsUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * The length of the line item used to determine dimensional weight.
     * Valid characters: 0-9 and "." (Decimal point).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @return string
     */
    public function getLength(): string
    {
        return $this->length;
    }
    /**
     * The length of the line item used to determine dimensional weight.
     * Valid characters: 0-9 and "." (Decimal point).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @param string $length
     *
     * @return self
     */
    public function setLength(string $length): self
    {
        $this->length = $length;
        return $this;
    }
    /**
     * The width of the line item used to determine dimensional weight.
     * Format: See Length Description.
     *
     * @return string
     */
    public function getWidth(): string
    {
        return $this->width;
    }
    /**
     * The width of the line item used to determine dimensional weight.
     * Format: See Length Description.
     *
     * @param string $width
     *
     * @return self
     */
    public function setWidth(string $width): self
    {
        $this->width = $width;
        return $this;
    }
    /**
     * The height of the line item used to determine dimensional weight.
     * Format: See Length Description.
     *
     * @return string
     */
    public function getHeight(): string
    {
        return $this->height;
    }
    /**
     * The height of the line item used to determine dimensional weight.
     * Format: See Length Description.
     *
     * @param string $height
     *
     * @return self
     */
    public function setHeight(string $height): self
    {
        $this->height = $height;
        return $this;
    }
}