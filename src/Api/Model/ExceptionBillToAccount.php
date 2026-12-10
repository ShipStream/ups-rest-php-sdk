<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ExceptionBillToAccount implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates how shipping charges for the package were billed. Valid Values:
     * - 01 - Shipper
     * - 02 - Consignee Billing
     * - 03 - Third Party
     * - 04 - Freight Collect
     * Indicates how shipping charges for the package were billed. Valid Values: 01 Shipper, 02 Consignee Billing ,03 Third Party, 04 Freight Collect
     * 
     *
     * @var string
     */
    public string $option;
    /**
     * The UPS Account number to which the shipping charges were billed.
     *
     * @var string
     */
    public string $number;
    public function definedProperties(): array
    {
        return ['option' => 'Option', 'number' => 'Number'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates how shipping charges for the package were billed. Valid Values:
     * - 01 - Shipper
     * - 02 - Consignee Billing
     * - 03 - Third Party
     * - 04 - Freight Collect
     * Indicates how shipping charges for the package were billed. Valid Values: 01 Shipper, 02 Consignee Billing ,03 Third Party, 04 Freight Collect
     *
     * @return string
     */
    public function getOption(): string
    {
        return $this->option;
    }
    /**
     * Indicates how shipping charges for the package were billed. Valid Values:
     * - 01 - Shipper
     * - 02 - Consignee Billing
     * - 03 - Third Party
     * - 04 - Freight Collect
     * Indicates how shipping charges for the package were billed. Valid Values: 01 Shipper, 02 Consignee Billing ,03 Third Party, 04 Freight Collect
     *
     * @param string $option
     *
     * @return self
     */
    public function setOption(string $option): self
    {
        $this->option = $option;
        return $this;
    }
    /**
     * The UPS Account number to which the shipping charges were billed.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * The UPS Account number to which the shipping charges were billed.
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
}