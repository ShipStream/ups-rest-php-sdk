<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalDataPackageQuantityLimitDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The type of package quantity limit.   It will be returned if applies for a given chemical record.
     * 
     * Valid values:
     * CAO - Cargo Aircraft Only
     * LTD QTY - Limited Quantity
     * GND - Ground
     * PAX - Passenger Aircraft
     * COMAT CAO - Company Material CAO
     * COMAT LTD - Company Material LTD
     * COMAT PAX - Company Material PAX
     *
     * @var string
     */
    public string $packageQuantityLimitTypeCode;
    /**
     * The numerical value of the mass capacity of the regulated good.  It will be returned if applies for a given chemical record.
     *
     * @var string
     */
    public string $quantity;
    /**
     * The unit of measure used for the mass capacity of the regulated good.
     *   It will be returned if applies for a given chemical record. Example: ml, L, g, mg, kg, cylinder, pound, pint, quart, gallon, ounce etc.
     *
     * @var string
     */
    public string $uOM;
    /**
     * The packing instructions related to the chemical record.  It will be returned if applies for a given chemical record.
     *
     * @var string
     */
    public string $packagingInstructionCode;
    public function definedProperties(): array
    {
        return ['packageQuantityLimitTypeCode' => 'PackageQuantityLimitTypeCode', 'quantity' => 'Quantity', 'uOM' => 'UOM', 'packagingInstructionCode' => 'PackagingInstructionCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The type of package quantity limit.   It will be returned if applies for a given chemical record.
     *
     * Valid values:
     * CAO - Cargo Aircraft Only
     * LTD QTY - Limited Quantity
     * GND - Ground
     * PAX - Passenger Aircraft
     * COMAT CAO - Company Material CAO
     * COMAT LTD - Company Material LTD
     * COMAT PAX - Company Material PAX
     *
     * @return string
     */
    public function getPackageQuantityLimitTypeCode(): string
    {
        return $this->packageQuantityLimitTypeCode;
    }
    /**
     * The type of package quantity limit.   It will be returned if applies for a given chemical record.
     *
     * Valid values:
     * CAO - Cargo Aircraft Only
     * LTD QTY - Limited Quantity
     * GND - Ground
     * PAX - Passenger Aircraft
     * COMAT CAO - Company Material CAO
     * COMAT LTD - Company Material LTD
     * COMAT PAX - Company Material PAX
     *
     * @param string $packageQuantityLimitTypeCode
     *
     * @return self
     */
    public function setPackageQuantityLimitTypeCode(string $packageQuantityLimitTypeCode): self
    {
        $this->packageQuantityLimitTypeCode = $packageQuantityLimitTypeCode;
        return $this;
    }
    /**
     * The numerical value of the mass capacity of the regulated good.  It will be returned if applies for a given chemical record.
     *
     * @return string
     */
    public function getQuantity(): string
    {
        return $this->quantity;
    }
    /**
     * The numerical value of the mass capacity of the regulated good.  It will be returned if applies for a given chemical record.
     *
     * @param string $quantity
     *
     * @return self
     */
    public function setQuantity(string $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }
    /**
     * The unit of measure used for the mass capacity of the regulated good.
     *   It will be returned if applies for a given chemical record. Example: ml, L, g, mg, kg, cylinder, pound, pint, quart, gallon, ounce etc.
     *
     * @return string
     */
    public function getUOM(): string
    {
        return $this->uOM;
    }
    /**
     * The unit of measure used for the mass capacity of the regulated good.
     *   It will be returned if applies for a given chemical record. Example: ml, L, g, mg, kg, cylinder, pound, pint, quart, gallon, ounce etc.
     *
     * @param string $uOM
     *
     * @return self
     */
    public function setUOM(string $uOM): self
    {
        $this->uOM = $uOM;
        return $this;
    }
    /**
     * The packing instructions related to the chemical record.  It will be returned if applies for a given chemical record.
     *
     * @return string
     */
    public function getPackagingInstructionCode(): string
    {
        return $this->packagingInstructionCode;
    }
    /**
     * The packing instructions related to the chemical record.  It will be returned if applies for a given chemical record.
     *
     * @param string $packagingInstructionCode
     *
     * @return self
     */
    public function setPackagingInstructionCode(string $packagingInstructionCode): self
    {
        $this->packagingInstructionCode = $packagingInstructionCode;
        return $this;
    }
}