<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelResultsLabelImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The format of a label image byte stream.
     *
     * @var LabelImageLabelImageFormat
     */
    public LabelImageLabelImageFormat $labelImageFormat;
    /**
     * Base 64 encoded graphic image.
     *
     * @var string
     */
    public string $graphicImage;
    /**
     * Base 64 encoded html browser image rendering software. This is only returned for GIF image formats.
     *
     * @var string
     */
    public string $hTMLImage;
    /**
     * PDF-417 is a two-dimensional barcode, which can store up to about 1,800 printable ASCII characters or 1,100 binary characters per symbol. The symbol is rectangular.
     * 
     * The PDF417 image will be returned when the shipment is trans-border and the service option is one of the following: Standard Express, Saver Express Plus. The image is Base 64 encoded and only returned for GIF image format.
     *
     * @var string
     */
    public string $pDF417;
    /**
     * Base 64 encoded graphic image of the Warsaw text and signature box.
     *
     * @var string
     */
    public string $internationalSignatureGraphicImage;
    /**
     * This is only returned if the label link is requested to be returned and only at the first package result  Applicable for following types of shipments:
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     * Forward shipment except for Mail Innovations Forward
     *
     * @var string
     */
    public string $uRL;
    public function definedProperties(): array
    {
        return ['labelImageFormat' => 'LabelImageFormat', 'graphicImage' => 'GraphicImage', 'hTMLImage' => 'HTMLImage', 'pDF417' => 'PDF417', 'internationalSignatureGraphicImage' => 'InternationalSignatureGraphicImage', 'uRL' => 'URL'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The format of a label image byte stream.
     *
     * @return LabelImageLabelImageFormat
     */
    public function getLabelImageFormat(): LabelImageLabelImageFormat
    {
        return $this->labelImageFormat;
    }
    /**
     * The format of a label image byte stream.
     *
     * @param LabelImageLabelImageFormat $labelImageFormat
     *
     * @return self
     */
    public function setLabelImageFormat(LabelImageLabelImageFormat $labelImageFormat): self
    {
        $this->labelImageFormat = $labelImageFormat;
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
     * Base 64 encoded html browser image rendering software. This is only returned for GIF image formats.
     *
     * @return string
     */
    public function getHTMLImage(): string
    {
        return $this->hTMLImage;
    }
    /**
     * Base 64 encoded html browser image rendering software. This is only returned for GIF image formats.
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
     * PDF-417 is a two-dimensional barcode, which can store up to about 1,800 printable ASCII characters or 1,100 binary characters per symbol. The symbol is rectangular.
     *
     * The PDF417 image will be returned when the shipment is trans-border and the service option is one of the following: Standard Express, Saver Express Plus. The image is Base 64 encoded and only returned for GIF image format.
     *
     * @return string
     */
    public function getPDF417(): string
    {
        return $this->pDF417;
    }
    /**
     * PDF-417 is a two-dimensional barcode, which can store up to about 1,800 printable ASCII characters or 1,100 binary characters per symbol. The symbol is rectangular.
     *
     * The PDF417 image will be returned when the shipment is trans-border and the service option is one of the following: Standard Express, Saver Express Plus. The image is Base 64 encoded and only returned for GIF image format.
     *
     * @param string $pDF417
     *
     * @return self
     */
    public function setPDF417(string $pDF417): self
    {
        $this->pDF417 = $pDF417;
        return $this;
    }
    /**
     * Base 64 encoded graphic image of the Warsaw text and signature box.
     *
     * @return string
     */
    public function getInternationalSignatureGraphicImage(): string
    {
        return $this->internationalSignatureGraphicImage;
    }
    /**
     * Base 64 encoded graphic image of the Warsaw text and signature box.
     *
     * @param string $internationalSignatureGraphicImage
     *
     * @return self
     */
    public function setInternationalSignatureGraphicImage(string $internationalSignatureGraphicImage): self
    {
        $this->internationalSignatureGraphicImage = $internationalSignatureGraphicImage;
        return $this;
    }
    /**
     * This is only returned if the label link is requested to be returned and only at the first package result  Applicable for following types of shipments:
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     * Forward shipment except for Mail Innovations Forward
     *
     * @return string
     */
    public function getURL(): string
    {
        return $this->uRL;
    }
    /**
     * This is only returned if the label link is requested to be returned and only at the first package result  Applicable for following types of shipments:
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     * Forward shipment except for Mail Innovations Forward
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