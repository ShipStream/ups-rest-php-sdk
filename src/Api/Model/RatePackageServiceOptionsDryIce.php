<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatePackageServiceOptionsDryIce implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Regulation set for DryIce Shipment. Valid values: CFR = For HazMat regulated by US Dept of Transportation within the U.S. or ground shipments to Canada,IATA = For Worldwide Air movement.   The following values are valid: CFR and IATA.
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
     * Presence/Absence Indicator. Any value inside is ignored. Relevant only in CFR regulation set. If present it is used to designate the Dry Ice is for any medical use and rates are adjusted for DryIce weight more than 2.5 KGS or 5.5 LBS.
     *
     * @var string
     */
    public string $medicalUseIndicator;
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Indicates a Dry Ice audit will be performed per the Regulation Set requirements. Empty tag means indicator is present.
     *
     * @var string
     */
    public string $auditRequired;
    public function definedProperties(): array
    {
        return ['regulationSet' => 'RegulationSet', 'dryIceWeight' => 'DryIceWeight', 'medicalUseIndicator' => 'MedicalUseIndicator', 'auditRequired' => 'AuditRequired'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Regulation set for DryIce Shipment. Valid values: CFR = For HazMat regulated by US Dept of Transportation within the U.S. or ground shipments to Canada,IATA = For Worldwide Air movement.   The following values are valid: CFR and IATA.
     *
     * @return string
     */
    public function getRegulationSet(): string
    {
        return $this->regulationSet;
    }
    /**
     * Regulation set for DryIce Shipment. Valid values: CFR = For HazMat regulated by US Dept of Transportation within the U.S. or ground shipments to Canada,IATA = For Worldwide Air movement.   The following values are valid: CFR and IATA.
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
     * Presence/Absence Indicator. Any value inside is ignored. Relevant only in CFR regulation set. If present it is used to designate the Dry Ice is for any medical use and rates are adjusted for DryIce weight more than 2.5 KGS or 5.5 LBS.
     *
     * @return string
     */
    public function getMedicalUseIndicator(): string
    {
        return $this->medicalUseIndicator;
    }
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Relevant only in CFR regulation set. If present it is used to designate the Dry Ice is for any medical use and rates are adjusted for DryIce weight more than 2.5 KGS or 5.5 LBS.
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
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Indicates a Dry Ice audit will be performed per the Regulation Set requirements. Empty tag means indicator is present.
     *
     * @return string
     */
    public function getAuditRequired(): string
    {
        return $this->auditRequired;
    }
    /**
     * Presence/Absence Indicator. Any value inside is ignored. Indicates a Dry Ice audit will be performed per the Regulation Set requirements. Empty tag means indicator is present.
     *
     * @param string $auditRequired
     *
     * @return self
     */
    public function setAuditRequired(string $auditRequired): self
    {
        $this->auditRequired = $auditRequired;
        return $this;
    }
}