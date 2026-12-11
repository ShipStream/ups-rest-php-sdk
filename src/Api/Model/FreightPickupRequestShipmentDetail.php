<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestShipmentDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The presence of the tag HazmatIndicator indicates that the commodity is of type dangerous goods.
     * Required if one or more commodities within the shipment is hazardous.
     *
     * @var string
     */
    public string $hazmatIndicator;
    /**
     * PackagingType Container.
     *
     * @var ShipmentDetailPackagingType
     */
    public ShipmentDetailPackagingType $packagingType;
    /**
     * Number of pieces.
     *
     * @var string
     */
    public string $numberOfPieces;
    /**
     * Description of the line item.
     *
     * @var string
     */
    public string $descriptionOfCommodity;
    /**
     * Weight Container.
     *
     * @var ShipmentDetailWeight
     */
    public ShipmentDetailWeight $weight;
    public function definedProperties(): array
    {
        return ['hazmatIndicator' => 'HazmatIndicator', 'packagingType' => 'PackagingType', 'numberOfPieces' => 'NumberOfPieces', 'descriptionOfCommodity' => 'DescriptionOfCommodity', 'weight' => 'Weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The presence of the tag HazmatIndicator indicates that the commodity is of type dangerous goods.
     * Required if one or more commodities within the shipment is hazardous.
     *
     * @return string
     */
    public function getHazmatIndicator(): string
    {
        return $this->hazmatIndicator;
    }
    /**
     * The presence of the tag HazmatIndicator indicates that the commodity is of type dangerous goods.
     * Required if one or more commodities within the shipment is hazardous.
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
     * PackagingType Container.
     *
     * @return ShipmentDetailPackagingType
     */
    public function getPackagingType(): ShipmentDetailPackagingType
    {
        return $this->packagingType;
    }
    /**
     * PackagingType Container.
     *
     * @param ShipmentDetailPackagingType $packagingType
     *
     * @return self
     */
    public function setPackagingType(ShipmentDetailPackagingType $packagingType): self
    {
        $this->packagingType = $packagingType;
        return $this;
    }
    /**
     * Number of pieces.
     *
     * @return string
     */
    public function getNumberOfPieces(): string
    {
        return $this->numberOfPieces;
    }
    /**
     * Number of pieces.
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
     * Description of the line item.
     *
     * @return string
     */
    public function getDescriptionOfCommodity(): string
    {
        return $this->descriptionOfCommodity;
    }
    /**
     * Description of the line item.
     *
     * @param string $descriptionOfCommodity
     *
     * @return self
     */
    public function setDescriptionOfCommodity(string $descriptionOfCommodity): self
    {
        $this->descriptionOfCommodity = $descriptionOfCommodity;
        return $this;
    }
    /**
     * Weight Container.
     *
     * @return ShipmentDetailWeight
     */
    public function getWeight(): ShipmentDetailWeight
    {
        return $this->weight;
    }
    /**
     * Weight Container.
     *
     * @param ShipmentDetailWeight $weight
     *
     * @return self
     */
    public function setWeight(ShipmentDetailWeight $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}