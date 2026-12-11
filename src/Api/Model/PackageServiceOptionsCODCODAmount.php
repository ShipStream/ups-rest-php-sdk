<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageServiceOptionsCODCODAmount implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * COD amount currency code type.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * COD Amount. Valid values: 0.01 USD to 50000.00 USD
     *
     * @var string
     */
    public string $monetaryValue;
    public function definedProperties(): array
    {
        return ['currencyCode' => 'CurrencyCode', 'monetaryValue' => 'MonetaryValue'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * COD amount currency code type.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * COD amount currency code type.
     *
     * @param string $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(string $currencyCode): self
    {
        $this->currencyCode = $currencyCode;
        return $this;
    }
    /**
     * COD Amount. Valid values: 0.01 USD to 50000.00 USD
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * COD Amount. Valid values: 0.01 USD to 50000.00 USD
     *
     * @param string $monetaryValue
     *
     * @return self
     */
    public function setMonetaryValue(string $monetaryValue): self
    {
        $this->monetaryValue = $monetaryValue;
        return $this;
    }
}