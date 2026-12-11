<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryRequestReferenceValues implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for reference number
     *
     * @var ReferenceValuesReferenceNumber
     */
    public ReferenceValuesReferenceNumber $referenceNumber;
    /**
     * Required if ReferenceNumber/Value is populated. Shipper's six digit account number. Must be six alphanumeric characters. Must be associated with the Internet account used to login.
     *
     * @var string
     */
    public string $shipperNumber;
    public function definedProperties(): array
    {
        return ['referenceNumber' => 'ReferenceNumber', 'shipperNumber' => 'ShipperNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for reference number
     *
     * @return ReferenceValuesReferenceNumber
     */
    public function getReferenceNumber(): ReferenceValuesReferenceNumber
    {
        return $this->referenceNumber;
    }
    /**
     * Container for reference number
     *
     * @param ReferenceValuesReferenceNumber $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(ReferenceValuesReferenceNumber $referenceNumber): self
    {
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
    /**
     * Required if ReferenceNumber/Value is populated. Shipper's six digit account number. Must be six alphanumeric characters. Must be associated with the Internet account used to login.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Required if ReferenceNumber/Value is populated. Shipper's six digit account number. Must be six alphanumeric characters. Must be associated with the Internet account used to login.
     *
     * @param string $shipperNumber
     *
     * @return self
     */
    public function setShipperNumber(string $shipperNumber): self
    {
        $this->shipperNumber = $shipperNumber;
        return $this;
    }
}