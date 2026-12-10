<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageResultsShippingReceipt implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for a Image Format.
     *
     * @var ShippingReceiptImageFormat
     */
    public ShippingReceiptImageFormat $imageFormat;
    /**
     * Base 64 encoded receipt in HTML format.
     * 
     * The receipt image is only returned for the first 5 packages.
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
     * Container for a Image Format.
     *
     * @return ShippingReceiptImageFormat
     */
    public function getImageFormat(): ShippingReceiptImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * Container for a Image Format.
     *
     * @param ShippingReceiptImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(ShippingReceiptImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
    /**
     * Base 64 encoded receipt in HTML format.
     *
     * The receipt image is only returned for the first 5 packages.
     *
     * @return string
     */
    public function getGraphicImage(): string
    {
        return $this->graphicImage;
    }
    /**
     * Base 64 encoded receipt in HTML format.
     *
     * The receipt image is only returned for the first 5 packages.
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