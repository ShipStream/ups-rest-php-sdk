<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageServiceOptionsDryIce implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Regulation set for dryIce Shipment. Valid values: CFR = HazMat regulated by US Dept. of Transportation within the U.S. or ground shipments to Canada, IATA= Worldwide Air movement.  The following values are valid: IATA, CFR.
     *
     * @var string
     */
    public string $regulationSet;
    /**
     * Container for Dry Ice weight.
     *
     * @var DryIceDryIceWeight
     */
    public DryIceDryIceWeight $dryIceWeight;
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Relevant only in CFR regulation set. If present it is used to designate the dry Ice is for any medical use and rates are adjusted for DryIce weight more than 2.5 Kgs or 5.7 Lbs.
     *
     * @var string
     */
    public string $medicalUseIndicator;
    public function definedProperties(): array
    {
        return ['regulationSet' => 'RegulationSet', 'dryIceWeight' => 'DryIceWeight', 'medicalUseIndicator' => 'MedicalUseIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Regulation set for dryIce Shipment. Valid values: CFR = HazMat regulated by US Dept. of Transportation within the U.S. or ground shipments to Canada, IATA= Worldwide Air movement.  The following values are valid: IATA, CFR.
     *
     * @return string
     */
    public function getRegulationSet(): string
    {
        return $this->regulationSet;
    }
    /**
     * Regulation set for dryIce Shipment. Valid values: CFR = HazMat regulated by US Dept. of Transportation within the U.S. or ground shipments to Canada, IATA= Worldwide Air movement.  The following values are valid: IATA, CFR.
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
     * Container for Dry Ice weight.
     *
     * @return DryIceDryIceWeight
     */
    public function getDryIceWeight(): DryIceDryIceWeight
    {
        return $this->dryIceWeight;
    }
    /**
     * Container for Dry Ice weight.
     *
     * @param DryIceDryIceWeight $dryIceWeight
     *
     * @return self
     */
    public function setDryIceWeight(DryIceDryIceWeight $dryIceWeight): self
    {
        $this->dryIceWeight = $dryIceWeight;
        return $this;
    }
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Relevant only in CFR regulation set. If present it is used to designate the dry Ice is for any medical use and rates are adjusted for DryIce weight more than 2.5 Kgs or 5.7 Lbs.
     *
     * @return string
     */
    public function getMedicalUseIndicator(): string
    {
        return $this->medicalUseIndicator;
    }
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Relevant only in CFR regulation set. If present it is used to designate the dry Ice is for any medical use and rates are adjusted for DryIce weight more than 2.5 Kgs or 5.7 Lbs.
     *
     * @param string $medicalUseIndicator
     *
     * @return self
     */
    public function setMedicalUseIndicator(string $medicalUseIndicator): self
    {
        $this->medicalUseIndicator = $medicalUseIndicator;
        return $this;
    }
}