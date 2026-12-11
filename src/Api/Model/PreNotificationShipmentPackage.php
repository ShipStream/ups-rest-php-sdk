<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreNotificationShipmentPackage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The packages tracking number.
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * Container to hold package weight information.  Package weight is a required for Ground Freight Pricing shipments and Heavy Goods service. Package Weight will be ignored for Simple Rate.
     *
     * @var PackagePackageWeight
     */
    public PackagePackageWeight $packageWeight;
    /**
     * Declares that a package was prepared according to ground, passenger aircraft, or cargo aircraft only. Only required when the CommodityRegulatedLevelCode is FR or LQ.  Valid entries include: GND, CAO, PAX.
     *
     * @var string
     */
    public string $transportationMode;
    /**
     * Indicator to specify that a Dangerous Goods package is voided. True if VoidIndicator tag exists; false otherwise.
     *
     * @var string
     */
    public string $voidIndicator;
    /**
     * Regulated Commodity Transport Package Score Quantity
     *
     * @var string
     */
    public string $packagePoints;
    /**
     * @var list<PreNotificationPackageChemicalRecord>
     */
    public array $chemicalRecord;
    public function definedProperties(): array
    {
        return ['trackingNumber' => 'TrackingNumber', 'packageWeight' => 'PackageWeight', 'transportationMode' => 'TransportationMode', 'voidIndicator' => 'VoidIndicator', 'packagePoints' => 'PackagePoints', 'chemicalRecord' => 'ChemicalRecord'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The packages tracking number.
     *
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
     * The packages tracking number.
     *
     * @param string $trackingNumber
     *
     * @return self
     */
    public function setTrackingNumber(string $trackingNumber): self
    {
        $this->trackingNumber = $trackingNumber;
        return $this;
    }
    /**
     * Container to hold package weight information.  Package weight is a required for Ground Freight Pricing shipments and Heavy Goods service. Package Weight will be ignored for Simple Rate.
     *
     * @return PackagePackageWeight
     */
    public function getPackageWeight(): PackagePackageWeight
    {
        return $this->packageWeight;
    }
    /**
     * Container to hold package weight information.  Package weight is a required for Ground Freight Pricing shipments and Heavy Goods service. Package Weight will be ignored for Simple Rate.
     *
     * @param PackagePackageWeight $packageWeight
     *
     * @return self
     */
    public function setPackageWeight(PackagePackageWeight $packageWeight): self
    {
        $this->packageWeight = $packageWeight;
        return $this;
    }
    /**
     * Declares that a package was prepared according to ground, passenger aircraft, or cargo aircraft only. Only required when the CommodityRegulatedLevelCode is FR or LQ.  Valid entries include: GND, CAO, PAX.
     *
     * @return string
     */
    public function getTransportationMode(): string
    {
        return $this->transportationMode;
    }
    /**
     * Declares that a package was prepared according to ground, passenger aircraft, or cargo aircraft only. Only required when the CommodityRegulatedLevelCode is FR or LQ.  Valid entries include: GND, CAO, PAX.
     *
     * @param string $transportationMode
     *
     * @return self
     */
    public function setTransportationMode(string $transportationMode): self
    {
        $this->transportationMode = $transportationMode;
        return $this;
    }
    /**
     * Indicator to specify that a Dangerous Goods package is voided. True if VoidIndicator tag exists; false otherwise.
     *
     * @return string
     */
    public function getVoidIndicator(): string
    {
        return $this->voidIndicator;
    }
    /**
     * Indicator to specify that a Dangerous Goods package is voided. True if VoidIndicator tag exists; false otherwise.
     *
     * @param string $voidIndicator
     *
     * @return self
     */
    public function setVoidIndicator(string $voidIndicator): self
    {
        $this->voidIndicator = $voidIndicator;
        return $this;
    }
    /**
     * Regulated Commodity Transport Package Score Quantity
     *
     * @return string
     */
    public function getPackagePoints(): string
    {
        return $this->packagePoints;
    }
    /**
     * Regulated Commodity Transport Package Score Quantity
     *
     * @param string $packagePoints
     *
     * @return self
     */
    public function setPackagePoints(string $packagePoints): self
    {
        $this->packagePoints = $packagePoints;
        return $this;
    }
    /**
     * @return list<PreNotificationPackageChemicalRecord>
     */
    public function getChemicalRecord(): array
    {
        return $this->chemicalRecord;
    }
    /**
     * @param list<PreNotificationPackageChemicalRecord> $chemicalRecord
     *
     * @return self
     */
    public function setChemicalRecord(array $chemicalRecord): self
    {
        $this->chemicalRecord = $chemicalRecord;
        return $this;
    }
}