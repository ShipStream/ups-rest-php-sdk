<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ImagePrintSize implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The lengths of the image print size.
     *
     * @var string
     */
    public string $length;
    /**
     * The widths of the image print size.
     *
     * @var string
     */
    public string $width;
    public function definedProperties(): array
    {
        return ['length' => 'Length', 'width' => 'Width'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The lengths of the image print size.
     *
     * @return string
     */
    public function getLength(): string
    {
        return $this->length;
    }
    /**
     * The lengths of the image print size.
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
     * The widths of the image print size.
     *
     * @return string
     */
    public function getWidth(): string
    {
        return $this->width;
    }
    /**
     * The widths of the image print size.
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
}