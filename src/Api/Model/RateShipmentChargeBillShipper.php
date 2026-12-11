<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateShipmentChargeBillShipper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UPS account number  Must be the same UPS account number as the one provided in Shipper/ShipperNumber.
     *
     * @var string
     */
    public string $accountNumber;
    public function definedProperties(): array
    {
        return ['accountNumber' => 'AccountNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UPS account number  Must be the same UPS account number as the one provided in Shipper/ShipperNumber.
     *
     * @return string
     */
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    /**
     * UPS account number  Must be the same UPS account number as the one provided in Shipper/ShipperNumber.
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
}