<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LRCODTurnInPageImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the format of image.
     *
     * @var LRCODTurnInPageImageImageFormat
     */
    public LRCODTurnInPageImageImageFormat $imageFormat;
    /**
     * Base64 Encoded COD Turnin Page image.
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
     * Container for the format of image.
     *
     * @return LRCODTurnInPageImageImageFormat
     */
    public function getImageFormat(): LRCODTurnInPageImageImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * Container for the format of image.
     *
     * @param LRCODTurnInPageImageImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(LRCODTurnInPageImageImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base64 Encoded COD Turnin Page image.
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base64 Encoded COD Turnin Page image.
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