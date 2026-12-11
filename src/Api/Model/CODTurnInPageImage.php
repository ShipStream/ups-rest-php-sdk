<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CODTurnInPageImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The container for format of COD Turn In Page.
     *
     * @var CODTurnInPageImageImageFormat
     */
    public CODTurnInPageImageImageFormat $imageFormat;
    /**
     * Base 64 encoded html browser image rendering software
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
     * The container for format of COD Turn In Page.
     *
     * @return CODTurnInPageImageImageFormat
     */
    public function getImageFormat(): CODTurnInPageImageImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * The container for format of COD Turn In Page.
     *
     * @param CODTurnInPageImageImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(CODTurnInPageImageImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base 64 encoded html browser image rendering software
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded html browser image rendering software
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