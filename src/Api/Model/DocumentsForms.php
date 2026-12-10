<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DocumentsForms implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Forms Type Container.
     *
     * @var FormsType
     */
    public FormsType $type;
    /**
     * Base 64 encoded graphic image.
     *
     * @var string
     */
    public string $graphicImage;
    /**
     * Forms Format Container.
     *
     * @var FormsFormat
     */
    public FormsFormat $format;
    public function definedProperties(): array
    {
        return ['type' => 'Type', 'graphicImage' => 'GraphicImage', 'format' => 'Format'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Forms Type Container.
     *
     * @return FormsType
     */
    public function getType(): FormsType
    {
        return $this->type;
    }
    /**
     * Forms Type Container.
     *
     * @param FormsType $type
     *
     * @return self
     */
    public function setType(FormsType $type): self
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
     * Forms Format Container.
     *
     * @return FormsFormat
     */
    public function getFormat(): FormsFormat
    {
        return $this->format;
    }
    /**
     * Forms Format Container.
     *
     * @param FormsFormat $format
     *
     * @return self
     */
    public function setFormat(FormsFormat $format): self
    {
        $this->format = $format;
        return $this;
    }
}