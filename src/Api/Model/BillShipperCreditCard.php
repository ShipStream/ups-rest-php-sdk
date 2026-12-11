<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class BillShipperCreditCard implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid values:
     * - 01 = American Express
     * - 03 = Discover
     * - 04 = MasterCard
     * - 05 = Optima
     * - 06 = VISA
     * - 07 = Bravo
     * - 08 = Diners Club
     * - 13 = Dankort
     * - 14 = Hipercard
     * - 15 = JCB
     * - 17 = Postepay
     * - 18 = UnionPay/ExpressPay
     * - 19 = Visa Electron
     * - 20 = VPAY
     * - 21 = Carte Bleue
     *
     * @var string
     */
    public string $type;
    /**
     * Credit Card number.
     *
     * @var string
     */
    public string $number;
    /**
     * Format is MMYYYY where MM is the 2 digit month and YYYY is the 4 digit year.  Valid month values are 01-12 and valid year values are Present Year - (Present Year + 10 years)
     *
     * @var string
     */
    public string $expirationDate;
    /**
     * Three or four digits that can be found either on top of credit card number or on the back of credit card. Number of digits varies for different type of credit card.  Valid values are 3 or 4 digits. It is required to provide the security code if credit card information is provided and when the ShipFrom countries or territories are other than the below mentioned countries or territories. Argentina, Bahamas, Costa Rica, Dominican Republic, Guatemala, Panama, Puerto Rico and Russia.
     *
     * @var string
     */
    public string $securityCode;
    /**
     * Container to hold the Credit card Billing Address.  It is required to provide billing address if credit card information is provided and when the ShipFrom country or territory is the US, PR, and CA.
     *
     * @var CreditCardAddress
     */
    public CreditCardAddress $address;
    public function definedProperties(): array
    {
        return ['type' => 'Type', 'number' => 'Number', 'expirationDate' => 'ExpirationDate', 'securityCode' => 'SecurityCode', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid values:
     * - 01 = American Express
     * - 03 = Discover
     * - 04 = MasterCard
     * - 05 = Optima
     * - 06 = VISA
     * - 07 = Bravo
     * - 08 = Diners Club
     * - 13 = Dankort
     * - 14 = Hipercard
     * - 15 = JCB
     * - 17 = Postepay
     * - 18 = UnionPay/ExpressPay
     * - 19 = Visa Electron
     * - 20 = VPAY
     * - 21 = Carte Bleue
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Valid values:
     * - 01 = American Express
     * - 03 = Discover
     * - 04 = MasterCard
     * - 05 = Optima
     * - 06 = VISA
     * - 07 = Bravo
     * - 08 = Diners Club
     * - 13 = Dankort
     * - 14 = Hipercard
     * - 15 = JCB
     * - 17 = Postepay
     * - 18 = UnionPay/ExpressPay
     * - 19 = Visa Electron
     * - 20 = VPAY
     * - 21 = Carte Bleue
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
    /**
     * Credit Card number.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * Credit Card number.
     *
     * @param string $number
     *
     * @return self
     */
    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }
    /**
     * Format is MMYYYY where MM is the 2 digit month and YYYY is the 4 digit year.  Valid month values are 01-12 and valid year values are Present Year - (Present Year + 10 years)
     *
     * @return string
     */
    public function getExpirationDate(): string
    {
        return $this->expirationDate;
    }
    /**
     * Format is MMYYYY where MM is the 2 digit month and YYYY is the 4 digit year.  Valid month values are 01-12 and valid year values are Present Year - (Present Year + 10 years)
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
     * Three or four digits that can be found either on top of credit card number or on the back of credit card. Number of digits varies for different type of credit card.  Valid values are 3 or 4 digits. It is required to provide the security code if credit card information is provided and when the ShipFrom countries or territories are other than the below mentioned countries or territories. Argentina, Bahamas, Costa Rica, Dominican Republic, Guatemala, Panama, Puerto Rico and Russia.
     *
     * @return string
     */
    public function getSecurityCode(): string
    {
        return $this->securityCode;
    }
    /**
     * Three or four digits that can be found either on top of credit card number or on the back of credit card. Number of digits varies for different type of credit card.  Valid values are 3 or 4 digits. It is required to provide the security code if credit card information is provided and when the ShipFrom countries or territories are other than the below mentioned countries or territories. Argentina, Bahamas, Costa Rica, Dominican Republic, Guatemala, Panama, Puerto Rico and Russia.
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
     * Container to hold the Credit card Billing Address.  It is required to provide billing address if credit card information is provided and when the ShipFrom country or territory is the US, PR, and CA.
     *
     * @return CreditCardAddress
     */
    public function getAddress(): CreditCardAddress
    {
        return $this->address;
    }
    /**
     * Container to hold the Credit card Billing Address.  It is required to provide billing address if credit card information is provided and when the ShipFrom country or territory is the US, PR, and CA.
     *
     * @param CreditCardAddress $address
     *
     * @return self
     */
    public function setAddress(CreditCardAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}