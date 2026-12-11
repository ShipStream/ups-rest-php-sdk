<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageCommodity implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Classification. Freight class partially determines the freight rate for the article.  Required for Ground Freight Pricing Shipments only.
     *
     * @var string
     */
    public string $freightClass;
    /**
     * Container to hold the NMFC codes.
     *
     * @var CommodityNMFC
     */
    public CommodityNMFC $nMFC;
    public function definedProperties(): array
    {
        return ['freightClass' => 'FreightClass', 'nMFC' => 'NMFC'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Classification. Freight class partially determines the freight rate for the article.  Required for Ground Freight Pricing Shipments only.
     *
     * @return string
     */
    public function getFreightClass(): string
    {
        return $this->freightClass;
    }
    /**
     * Freight Classification. Freight class partially determines the freight rate for the article.  Required for Ground Freight Pricing Shipments only.
     *
     * @param string $freightClass
     *
     * @return self
     */
    public function setFreightClass(string $freightClass): self
    {
        $this->freightClass = $freightClass;
        return $this;
    }
    /**
     * Container to hold the NMFC codes.
     *
     * @return CommodityNMFC
     */
    public function getNMFC(): CommodityNMFC
    {
        return $this->nMFC;
    }
    /**
     * Container to hold the NMFC codes.
     *
     * @param CommodityNMFC $nMFC
     *
     * @return self
     */
    public function setNMFC(CommodityNMFC $nMFC): self
    {
        $this->nMFC = $nMFC;
        return $this;
    }
}