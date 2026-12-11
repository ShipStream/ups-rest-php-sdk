<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsControlLogReceipt implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the High Value report format required if parent exist.
     *
     * @var ControlLogReceiptImageFormat
     */
    public ControlLogReceiptImageFormat $imageFormat;
    /**
     * Base 64 encoded html, EPL2, ZPL or SPL image.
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
     * Container for the High Value report format required if parent exist.
     *
     * @return ControlLogReceiptImageFormat
     */
    public function getImageFormat(): ControlLogReceiptImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * Container for the High Value report format required if parent exist.
     *
     * @param ControlLogReceiptImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(ControlLogReceiptImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base 64 encoded html, EPL2, ZPL or SPL image.
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded html, EPL2, ZPL or SPL image.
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