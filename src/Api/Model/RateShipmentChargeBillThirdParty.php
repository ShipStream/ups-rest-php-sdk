<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateShipmentChargeBillThirdParty implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The UPS account number of the third party shipper.  The account must be a valid UPS account number that is active. For US, PR and CA accounts, the account must be either a daily pickup account, an occasional account, or a customer B.I.N account, or a drop shipper account. All other accounts must be either a daily pickup account, an occasional account, a drop shipper account, or a non-shipping account.
     *
     * @var string
     */
    public string $accountNumber;
    /**
     * Container for additional information for the third party UPS accounts address.
     *
     * @var RateBillThirdPartyAddress
     */
    public RateBillThirdPartyAddress $address;
    public function definedProperties(): array
    {
        return ['accountNumber' => 'AccountNumber', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The UPS account number of the third party shipper.  The account must be a valid UPS account number that is active. For US, PR and CA accounts, the account must be either a daily pickup account, an occasional account, or a customer B.I.N account, or a drop shipper account. All other accounts must be either a daily pickup account, an occasional account, a drop shipper account, or a non-shipping account.
     *
     * @return string
     */
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    /**
     * The UPS account number of the third party shipper.  The account must be a valid UPS account number that is active. For US, PR and CA accounts, the account must be either a daily pickup account, an occasional account, or a customer B.I.N account, or a drop shipper account. All other accounts must be either a daily pickup account, an occasional account, a drop shipper account, or a non-shipping account.
     *
     * @param string $accountNumber
     *
     * @return self
     */
    public function setAccountNumber(string $accountNumber): self
    {
        $this->accountNumber = $accountNumber;
        return $this;
    }
    /**
     * Container for additional information for the third party UPS accounts address.
     *
     * @return RateBillThirdPartyAddress
     */
    public function getAddress(): RateBillThirdPartyAddress
    {
        return $this->address;
    }
    /**
     * Container for additional information for the third party UPS accounts address.
     *
     * @param RateBillThirdPartyAddress $address
     *
     * @return self
     */
    public function setAddress(RateBillThirdPartyAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}