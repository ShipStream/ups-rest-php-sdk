<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryRequestUPSPremiumCareForm implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Size of UPS Premium Care Form.  Valid values:
     * 01 = A4 Size
     * 02 = Letter Size
     *
     * @var string
     */
    public string $pageSize;
    /**
     * Format of UPS Premium Care Form.  Valid values:
     * 01 = PNG
     * 02 = PDF
     *
     * @var string
     */
    public string $printType;
    public function definedProperties(): array
    {
        return ['pageSize' => 'PageSize', 'printType' => 'PrintType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Size of UPS Premium Care Form.  Valid values:
     * 01 = A4 Size
     * 02 = Letter Size
     *
     * @return string
     */
    public function getPageSize(): string
    {
        return $this->pageSize;
    }
    /**
     * Size of UPS Premium Care Form.  Valid values:
     * 01 = A4 Size
     * 02 = Letter Size
     *
     * @param string $pageSize
     *
     * @return self
     */
    public function setPageSize(string $pageSize): self
    {
        $this->pageSize = $pageSize;
        return $this;
    }
    /**
     * Format of UPS Premium Care Form.  Valid values:
     * 01 = PNG
     * 02 = PDF
     *
     * @return string
     */
    public function getPrintType(): string
    {
        return $this->printType;
    }
    /**
     * Format of UPS Premium Care Form.  Valid values:
     * 01 = PNG
     * 02 = PDF
     *
     * @param string $printType
     *
     * @return self
     */
    public function setPrintType(string $printType): self
    {
        $this->printType = $printType;
        return $this;
    }
}