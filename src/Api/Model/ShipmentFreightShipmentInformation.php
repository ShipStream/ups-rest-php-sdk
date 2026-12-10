<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentFreightShipmentInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Density Info container.  Required if DensityEligibleIndicator is present.
     *
     * @var FreightShipmentInformationFreightDensityInfo
     */
    public FreightShipmentInformationFreightDensityInfo $freightDensityInfo;
    /**
     * The presence of the tag indicates that the rate request is density based.
     * For Density Based Rating (DBR), the customer must have DBR Contract Service.
     *
     * @var string
     */
    public string $densityEligibleIndicator;
    public function definedProperties(): array
    {
        return ['freightDensityInfo' => 'FreightDensityInfo', 'densityEligibleIndicator' => 'DensityEligibleIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Density Info container.  Required if DensityEligibleIndicator is present.
     *
     * @return FreightShipmentInformationFreightDensityInfo
     */
    public function getFreightDensityInfo(): FreightShipmentInformationFreightDensityInfo
    {
        return $this->freightDensityInfo;
    }
    /**
     * Freight Density Info container.  Required if DensityEligibleIndicator is present.
     *
     * @param FreightShipmentInformationFreightDensityInfo $freightDensityInfo
     *
     * @return self
     */
    public function setFreightDensityInfo(FreightShipmentInformationFreightDensityInfo $freightDensityInfo): self
    {
        $this->freightDensityInfo = $freightDensityInfo;
        return $this;
    }
    /**
     * The presence of the tag indicates that the rate request is density based.
     * For Density Based Rating (DBR), the customer must have DBR Contract Service.
     *
     * @return string
     */
    public function getDensityEligibleIndicator(): string
    {
        return $this->densityEligibleIndicator;
    }
    /**
     * The presence of the tag indicates that the rate request is density based.
     * For Density Based Rating (DBR), the customer must have DBR Contract Service.
     *
     * @param string $densityEligibleIndicator
     *
     * @return self
     */
    public function setDensityEligibleIndicator(string $densityEligibleIndicator): self
    {
        $this->densityEligibleIndicator = $densityEligibleIndicator;
        return $this;
    }
}