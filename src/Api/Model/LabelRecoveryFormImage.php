<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryFormImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container tag for the International forms image format information.
     *
     * @var LabelRecoveryImageImageFormat
     */
    public LabelRecoveryImageImageFormat $imageFormat;
    /**
     * Base 64 encoded International Forms image.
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
     * @return LabelRecoveryImageImageFormat
     */
    public function getImageFormat(): LabelRecoveryImageImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * Container tag for the International forms image format information.
     *
     * @param LabelRecoveryImageImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(LabelRecoveryImageImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base 64 encoded International Forms image.
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded International Forms image.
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