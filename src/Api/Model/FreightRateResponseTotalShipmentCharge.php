<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateResponseTotalShipmentCharge implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Total shipment Charge currency code type.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Total shipment charge.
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
     * Total shipment Charge currency code type.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Total shipment Charge currency code type.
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
     * Total shipment charge.
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * Total shipment charge.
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