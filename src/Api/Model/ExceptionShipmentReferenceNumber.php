<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ExceptionShipmentReferenceNumber implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Not used.
     *
     * @var string
     */
    public string $barCodeIndicator;
    /**
     * Number tag.
     *
     * @var string
     */
    public string $number;
    /**
     * Reflects what will go on the label as the name of the reference.
     * 
     * For additional information, refer to the Reference Codes table in the Appendix.
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Customer supplied reference number. Reference numbers are defined by the shipper and can contain any character string.
     *
     * @var string
     */
    public string $value;
    public function definedProperties(): array
    {
        return ['barCodeIndicator' => 'BarCodeIndicator', 'number' => 'Number', 'code' => 'Code', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Not used.
     *
     * @return string
     */
    public function getBarCodeIndicator(): string
    {
        return $this->barCodeIndicator;
    }
    /**
     * Not used.
     *
     * @param string $barCodeIndicator
     *
     * @return self
     */
    public function setBarCodeIndicator(string $barCodeIndicator): self
    {
        $this->barCodeIndicator = $barCodeIndicator;
        return $this;
    }
    /**
     * Number tag.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * Number tag.
     *
     * @param string $number
     *
     * @return self
     */
    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }
    /**
     * Reflects what will go on the label as the name of the reference.
     *
     * For additional information, refer to the Reference Codes table in the Appendix.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Reflects what will go on the label as the name of the reference.
     *
     * For additional information, refer to the Reference Codes table in the Appendix.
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
    /**
     * Customer supplied reference number. Reference numbers are defined by the shipper and can contain any character string.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Customer supplied reference number. Reference numbers are defined by the shipper and can contain any character string.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->value = $value;
        return $this;
    }
}