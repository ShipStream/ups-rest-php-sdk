<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipCommodityDimensions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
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
     * The height of the line item used to determine density based rating.
     *
     * @var string
     */
    public string $height;
    public function definedProperties(): array
    {
        return ['length' => 'Length', 'width' => 'Width', 'height' => 'Height'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
}