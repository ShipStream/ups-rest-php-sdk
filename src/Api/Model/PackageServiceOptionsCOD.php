<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageServiceOptionsCOD implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * For valid values refer to: Rating and Shipping COD Supported Countries or Territories in the Appendix.
     *
     * @var string
     */
    public string $cODFundsCode;
    /**
     * COD Amount container.
     *
     * @var PackageServiceOptionsCODCODAmount
     */
    public PackageServiceOptionsCODCODAmount $cODAmount;
    public function definedProperties(): array
    {
        return ['cODFundsCode' => 'CODFundsCode', 'cODAmount' => 'CODAmount'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * For valid values refer to: Rating and Shipping COD Supported Countries or Territories in the Appendix.
     *
     * @return string
     */
    public function getCODFundsCode(): string
    {
        return $this->cODFundsCode;
    }
    /**
     * For valid values refer to: Rating and Shipping COD Supported Countries or Territories in the Appendix.
     *
     * @param string $cODFundsCode
     *
     * @return self
     */
    public function setCODFundsCode(string $cODFundsCode): self
    {
        $this->cODFundsCode = $cODFundsCode;
        return $this;
    }
    /**
     * COD Amount container.
     *
     * @return PackageServiceOptionsCODCODAmount
     */
    public function getCODAmount(): PackageServiceOptionsCODCODAmount
    {
        return $this->cODAmount;
    }
    /**
     * COD Amount container.
     *
     * @param PackageServiceOptionsCODCODAmount $cODAmount
     *
     * @return self
     */
    public function setCODAmount(PackageServiceOptionsCODCODAmount $cODAmount): self
    {
        $this->cODAmount = $cODAmount;
        return $this;
    }
}