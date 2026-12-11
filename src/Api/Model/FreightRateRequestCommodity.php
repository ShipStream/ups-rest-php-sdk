<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestCommodity implements AdditionalPropertiesInterface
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
    /**
     * Dimensions Container.
     *
     * @var CommodityDimensions
     */
    public CommodityDimensions $dimensions;
    /**
     * Number of piece of the commodity in the handling unit.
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
     * The presence of the tag DangerousGoodsIndicator indicates that the commodity is of type dangerous goods.
     * Required for at least one commodity when the dangerous goods accessorial is passed.
     *
     * @var string
     */
    public string $dangerousGoodsIndicator;
    /**
     * CommodityValue Container.
     *
     * @var CommodityCommodityValue
     */
    public CommodityCommodityValue $commodityValue;
    /**
     * Freight Classification.
     * Refer to Ground Freight Classes in the Appendix for valid values.
     *
     * @var string
     */
    public string $freightClass;
    /**
     * National Motor Freight Classification Commodity code.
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
        return ['commodityID' => 'CommodityID', 'description' => 'Description', 'weight' => 'Weight', 'adjustedWeight' => 'AdjustedWeight', 'dimensions' => 'Dimensions', 'numberOfPieces' => 'NumberOfPieces', 'packagingType' => 'PackagingType', 'dangerousGoodsIndicator' => 'DangerousGoodsIndicator', 'commodityValue' => 'CommodityValue', 'freightClass' => 'FreightClass', 'nMFCCommodityCode' => 'NMFCCommodityCode', 'nMFCCommodity' => 'NMFCCommodity'];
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
    /**
     * Dimensions Container.
     *
     * @return CommodityDimensions
     */
    public function getDimensions(): CommodityDimensions
    {
        return $this->dimensions;
    }
    /**
     * Dimensions Container.
     *
     * @param CommodityDimensions $dimensions
     *
     * @return self
     */
    public function setDimensions(CommodityDimensions $dimensions): self
    {
        $this->dimensions = $dimensions;
        return $this;
    }
    /**
     * Number of piece of the commodity in the handling unit.
     *
     * @return string
     */
    public function getNumberOfPieces(): string
    {
        return $this->numberOfPieces;
    }
    /**
     * Number of piece of the commodity in the handling unit.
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
     * The presence of the tag DangerousGoodsIndicator indicates that the commodity is of type dangerous goods.
     * Required for at least one commodity when the dangerous goods accessorial is passed.
     *
     * @return string
     */
    public function getDangerousGoodsIndicator(): string
    {
        return $this->dangerousGoodsIndicator;
    }
    /**
     * The presence of the tag DangerousGoodsIndicator indicates that the commodity is of type dangerous goods.
     * Required for at least one commodity when the dangerous goods accessorial is passed.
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
     * CommodityValue Container.
     *
     * @return CommodityCommodityValue
     */
    public function getCommodityValue(): CommodityCommodityValue
    {
        return $this->commodityValue;
    }
    /**
     * CommodityValue Container.
     *
     * @param CommodityCommodityValue $commodityValue
     *
     * @return self
     */
    public function setCommodityValue(CommodityCommodityValue $commodityValue): self
    {
        $this->commodityValue = $commodityValue;
        return $this;
    }
    /**
     * Freight Classification.
     * Refer to Ground Freight Classes in the Appendix for valid values.
     *
     * @return string
     */
    public function getFreightClass(): string
    {
        return $this->freightClass;
    }
    /**
     * Freight Classification.
     * Refer to Ground Freight Classes in the Appendix for valid values.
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
     * National Motor Freight Classification Commodity code.
     *
     * @return string
     */
    public function getNMFCCommodityCode(): string
    {
        return $this->nMFCCommodityCode;
    }
    /**
     * National Motor Freight Classification Commodity code.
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