<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DocumentsImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Image Type Container.
     *
     * @var ImageType
     */
    public ImageType $type;
    /**
     * Base 64 encoded graphic image.
     *
     * @var string
     */
    public string $graphicImage;
    /**
     * ImageFormat Container.
     *
     * @var ImageFormat
     */
    public ImageFormat $format;
    public function definedProperties(): array
    {
        return ['type' => 'Type', 'graphicImage' => 'GraphicImage', 'format' => 'Format'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Image Type Container.
     *
     * @return ImageType
     */
    public function getType(): ImageType
    {
        return $this->type;
    }
    /**
     * Image Type Container.
     *
     * @param ImageType $type
     *
     * @return self
     */
    public function setType(ImageType $type): self
    {
        $this->type = $type;
        return $this;
    }
    /**
     * Base 64 encoded graphic image.
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded graphic image.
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
    /**
     * ImageFormat Container.
     *
     * @return ImageFormat
     */
    public function getFormat(): ImageFormat
    {
        return $this->format;
    }
    /**
     * ImageFormat Container.
     *
     * @param ImageFormat $format
     *
     * @return self
     */
    public function setFormat(ImageFormat $format): self
    {
        $this->format = $format;
        return $this;
    }
}