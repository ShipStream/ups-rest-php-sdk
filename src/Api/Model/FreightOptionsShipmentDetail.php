<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightOptionsShipmentDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates hazardous materials
     *
     * @var string
     */
    public string $hazmatIndicator;
    /**
     * Pallet Details.
     *
     * @var ShipmentDetailPalletInformation
     */
    public ShipmentDetailPalletInformation $palletInformation;
    public function definedProperties(): array
    {
        return ['hazmatIndicator' => 'HazmatIndicator', 'palletInformation' => 'PalletInformation'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates hazardous materials
     *
     * @return string
     */
    public function getHazmatIndicator(): string
    {
        return $this->hazmatIndicator;
    }
    /**
     * Indicates hazardous materials
     *
     * @param string $hazmatIndicator
     *
     * @return self
     */
    public function setHazmatIndicator(string $hazmatIndicator): self
    {
        $this->hazmatIndicator = $hazmatIndicator;
        return $this;
    }
    /**
     * Pallet Details.
     *
     * @return ShipmentDetailPalletInformation
     */
    public function getPalletInformation(): ShipmentDetailPalletInformation
    {
        return $this->palletInformation;
    }
    /**
     * Pallet Details.
     *
     * @param ShipmentDetailPalletInformation $palletInformation
     *
     * @return self
     */
    public function setPalletInformation(ShipmentDetailPalletInformation $palletInformation): self
    {
        $this->palletInformation = $palletInformation;
        return $this;
    }
}