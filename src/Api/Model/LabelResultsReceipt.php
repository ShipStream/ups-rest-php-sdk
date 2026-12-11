<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelResultsReceipt implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Base 64 encoded html browser image.
     *
     * @var string
     */
    public string $hTMLImage;
    /**
     * Container for the receipt in the format other than HTML.
     *
     * @var ReceiptImage
     */
    public ReceiptImage $image;
    /**
     * Receipt's url  Applicable for following types of shipments:
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     *
     * @var string
     */
    public string $uRL;
    public function definedProperties(): array
    {
        return ['hTMLImage' => 'HTMLImage', 'image' => 'Image', 'uRL' => 'URL'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Base 64 encoded html browser image.
     *
     * @return string
     */
    public function getHTMLImage(): string
    {
        return $this->hTMLImage;
    }
    /**
     * Base 64 encoded html browser image.
     *
     * @param string $hTMLImage
     *
     * @return self
     */
    public function setHTMLImage(string $hTMLImage): self
    {
        $this->hTMLImage = $hTMLImage;
        return $this;
    }
    /**
     * Container for the receipt in the format other than HTML.
     *
     * @return ReceiptImage
     */
    public function getImage(): ReceiptImage
    {
        return $this->image;
    }
    /**
     * Container for the receipt in the format other than HTML.
     *
     * @param ReceiptImage $image
     *
     * @return self
     */
    public function setImage(ReceiptImage $image): self
    {
        $this->image = $image;
        return $this;
    }
    /**
     * Receipt's url  Applicable for following types of shipments:
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     *
     * @return string
     */
    public function getURL(): string
    {
        return $this->uRL;
    }
    /**
     * Receipt's url  Applicable for following types of shipments:
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     *
     * @param string $uRL
     *
     * @return self
     */
    public function setURL(string $uRL): self
    {
        $this->uRL = $uRL;
        return $this;
    }
}