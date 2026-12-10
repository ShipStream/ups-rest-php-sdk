<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipperAccount implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UPS account number.  Shipper's (requester of the pickup) UPS account number
     *
     * @var string
     */
    public string $accountNumber;
    /**
     * Country or territory code as defined by ISO-3166.
     * Refer to Country or Terriotry Codes in the Appendix for valid values.
     *
     * @var string
     */
    public string $accountCountryCode;
    public function definedProperties(): array
    {
        return ['accountNumber' => 'AccountNumber', 'accountCountryCode' => 'AccountCountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UPS account number.  Shipper's (requester of the pickup) UPS account number
     *
     * @return string
     */
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    /**
     * UPS account number.  Shipper's (requester of the pickup) UPS account number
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
     * Country or territory code as defined by ISO-3166.
     * Refer to Country or Terriotry Codes in the Appendix for valid values.
     *
     * @return string
     */
    public function getAccountCountryCode(): string
    {
        return $this->accountCountryCode;
    }
    /**
     * Country or territory code as defined by ISO-3166.
     * Refer to Country or Terriotry Codes in the Appendix for valid values.
     *
     * @param string $accountCountryCode
     *
     * @return self
     */
    public function setAccountCountryCode(string $accountCountryCode): self
    {
        $this->accountCountryCode = $accountCountryCode;
        return $this;
    }
}