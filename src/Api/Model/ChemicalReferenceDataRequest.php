<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalReferenceDataRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains Chemical Reference Data request criteria components.
     *
     * @var ChemicalReferenceDataRequestRequest
     */
    public ChemicalReferenceDataRequestRequest $request;
    /**
     * This is the ID number (UN/NA/ID) for the specified commodity. UN/NA/ID Identification Number assigned to the specified regulated good. (Include the UN/NA/ID as part of the entry).  At least one of the information - IDNumber or ProperShippingName should be provided to retrieve Chemical Reference Data.
     *
     * @var string
     */
    public string $iDNumber;
    /**
     * The Proper Shipping Name assigned by ADR, CFR or IATA.   At least one of the information - IDNumber or ProperShippingName should be provided to retrieve Chemical Reference Data.
     *
     * @var string
     */
    public string $properShippingName;
    /**
     * Shipper's six digit account number.  Your UPS Account Number must have correct Dangerous goods contract to successfully use this Webservice.
     *
     * @var string
     */
    public string $shipperNumber;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'iDNumber' => 'IDNumber', 'properShippingName' => 'ProperShippingName', 'shipperNumber' => 'ShipperNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains Chemical Reference Data request criteria components.
     *
     * @return ChemicalReferenceDataRequestRequest
     */
    public function getRequest(): ChemicalReferenceDataRequestRequest
    {
        return $this->request;
    }
    /**
     * Contains Chemical Reference Data request criteria components.
     *
     * @param ChemicalReferenceDataRequestRequest $request
     *
     * @return self
     */
    public function setRequest(ChemicalReferenceDataRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * This is the ID number (UN/NA/ID) for the specified commodity. UN/NA/ID Identification Number assigned to the specified regulated good. (Include the UN/NA/ID as part of the entry).  At least one of the information - IDNumber or ProperShippingName should be provided to retrieve Chemical Reference Data.
     *
     * @return string
     */
    public function getIDNumber(): string
    {
        return $this->iDNumber;
    }
    /**
     * This is the ID number (UN/NA/ID) for the specified commodity. UN/NA/ID Identification Number assigned to the specified regulated good. (Include the UN/NA/ID as part of the entry).  At least one of the information - IDNumber or ProperShippingName should be provided to retrieve Chemical Reference Data.
     *
     * @param string $iDNumber
     *
     * @return self
     */
    public function setIDNumber(string $iDNumber): self
    {
        $this->iDNumber = $iDNumber;
        return $this;
    }
    /**
     * The Proper Shipping Name assigned by ADR, CFR or IATA.   At least one of the information - IDNumber or ProperShippingName should be provided to retrieve Chemical Reference Data.
     *
     * @return string
     */
    public function getProperShippingName(): string
    {
        return $this->properShippingName;
    }
    /**
     * The Proper Shipping Name assigned by ADR, CFR or IATA.   At least one of the information - IDNumber or ProperShippingName should be provided to retrieve Chemical Reference Data.
     *
     * @param string $properShippingName
     *
     * @return self
     */
    public function setProperShippingName(string $properShippingName): self
    {
        $this->properShippingName = $properShippingName;
        return $this;
    }
    /**
     * Shipper's six digit account number.  Your UPS Account Number must have correct Dangerous goods contract to successfully use this Webservice.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Shipper's six digit account number.  Your UPS Account Number must have correct Dangerous goods contract to successfully use this Webservice.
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