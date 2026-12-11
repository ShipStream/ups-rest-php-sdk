<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AcceptanceAuditPreCheckRequestShipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipper's six digit account number.  Your UPS Account Number must have correct Dangerous goods contract to successfully use this Webservice.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * Ship From address container.
     *
     * @var AcceptanceAuditPreCheckShipmentShipFromAddress
     */
    public AcceptanceAuditPreCheckShipmentShipFromAddress $shipFromAddress;
    /**
     * Ship To address container.
     *
     * @var AcceptanceAuditPreCheckShipmentShipToAddress
     */
    public AcceptanceAuditPreCheckShipmentShipToAddress $shipToAddress;
    /**
     * Service Container.
     *
     * @var ShipmentService
     */
    public ShipmentService $service;
    /**
     * The Regulatory set associated with every regulated shipment. It must be same across the shipment. Not required when the CommodityRegulatedLevelCode is EQ.  Valid values: ADR, 49CFR, IATA.
     * 
     * ADR = Europe to Europe Ground Movement
     * 49CFR = HazMat regulated by US Dept. of Transportation within the U.S. or ground shipments to Canada
     * IATA= Worldwide Air movement.
     *
     * @var string
     */
    public string $regulationSet;
    /**
     * @var list<AcceptanceAuditPreCheckShipmentPackage>
     */
    public array $package;
    public function definedProperties(): array
    {
        return ['shipperNumber' => 'ShipperNumber', 'shipFromAddress' => 'ShipFromAddress', 'shipToAddress' => 'ShipToAddress', 'service' => 'Service', 'regulationSet' => 'RegulationSet', 'package' => 'Package'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    /**
     * Ship From address container.
     *
     * @return AcceptanceAuditPreCheckShipmentShipFromAddress
     */
    public function getShipFromAddress(): AcceptanceAuditPreCheckShipmentShipFromAddress
    {
        return $this->shipFromAddress;
    }
    /**
     * Ship From address container.
     *
     * @param AcceptanceAuditPreCheckShipmentShipFromAddress $shipFromAddress
     *
     * @return self
     */
    public function setShipFromAddress(AcceptanceAuditPreCheckShipmentShipFromAddress $shipFromAddress): self
    {
        $this->shipFromAddress = $shipFromAddress;
        return $this;
    }
    /**
     * Ship To address container.
     *
     * @return AcceptanceAuditPreCheckShipmentShipToAddress
     */
    public function getShipToAddress(): AcceptanceAuditPreCheckShipmentShipToAddress
    {
        return $this->shipToAddress;
    }
    /**
     * Ship To address container.
     *
     * @param AcceptanceAuditPreCheckShipmentShipToAddress $shipToAddress
     *
     * @return self
     */
    public function setShipToAddress(AcceptanceAuditPreCheckShipmentShipToAddress $shipToAddress): self
    {
        $this->shipToAddress = $shipToAddress;
        return $this;
    }
    /**
     * Service Container.
     *
     * @return ShipmentService
     */
    public function getService(): ShipmentService
    {
        return $this->service;
    }
    /**
     * Service Container.
     *
     * @param ShipmentService $service
     *
     * @return self
     */
    public function setService(ShipmentService $service): self
    {
        $this->service = $service;
        return $this;
    }
    /**
     * The Regulatory set associated with every regulated shipment. It must be same across the shipment. Not required when the CommodityRegulatedLevelCode is EQ.  Valid values: ADR, 49CFR, IATA.
     *
     * ADR = Europe to Europe Ground Movement
     * 49CFR = HazMat regulated by US Dept. of Transportation within the U.S. or ground shipments to Canada
     * IATA= Worldwide Air movement.
     *
     * @return string
     */
    public function getRegulationSet(): string
    {
        return $this->regulationSet;
    }
    /**
     * The Regulatory set associated with every regulated shipment. It must be same across the shipment. Not required when the CommodityRegulatedLevelCode is EQ.  Valid values: ADR, 49CFR, IATA.
     *
     * ADR = Europe to Europe Ground Movement
     * 49CFR = HazMat regulated by US Dept. of Transportation within the U.S. or ground shipments to Canada
     * IATA= Worldwide Air movement.
     *
     * @param string $regulationSet
     *
     * @return self
     */
    public function setRegulationSet(string $regulationSet): self
    {
        $this->regulationSet = $regulationSet;
        return $this;
    }
    /**
     * @return list<AcceptanceAuditPreCheckShipmentPackage>
     */
    public function getPackage(): array
    {
        return $this->package;
    }
    /**
     * @param list<AcceptanceAuditPreCheckShipmentPackage> $package
     *
     * @return self
     */
    public function setPackage(array $package): self
    {
        $this->package = $package;
        return $this;
    }
}