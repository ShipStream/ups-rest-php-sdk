<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class NegotiatedRateChargesItemizedCharges implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Identification code for itemized charge.
     *
     * @var string
     */
    public string $code;
    /**
     * Description of Itemized Charge that had been charged.
     *
     * @var string
     */
    public string $description;
    /**
     * Itemized Charges currency code type. The currency code used in the Shipment request is returned.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Itemized Charges value amount.  Valid values are from 0 to 99999999999999.99
     *
     * @var string
     */
    public string $monetaryValue;
    /**
     * The sub-type of ItemizedCharges type.
     *
     * @var string
     */
    public string $subType;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description', 'currencyCode' => 'CurrencyCode', 'monetaryValue' => 'MonetaryValue', 'subType' => 'SubType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Identification code for itemized charge.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Identification code for itemized charge.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * Description of Itemized Charge that had been charged.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of Itemized Charge that had been charged.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
    /**
     * Itemized Charges currency code type. The currency code used in the Shipment request is returned.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Itemized Charges currency code type. The currency code used in the Shipment request is returned.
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
     * Itemized Charges value amount.  Valid values are from 0 to 99999999999999.99
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * Itemized Charges value amount.  Valid values are from 0 to 99999999999999.99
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
    /**
     * The sub-type of ItemizedCharges type.
     *
     * @return string
     */
    public function getSubType(): string
    {
        return $this->subType;
    }
    /**
     * The sub-type of ItemizedCharges type.
     *
     * @param string $subType
     *
     * @return self
     */
    public function setSubType(string $subType): self
    {
        $this->subType = $subType;
        return $this;
    }
}