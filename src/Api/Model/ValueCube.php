<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ValueCube implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Currency code type for Price per cubic feet.
     * Valid value: USD - United States Dollar
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Price per cubic feet.
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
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
     * Currency code type for Price per cubic feet.
     * Valid value: USD - United States Dollar
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Currency code type for Price per cubic feet.
     * Valid value: USD - United States Dollar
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
     * Price per cubic feet.
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
     *
     * @return string
     */
    public function getMonetaryValue(): string
    {
        return $this->monetaryValue;
    }
    /**
     * Price per cubic feet.
     * Valid characters: 0-9 and "." (Decimal).
     * Maximum of 2 digits after the decimal.
     * Maximum field length: 16 characters. The decimal ".", does not count as a character.
     * Examples:
     * ##############.##
     * ###############.#
     * ################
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