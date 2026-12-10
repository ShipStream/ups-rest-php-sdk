<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentDetailPalletInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dimensions of largest pallet
     *
     * @var PalletInformationDimensions
     */
    public PalletInformationDimensions $dimensions;
    public function definedProperties(): array
    {
        return ['dimensions' => 'Dimensions'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dimensions of largest pallet
     *
     * @return PalletInformationDimensions
     */
    public function getDimensions(): PalletInformationDimensions
    {
        return $this->dimensions;
    }
    /**
     * Dimensions of largest pallet
     *
     * @param PalletInformationDimensions $dimensions
     *
     * @return self
     */
    public function setDimensions(PalletInformationDimensions $dimensions): self
    {
        $this->dimensions = $dimensions;
        return $this;
    }
}