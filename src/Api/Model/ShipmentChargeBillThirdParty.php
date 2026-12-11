<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentChargeBillThirdParty implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The UPS account number of the third party shipper.  The account must be a valid UPS account number that is active.
     * 
     * For US, PR and CA accounts, the account must be either a daily pickup account, an occasional account, or a customer B.I.N account, or a drop shipper account.
     * 
     * All other accounts must be either a daily pickup account, an occasional account, a drop shipper account, or a non-shipping account.
     *
     * @var string
     */
    public string $accountNumber;
    /**
     * Posta Elettronica Certificata (PEC) which is the recipient code for the customers certified electronic mail value.
     *
     * @var string
     */
    public string $certifiedElectronicMail;
    /**
     * Sistema Di Interscambio(SDI) which is the recipient code for the customer's interchange value or Interchange System Code
     *
     * @var string
     */
    public string $interchangeSystemCode;
    /**
     * Container for additional information for the third party UPS accounts address.
     *
     * @var BillThirdPartyAddress
     */
    public BillThirdPartyAddress $address;
    public function definedProperties(): array
    {
        return ['accountNumber' => 'AccountNumber', 'certifiedElectronicMail' => 'CertifiedElectronicMail', 'interchangeSystemCode' => 'InterchangeSystemCode', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The UPS account number of the third party shipper.  The account must be a valid UPS account number that is active.
     *
     * For US, PR and CA accounts, the account must be either a daily pickup account, an occasional account, or a customer B.I.N account, or a drop shipper account.
     *
     * All other accounts must be either a daily pickup account, an occasional account, a drop shipper account, or a non-shipping account.
     *
     * @return string
     */
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    /**
     * The UPS account number of the third party shipper.  The account must be a valid UPS account number that is active.
     *
     * For US, PR and CA accounts, the account must be either a daily pickup account, an occasional account, or a customer B.I.N account, or a drop shipper account.
     *
     * All other accounts must be either a daily pickup account, an occasional account, a drop shipper account, or a non-shipping account.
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
     * Posta Elettronica Certificata (PEC) which is the recipient code for the customers certified electronic mail value.
     *
     * @return string
     */
    public function getCertifiedElectronicMail(): string
    {
        return $this->certifiedElectronicMail;
    }
    /**
     * Posta Elettronica Certificata (PEC) which is the recipient code for the customers certified electronic mail value.
     *
     * @param string $certifiedElectronicMail
     *
     * @return self
     */
    public function setCertifiedElectronicMail(string $certifiedElectronicMail): self
    {
        $this->certifiedElectronicMail = $certifiedElectronicMail;
        return $this;
    }
    /**
     * Sistema Di Interscambio(SDI) which is the recipient code for the customer's interchange value or Interchange System Code
     *
     * @return string
     */
    public function getInterchangeSystemCode(): string
    {
        return $this->interchangeSystemCode;
    }
    /**
     * Sistema Di Interscambio(SDI) which is the recipient code for the customer's interchange value or Interchange System Code
     *
     * @param string $interchangeSystemCode
     *
     * @return self
     */
    public function setInterchangeSystemCode(string $interchangeSystemCode): self
    {
        $this->interchangeSystemCode = $interchangeSystemCode;
        return $this;
    }
    /**
     * Container for additional information for the third party UPS accounts address.
     *
     * @return BillThirdPartyAddress
     */
    public function getAddress(): BillThirdPartyAddress
    {
        return $this->address;
    }
    /**
     * Container for additional information for the third party UPS accounts address.
     *
     * @param BillThirdPartyAddress $address
     *
     * @return self
     */
    public function setAddress(BillThirdPartyAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}