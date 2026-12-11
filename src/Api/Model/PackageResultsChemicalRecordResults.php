<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageResultsChemicalRecordResults implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Identifies the Chemical Record.
     *
     * @var string
     */
    public string $chemicalRecordIdentifier;
    /**
     * Total points for the chemical records.
     *
     * @var string
     */
    public string $aDRPoints;
    /**
     * Transport Category.  Valid values: 0 to 4
     *
     * @var string
     */
    public string $transportCategory;
    /**
     * Defines what is restricted to pass through a tunnel.
     *
     * @var string
     */
    public string $tunnelRestrictionCode;
    /**
     * Number of ADR Units (Liters/Kg)
     * Format: 9999.99
     *
     * @var string
     */
    public string $aDRUnits;
    public function definedProperties(): array
    {
        return ['chemicalRecordIdentifier' => 'ChemicalRecordIdentifier', 'aDRPoints' => 'ADRPoints', 'transportCategory' => 'TransportCategory', 'tunnelRestrictionCode' => 'TunnelRestrictionCode', 'aDRUnits' => 'ADRUnits'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Identifies the Chemical Record.
     *
     * @return string
     */
    public function getChemicalRecordIdentifier(): string
    {
        return $this->chemicalRecordIdentifier;
    }
    /**
     * Identifies the Chemical Record.
     *
     * @param string $chemicalRecordIdentifier
     *
     * @return self
     */
    public function setChemicalRecordIdentifier(string $chemicalRecordIdentifier): self
    {
        $this->chemicalRecordIdentifier = $chemicalRecordIdentifier;
        return $this;
    }
    /**
     * Total points for the chemical records.
     *
     * @return string
     */
    public function getADRPoints(): string
    {
        return $this->aDRPoints;
    }
    /**
     * Total points for the chemical records.
     *
     * @param string $aDRPoints
     *
     * @return self
     */
    public function setADRPoints(string $aDRPoints): self
    {
        $this->aDRPoints = $aDRPoints;
        return $this;
    }
    /**
     * Transport Category.  Valid values: 0 to 4
     *
     * @return string
     */
    public function getTransportCategory(): string
    {
        return $this->transportCategory;
    }
    /**
     * Transport Category.  Valid values: 0 to 4
     *
     * @param string $transportCategory
     *
     * @return self
     */
    public function setTransportCategory(string $transportCategory): self
    {
        $this->transportCategory = $transportCategory;
        return $this;
    }
    /**
     * Defines what is restricted to pass through a tunnel.
     *
     * @return string
     */
    public function getTunnelRestrictionCode(): string
    {
        return $this->tunnelRestrictionCode;
    }
    /**
     * Defines what is restricted to pass through a tunnel.
     *
     * @param string $tunnelRestrictionCode
     *
     * @return self
     */
    public function setTunnelRestrictionCode(string $tunnelRestrictionCode): self
    {
        $this->tunnelRestrictionCode = $tunnelRestrictionCode;
        return $this;
    }
    /**
     * Number of ADR Units (Liters/Kg)
     * Format: 9999.99
     *
     * @return string
     */
    public function getADRUnits(): string
    {
        return $this->aDRUnits;
    }
    /**
     * Number of ADR Units (Liters/Kg)
     * Format: 9999.99
     *
     * @param string $aDRUnits
     *
     * @return self
     */
    public function setADRUnits(string $aDRUnits): self
    {
        $this->aDRUnits = $aDRUnits;
        return $this;
    }
}