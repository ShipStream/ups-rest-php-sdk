<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CommodityCommodityValue implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Commodity value currency code type.
     * Required when value of commodity is entered.
     * Valid value:
     * USD - United States Dollar
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Commodity value amount.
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
     * Commodity value currency code type.
     * Required when value of commodity is entered.
     * Valid value:
     * USD - United States Dollar
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Commodity value currency code type.
     * Required when value of commodity is entered.
     * Valid value:
     * USD - United States Dollar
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
     * Commodity value amount.
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * Commodity value amount.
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