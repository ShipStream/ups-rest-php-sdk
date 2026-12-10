<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryRequestLabelSpecification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Browser HTTPUserAgent String. This is the preferred way of identifying GIF image type to be generated.  Required if <Root node>/ LabelSpecification/LabelImageFormat/Code = Gif. Default to Mozilla/4.5 if this field is missing or has invalid value.
     *
     * @var string
     */
    public string $hTTPUserAgent;
    /**
     * The file format of the label and receipt. Defaults to HTML format if this node does not exist.
     *
     * @var LabelRecoveryLabelSpecificationLabelImageFormat
     */
    public LabelRecoveryLabelSpecificationLabelImageFormat $labelImageFormat;
    /**
     * Container to hold Label Height and Width information.  Applicable if Label Image Code is ZPL, EPL and SPL. Ignored for other Label Image Code types.
     *
     * @var LabelRecoveryLabelSpecificationLabelStockSize
     */
    public LabelRecoveryLabelSpecificationLabelStockSize $labelStockSize;
    public function definedProperties(): array
    {
        return ['hTTPUserAgent' => 'HTTPUserAgent', 'labelImageFormat' => 'LabelImageFormat', 'labelStockSize' => 'LabelStockSize'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Browser HTTPUserAgent String. This is the preferred way of identifying GIF image type to be generated.  Required if <Root node>/ LabelSpecification/LabelImageFormat/Code = Gif. Default to Mozilla/4.5 if this field is missing or has invalid value.
     *
     * @return string
     */
    public function getHTTPUserAgent(): string
    {
        return $this->hTTPUserAgent;
    }
    /**
     * Browser HTTPUserAgent String. This is the preferred way of identifying GIF image type to be generated.  Required if <Root node>/ LabelSpecification/LabelImageFormat/Code = Gif. Default to Mozilla/4.5 if this field is missing or has invalid value.
     *
     * @param string $hTTPUserAgent
     *
     * @return self
     */
    public function setHTTPUserAgent(string $hTTPUserAgent): self
    {
        $this->hTTPUserAgent = $hTTPUserAgent;
        return $this;
    }
    /**
     * The file format of the label and receipt. Defaults to HTML format if this node does not exist.
     *
     * @return LabelRecoveryLabelSpecificationLabelImageFormat
     */
    public function getLabelImageFormat(): LabelRecoveryLabelSpecificationLabelImageFormat
    {
        return $this->labelImageFormat;
    }
    /**
     * The file format of the label and receipt. Defaults to HTML format if this node does not exist.
     *
     * @param LabelRecoveryLabelSpecificationLabelImageFormat $labelImageFormat
     *
     * @return self
     */
    public function setLabelImageFormat(LabelRecoveryLabelSpecificationLabelImageFormat $labelImageFormat): self
    {
        $this->labelImageFormat = $labelImageFormat;
        return $this;
    }
    /**
     * Container to hold Label Height and Width information.  Applicable if Label Image Code is ZPL, EPL and SPL. Ignored for other Label Image Code types.
     *
     * @return LabelRecoveryLabelSpecificationLabelStockSize
     */
    public function getLabelStockSize(): LabelRecoveryLabelSpecificationLabelStockSize
    {
        return $this->labelStockSize;
    }
    /**
     * Container to hold Label Height and Width information.  Applicable if Label Image Code is ZPL, EPL and SPL. Ignored for other Label Image Code types.
     *
     * @param LabelRecoveryLabelSpecificationLabelStockSize $labelStockSize
     *
     * @return self
     */
    public function setLabelStockSize(LabelRecoveryLabelSpecificationLabelStockSize $labelStockSize): self
    {
        $this->labelStockSize = $labelStockSize;
        return $this;
    }
}