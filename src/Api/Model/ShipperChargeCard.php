<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipperChargeCard implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Charge card holder name. If the name is not provided, defaults to "No Name Provided".
     *
     * @var string
     */
    public string $cardHolderName;
    /**
     * Charge card type. Valid values:
     * - 01 = American Express
     * - 03 = Discover
     * - 04 = Mastercard
     * - 06 = VISA  Discover card Pickup country US only.
     *
     * @var string
     */
    public string $cardType;
    /**
     * Charge card number.  For Privileged clients, this element must be tokenized card number.
     *
     * @var string
     */
    public string $cardNumber;
    /**
     * Credit card expiration date.
     * Format: yyyyMM
     * yyyy = 4 digit year, valid value current year - 10 years.
     * MM = 2 digit month, valid values 01-12
     *
     * @var string
     */
    public string $expirationDate;
    /**
     * Three or four digits that can be found either on top of credit card number or on the back of credit card.
     * Number of digits varies for different type of credit card.  Valid values are 3 or 4 digits.
     * Security code is required if credit card information is provided.
     *
     * @var string
     */
    public string $securityCode;
    /**
     * Container to hold the Charge card address.
     *
     * @var ChargeCardCardAddress
     */
    public ChargeCardCardAddress $cardAddress;
    public function definedProperties(): array
    {
        return ['cardHolderName' => 'CardHolderName', 'cardType' => 'CardType', 'cardNumber' => 'CardNumber', 'expirationDate' => 'ExpirationDate', 'securityCode' => 'SecurityCode', 'cardAddress' => 'CardAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Charge card holder name. If the name is not provided, defaults to "No Name Provided".
     *
     * @return string
     */
    public function getCardHolderName(): string
    {
        return $this->cardHolderName;
    }
    /**
     * Charge card holder name. If the name is not provided, defaults to "No Name Provided".
     *
     * @param string $cardHolderName
     *
     * @return self
     */
    public function setCardHolderName(string $cardHolderName): self
    {
        $this->cardHolderName = $cardHolderName;
        return $this;
    }
    /**
     * Charge card type. Valid values:
     * - 01 = American Express
     * - 03 = Discover
     * - 04 = Mastercard
     * - 06 = VISA  Discover card Pickup country US only.
     *
     * @return string
     */
    public function getCardType(): string
    {
        return $this->cardType;
    }
    /**
     * Charge card type. Valid values:
     * - 01 = American Express
     * - 03 = Discover
     * - 04 = Mastercard
     * - 06 = VISA  Discover card Pickup country US only.
     *
     * @param string $cardType
     *
     * @return self
     */
    public function setCardType(string $cardType): self
    {
        $this->cardType = $cardType;
        return $this;
    }
    /**
     * Charge card number.  For Privileged clients, this element must be tokenized card number.
     *
     * @return string
     */
    public function getCardNumber(): string
    {
        return $this->cardNumber;
    }
    /**
     * Charge card number.  For Privileged clients, this element must be tokenized card number.
     *
     * @param string $cardNumber
     *
     * @return self
     */
    public function setCardNumber(string $cardNumber): self
    {
        $this->cardNumber = $cardNumber;
        return $this;
    }
    /**
     * Credit card expiration date.
     * Format: yyyyMM
     * yyyy = 4 digit year, valid value current year - 10 years.
     * MM = 2 digit month, valid values 01-12
     *
     * @return string
     */
    public function getExpirationDate(): string
    {
        return $this->expirationDate;
    }
    /**
     * Credit card expiration date.
     * Format: yyyyMM
     * yyyy = 4 digit year, valid value current year - 10 years.
     * MM = 2 digit month, valid values 01-12
     *
     * @param string $expirationDate
     *
     * @return self
     */
    public function setExpirationDate(string $expirationDate): self
    {
        $this->expirationDate = $expirationDate;
        return $this;
    }
    /**
     * Three or four digits that can be found either on top of credit card number or on the back of credit card.
     * Number of digits varies for different type of credit card.  Valid values are 3 or 4 digits.
     * Security code is required if credit card information is provided.
     *
     * @return string
     */
    public function getSecurityCode(): string
    {
        return $this->securityCode;
    }
    /**
     * Three or four digits that can be found either on top of credit card number or on the back of credit card.
     * Number of digits varies for different type of credit card.  Valid values are 3 or 4 digits.
     * Security code is required if credit card information is provided.
     *
     * @param string $securityCode
     *
     * @return self
     */
    public function setSecurityCode(string $securityCode): self
    {
        $this->securityCode = $securityCode;
        return $this;
    }
    /**
     * Container to hold the Charge card address.
     *
     * @return ChargeCardCardAddress
     */
    public function getCardAddress(): ChargeCardCardAddress
    {
        return $this->cardAddress;
    }
    /**
     * Container to hold the Charge card address.
     *
     * @param ChargeCardCardAddress $cardAddress
     *
     * @return self
     */
    public function setCardAddress(ChargeCardCardAddress $cardAddress): self
    {
        $this->cardAddress = $cardAddress;
        return $this;
    }
}