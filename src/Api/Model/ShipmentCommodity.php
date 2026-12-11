<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentCommodity implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Unique identifier for the commodity.
     *
     * @var string
     */
    public string $commodityID;
    /**
     * Description of articles, special marks, freight codes.
     *
     * @var string
     */
    public string $description;
    /**
     * Weight of the package.
     *
     * @var string
     */
    public string $weight;
    /**
     * Dimensions Container.
     *
     * @var FreightShipCommodityDimensions
     */
    public FreightShipCommodityDimensions $dimensions;
    /**
     * Number of Pieces.
     *
     * @var string
     */
    public string $numberOfPieces;
    /**
     * PackagingType Container.
     *
     * @var CommodityPackagingType
     */
    public CommodityPackagingType $packagingType;
    /**
     * Hazmat Indicator.
     *
     * @var string
     */
    public string $dangerousGoodsIndicator;
    /**
     * Unit price of the commodity.
     *
     * @var string
     */
    public string $commodityValue;
    /**
     * Class.
     *
     * @var string
     */
    public string $freightClass;
    /**
     * NMFC.
     *
     * @var string
     */
    public string $nMFCCommodityCode;
    /**
     * Container for National Motor Freight Classification Commodity.  This Container is for customers who choose to send the NMFC Prime and sub code as two different fields.
     * This container is mutually exclusive with NMFCCommodityCode element above.
     *
     * @var CommodityNMFCCommodity
     */
    public CommodityNMFCCommodity $nMFCCommodity;
    public function definedProperties(): array
    {
        return ['commodityID' => 'CommodityID', 'description' => 'Description', 'weight' => 'Weight', 'dimensions' => 'Dimensions', 'numberOfPieces' => 'NumberOfPieces', 'packagingType' => 'PackagingType', 'dangerousGoodsIndicator' => 'DangerousGoodsIndicator', 'commodityValue' => 'CommodityValue', 'freightClass' => 'FreightClass', 'nMFCCommodityCode' => 'NMFCCommodityCode', 'nMFCCommodity' => 'NMFCCommodity'];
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
     * Description of articles, special marks, freight codes.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of articles, special marks, freight codes.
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
     * Weight of the package.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * Weight of the package.
     *
     * @param string $weight
     *
     * @return self
     */
    public function setWeight(string $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
    /**
     * Dimensions Container.
     *
     * @return FreightShipCommodityDimensions
     */
    public function getDimensions(): FreightShipCommodityDimensions
    {
        return $this->dimensions;
    }
    /**
     * Dimensions Container.
     *
     * @param FreightShipCommodityDimensions $dimensions
     *
     * @return self
     */
    public function setDimensions(FreightShipCommodityDimensions $dimensions): self
    {
        $this->dimensions = $dimensions;
        return $this;
    }
    /**
     * Number of Pieces.
     *
     * @return string
     */
    public function getNumberOfPieces(): string
    {
        return $this->numberOfPieces;
    }
    /**
     * Number of Pieces.
     *
     * @param string $numberOfPieces
     *
     * @return self
     */
    public function setNumberOfPieces(string $numberOfPieces): self
    {
        $this->numberOfPieces = $numberOfPieces;
        return $this;
    }
    /**
     * PackagingType Container.
     *
     * @return CommodityPackagingType
     */
    public function getPackagingType(): CommodityPackagingType
    {
        return $this->packagingType;
    }
    /**
     * PackagingType Container.
     *
     * @param CommodityPackagingType $packagingType
     *
     * @return self
     */
    public function setPackagingType(CommodityPackagingType $packagingType): self
    {
        $this->packagingType = $packagingType;
        return $this;
    }
    /**
     * Hazmat Indicator.
     *
     * @return string
     */
    public function getDangerousGoodsIndicator(): string
    {
        return $this->dangerousGoodsIndicator;
    }
    /**
     * Hazmat Indicator.
     *
     * @param string $dangerousGoodsIndicator
     *
     * @return self
     */
    public function setDangerousGoodsIndicator(string $dangerousGoodsIndicator): self
    {
        $this->dangerousGoodsIndicator = $dangerousGoodsIndicator;
        return $this;
    }
    /**
     * Unit price of the commodity.
     *
     * @return string
     */
    public function getCommodityValue(): string
    {
        return $this->commodityValue;
    }
    /**
     * Unit price of the commodity.
     *
     * @param string $commodityValue
     *
     * @return self
     */
    public function setCommodityValue(string $commodityValue): self
    {
        $this->commodityValue = $commodityValue;
        return $this;
    }
    /**
     * Class.
     *
     * @return string
     */
    public function getFreightClass(): string
    {
        return $this->freightClass;
    }
    /**
     * Class.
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
     * NMFC.
     *
     * @return string
     */
    public function getNMFCCommodityCode(): string
    {
        return $this->nMFCCommodityCode;
    }
    /**
     * NMFC.
     *
     * @param string $nMFCCommodityCode
     *
     * @return self
     */
    public function setNMFCCommodityCode(string $nMFCCommodityCode): self
    {
        $this->nMFCCommodityCode = $nMFCCommodityCode;
        return $this;
    }
    /**
     * Container for National Motor Freight Classification Commodity.  This Container is for customers who choose to send the NMFC Prime and sub code as two different fields.
     * This container is mutually exclusive with NMFCCommodityCode element above.
     *
     * @return CommodityNMFCCommodity
     */
    public function getNMFCCommodity(): CommodityNMFCCommodity
    {
        return $this->nMFCCommodity;
    }
    /**
     * Container for National Motor Freight Classification Commodity.  This Container is for customers who choose to send the NMFC Prime and sub code as two different fields.
     * This container is mutually exclusive with NMFCCommodityCode element above.
     *
     * @param CommodityNMFCCommodity $nMFCCommodity
     *
     * @return self
     */
    public function setNMFCCommodity(CommodityNMFCCommodity $nMFCCommodity): self
    {
        $this->nMFCCommodity = $nMFCCommodity;
        return $this;
    }
}