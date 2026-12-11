<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestPackageReferenceNumber implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Number tag.
     *
     * @var string
     */
    public string $number;
    /**
     * Reference number type code for entire shipment, two-character alphanumeric.
     * The code specifies the Reference name.
     * Valid if the origin/destination pair is US/US or PR/PR.
     * For additional information, refer to the Reference Codes table in the Appendix.
     *
     * @var string
     */
    public string $code;
    /**
     * Customer supplied reference number, defined by the shipper and can contain any character string. Valid if the origin/destination pair is US/US or PR/PR.
     *
     * @var string
     */
    public string $value;
    public function definedProperties(): array
    {
        return ['number' => 'Number', 'code' => 'Code', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * Reference number type code for entire shipment, two-character alphanumeric.
     * The code specifies the Reference name.
     * Valid if the origin/destination pair is US/US or PR/PR.
     * For additional information, refer to the Reference Codes table in the Appendix.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Reference number type code for entire shipment, two-character alphanumeric.
     * The code specifies the Reference name.
     * Valid if the origin/destination pair is US/US or PR/PR.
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
     * Customer supplied reference number, defined by the shipper and can contain any character string. Valid if the origin/destination pair is US/US or PR/PR.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Customer supplied reference number, defined by the shipper and can contain any character string. Valid if the origin/destination pair is US/US or PR/PR.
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