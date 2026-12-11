<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestPackageDimensions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Package length.
     * Valid values: 0 to 108 IN and 0 to 270 CM
     *
     * @var string
     */
    public string $length;
    /**
     * Package width.
     *
     * @var string
     */
    public string $width;
    /**
     * Package height.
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
     * Package length.
     * Valid values: 0 to 108 IN and 0 to 270 CM
     *
     * @return string
     */
    public function getLength(): string
    {
        return $this->length;
    }
    /**
     * Package length.
     * Valid values: 0 to 108 IN and 0 to 270 CM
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
     * Package width.
     *
     * @return string
     */
    public function getWidth(): string
    {
        return $this->width;
    }
    /**
     * Package width.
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
     * Package height.
     *
     * @return string
     */
    public function getHeight(): string
    {
        return $this->height;
    }
    /**
     * Package height.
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