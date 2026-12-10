<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsFormImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container tag for the International forms image format information.
     *
     * @var ShipmentResultsImageImageFormat
     */
    public ShipmentResultsImageImageFormat $imageFormat;
    /**
     * Base 64 encoded International forms image.
     *
     * @var string
     */
    public string $graphicImage;
    public function definedProperties(): array
    {
        return ['imageFormat' => 'ImageFormat', 'graphicImage' => 'GraphicImage'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container tag for the International forms image format information.
     *
     * @return ShipmentResultsImageImageFormat
     */
    public function getImageFormat(): ShipmentResultsImageImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * Container tag for the International forms image format information.
     *
     * @param ShipmentResultsImageImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(ShipmentResultsImageImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base 64 encoded International forms image.
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded International forms image.
     *
     * @param string $graphicImage
     *
     * @return self
     */
    public function setGraphicImage(string $graphicImage): self
    {
        $this->graphicImage = $graphicImage;
        return $this;
    }
}