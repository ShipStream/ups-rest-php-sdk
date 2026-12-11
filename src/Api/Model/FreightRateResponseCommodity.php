<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateResponseCommodity implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Unique identifier for the commodity.
     *
     * @var string
     */
    public string $commodityID;
    /**
     * Description of the line item.
     *
     * @var string
     */
    public string $description;
    /**
     * Commodity Weight Container.
     *
     * @var CommodityWeight
     */
    public CommodityWeight $weight;
    /**
     * Adjusted Weight Container.
     *
     * @var CommodityAdjustedWeight
     */
    public CommodityAdjustedWeight $adjustedWeight;
    public function definedProperties(): array
    {
        return ['commodityID' => 'CommodityID', 'description' => 'Description', 'weight' => 'Weight', 'adjustedWeight' => 'AdjustedWeight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Unique identifier for the commodity.
     *
     * @return string
     */
    public function getCommodityID(): string
    {
        return $this->commodityID;
    }
    /**
     * Unique identifier for the commodity.
     *
     * @param string $commodityID
     *
     * @return self
     */
    public function setCommodityID(string $commodityID): self
    {
        $this->commodityID = $commodityID;
        return $this;
    }
    /**
     * Description of the line item.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the line item.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
    /**
     * Commodity Weight Container.
     *
     * @return CommodityWeight
     */
    public function getWeight(): CommodityWeight
    {
        return $this->weight;
    }
    /**
     * Commodity Weight Container.
     *
     * @param CommodityWeight $weight
     *
     * @return self
     */
    public function setWeight(CommodityWeight $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
    /**
     * Adjusted Weight Container.
     *
     * @return CommodityAdjustedWeight
     */
    public function getAdjustedWeight(): CommodityAdjustedWeight
    {
        return $this->adjustedWeight;
    }
    /**
     * Adjusted Weight Container.
     *
     * @param CommodityAdjustedWeight $adjustedWeight
     *
     * @return self
     */
    public function setAdjustedWeight(CommodityAdjustedWeight $adjustedWeight): self
    {
        $this->adjustedWeight = $adjustedWeight;
        return $this;
    }
}