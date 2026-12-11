<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentChargesTotalCharges implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Total charges currency code type. The currency code used in the Shipment request is returned.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Total charges value amount.  Valid values are from 0 to 99999999999999.99.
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
     * Total charges currency code type. The currency code used in the Shipment request is returned.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Total charges currency code type. The currency code used in the Shipment request is returned.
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
     * Total charges value amount.  Valid values are from 0 to 99999999999999.99.
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * Total charges value amount.  Valid values are from 0 to 99999999999999.99.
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