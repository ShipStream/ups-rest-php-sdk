<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelImageLabelImageFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The format of a label image byte stream.  Code type that the label image is to be generated in. Valid value returned is GIF or PDF
     *
     * @var string
     */
    public string $code;
    public function definedProperties(): array
    {
        return ['code' => 'Code'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The format of a label image byte stream.  Code type that the label image is to be generated in. Valid value returned is GIF or PDF
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The format of a label image byte stream.  Code type that the label image is to be generated in. Valid value returned is GIF or PDF
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
}