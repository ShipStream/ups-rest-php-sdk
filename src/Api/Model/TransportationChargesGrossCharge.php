<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TransportationChargesGrossCharge implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Gross charges currency code.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Gross charges monetary value.  Valid values are from 0 to 9999999999999999.99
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
     * Gross charges currency code.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Gross charges currency code.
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
     * Gross charges monetary value.  Valid values are from 0 to 9999999999999999.99
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * Gross charges monetary value.  Valid values are from 0 to 9999999999999999.99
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