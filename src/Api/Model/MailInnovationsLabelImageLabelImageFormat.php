<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class MailInnovationsLabelImageLabelImageFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code type that the label image is to be generated in. Valid value returned is gif, pdf, zpl. Spl, epl2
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
     * Code type that the label image is to be generated in. Valid value returned is gif, pdf, zpl. Spl, epl2
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code type that the label image is to be generated in. Valid value returned is gif, pdf, zpl. Spl, epl2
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