<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class OverSeasLegDimensions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Represents the size as volume.
     * 
     * Volume being required if height, length, width is not specified.
     * If volume is present then height, length, width is ignored.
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
    public string $volume;
    /**
     * The height of the line item used to determine density based rating.
     *
     * @var string
     */
    public string $height;
    /**
     * The length of the line item used to determine density rate rating.
     *
     * @var string
     */
    public string $length;
    /**
     * The width of the line item used to determine the density based rating.
     *
     * @var string
     */
    public string $width;
    /**
     * UnitOfMeasurement Container.
     *
     * @var DimensionsUnitOfMeasurement
     */
    public DimensionsUnitOfMeasurement $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['volume' => 'Volume', 'height' => 'Height', 'length' => 'Length', 'width' => 'Width', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Represents the size as volume.
     *
     * Volume being required if height, length, width is not specified.
     * If volume is present then height, length, width is ignored.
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
    public function getVolume(): string
    {
        return $this->volume;
    }
    /**
     * Represents the size as volume.
     *
     * Volume being required if height, length, width is not specified.
     * If volume is present then height, length, width is ignored.
     *
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @param string $volume
     *
     * @return self
     */
    public function setVolume(string $volume): self
    {
        $this->volume = $volume;
        return $this;
    }
    /**
     * The height of the line item used to determine density based rating.
     *
     * @return string
     */
    public function getHeight(): string
    {
        return $this->height;
    }
    /**
     * The height of the line item used to determine density based rating.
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
    /**
     * The length of the line item used to determine density rate rating.
     *
     * @return string
     */
    public function getLength(): string
    {
        return $this->length;
    }
    /**
     * The length of the line item used to determine density rate rating.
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
     * The width of the line item used to determine the density based rating.
     *
     * @return string
     */
    public function getWidth(): string
    {
        return $this->width;
    }
    /**
     * The width of the line item used to determine the density based rating.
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
}