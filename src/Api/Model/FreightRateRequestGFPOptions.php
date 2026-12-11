<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestGFPOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicator for GFP accessorial rate indicator.
     *
     * @var string
     */
    public string $gPFAccesorialRateIndicator;
    /**
     * Container for On-Call related elements
     *
     * @var GFPOptionsOnCallInformation
     */
    public GFPOptionsOnCallInformation $onCallInformation;
    public function definedProperties(): array
    {
        return ['gPFAccesorialRateIndicator' => 'GPFAccesorialRateIndicator', 'onCallInformation' => 'OnCallInformation'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicator for GFP accessorial rate indicator.
     *
     * @return string
     */
    public function getGPFAccesorialRateIndicator(): string
    {
        return $this->gPFAccesorialRateIndicator;
    }
    /**
     * Indicator for GFP accessorial rate indicator.
     *
     * @param string $gPFAccesorialRateIndicator
     *
     * @return self
     */
    public function setGPFAccesorialRateIndicator(string $gPFAccesorialRateIndicator): self
    {
        $this->gPFAccesorialRateIndicator = $gPFAccesorialRateIndicator;
        return $this;
    }
    /**
     * Container for On-Call related elements
     *
     * @return GFPOptionsOnCallInformation
     */
    public function getOnCallInformation(): GFPOptionsOnCallInformation
    {
        return $this->onCallInformation;
    }
    /**
     * Container for On-Call related elements
     *
     * @param GFPOptionsOnCallInformation $onCallInformation
     *
     * @return self
     */
    public function setOnCallInformation(GFPOptionsOnCallInformation $onCallInformation): self
    {
        $this->onCallInformation = $onCallInformation;
        return $this;
    }
}