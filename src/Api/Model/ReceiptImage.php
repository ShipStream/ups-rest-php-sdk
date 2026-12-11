<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ReceiptImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the format of the receipt.
     *
     * @var ReceiptImageImageFormat
     */
    public ReceiptImageImageFormat $imageFormat;
    /**
     * Base 64 encoded graphic image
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
     * Container for the format of the receipt.
     *
     * @return ReceiptImageImageFormat
     */
    public function getImageFormat(): ReceiptImageImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * Container for the format of the receipt.
     *
     * @param ReceiptImageImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(ReceiptImageImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base 64 encoded graphic image
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded graphic image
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