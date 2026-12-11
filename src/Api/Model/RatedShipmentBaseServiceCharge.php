<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatedShipmentBaseServiceCharge implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The IATA currency code associated with the base service charge costs for the shipment.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * The base value of the specific service for the shipment. This is equal to transportation charges - fuel surcharges.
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
     * The IATA currency code associated with the base service charge costs for the shipment.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * The IATA currency code associated with the base service charge costs for the shipment.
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
     * The base value of the specific service for the shipment. This is equal to transportation charges - fuel surcharges.
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * The base value of the specific service for the shipment. This is equal to transportation charges - fuel surcharges.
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