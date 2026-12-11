<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipmentInformationFreightDensityInfo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The presence of the AdjustedHeightIndicator indicates that allow the height reduction adjustment for density based rate request.
     *
     * @var string
     */
    public string $adjustedHeightIndicator;
    /**
     * Container for the adjusted height.  Required if AdjustedHeightIndicator is present.
     *
     * @var FreightDensityInfoAdjustedHeight
     */
    public FreightDensityInfoAdjustedHeight $adjustedHeight;
    /**
     * @var list<FreightDensityInfoHandlingUnits>
     */
    public array $handlingUnits;
    public function definedProperties(): array
    {
        return ['adjustedHeightIndicator' => 'AdjustedHeightIndicator', 'adjustedHeight' => 'AdjustedHeight', 'handlingUnits' => 'HandlingUnits'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The presence of the AdjustedHeightIndicator indicates that allow the height reduction adjustment for density based rate request.
     *
     * @return string
     */
    public function getAdjustedHeightIndicator(): string
    {
        return $this->adjustedHeightIndicator;
    }
    /**
     * The presence of the AdjustedHeightIndicator indicates that allow the height reduction adjustment for density based rate request.
     *
     * @param string $adjustedHeightIndicator
     *
     * @return self
     */
    public function setAdjustedHeightIndicator(string $adjustedHeightIndicator): self
    {
        $this->adjustedHeightIndicator = $adjustedHeightIndicator;
        return $this;
    }
    /**
     * Container for the adjusted height.  Required if AdjustedHeightIndicator is present.
     *
     * @return FreightDensityInfoAdjustedHeight
     */
    public function getAdjustedHeight(): FreightDensityInfoAdjustedHeight
    {
        return $this->adjustedHeight;
    }
    /**
     * Container for the adjusted height.  Required if AdjustedHeightIndicator is present.
     *
     * @param FreightDensityInfoAdjustedHeight $adjustedHeight
     *
     * @return self
     */
    public function setAdjustedHeight(FreightDensityInfoAdjustedHeight $adjustedHeight): self
    {
        $this->adjustedHeight = $adjustedHeight;
        return $this;
    }
    /**
     * @return list<FreightDensityInfoHandlingUnits>
     */
    public function getHandlingUnits(): array
    {
        return $this->handlingUnits;
    }
    /**
     * @param list<FreightDensityInfoHandlingUnits> $handlingUnits
     *
     * @return self
     */
    public function setHandlingUnits(array $handlingUnits): self
    {
        $this->handlingUnits = $handlingUnits;
        return $this;
    }
}