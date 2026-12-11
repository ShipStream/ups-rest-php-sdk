<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackingListHandlingUnit implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<HandlingUnitCommodity>
     */
    public array $commodity;
    /**
     * Special instructions or special memo.
     *
     * @var string
     */
    public string $specialInstructions;
    /**
     * Total number of pieces.
     *
     * @var string
     */
    public string $totalNumberOfPieces;
    /**
     * Total weight of all the commodities.
     *
     * @var string
     */
    public string $totalWeight;
    /**
     * UnitOfMeasurement Container.
     *
     * @var HandlingUnitUnitOfMeasurement
     */
    public HandlingUnitUnitOfMeasurement $unitOfMeasurement;
    /**
     * Currency code. This value applies to the unit price of all the commodities.
     *
     * @var string
     */
    public string $currencyCode;
    public function definedProperties(): array
    {
        return ['commodity' => 'Commodity', 'specialInstructions' => 'SpecialInstructions', 'totalNumberOfPieces' => 'TotalNumberOfPieces', 'totalWeight' => 'TotalWeight', 'unitOfMeasurement' => 'UnitOfMeasurement', 'currencyCode' => 'CurrencyCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<HandlingUnitCommodity>
     */
    public function getCommodity(): array
    {
        return $this->commodity;
    }
    /**
     * @param list<HandlingUnitCommodity> $commodity
     *
     * @return self
     */
    public function setCommodity(array $commodity): self
    {
        $this->commodity = $commodity;
        return $this;
    }
    /**
     * Special instructions or special memo.
     *
     * @return string
     */
    public function getSpecialInstructions(): string
    {
        return $this->specialInstructions;
    }
    /**
     * Special instructions or special memo.
     *
     * @param string $specialInstructions
     *
     * @return self
     */
    public function setSpecialInstructions(string $specialInstructions): self
    {
        $this->specialInstructions = $specialInstructions;
        return $this;
    }
    /**
     * Total number of pieces.
     *
     * @return string
     */
    public function getTotalNumberOfPieces(): string
    {
        return $this->totalNumberOfPieces;
    }
    /**
     * Total number of pieces.
     *
     * @param string $totalNumberOfPieces
     *
     * @return self
     */
    public function setTotalNumberOfPieces(string $totalNumberOfPieces): self
    {
        $this->totalNumberOfPieces = $totalNumberOfPieces;
        return $this;
    }
    /**
     * Total weight of all the commodities.
     *
     * @return string
     */
    public function getTotalWeight(): string
    {
        return $this->totalWeight;
    }
    /**
     * Total weight of all the commodities.
     *
     * @param string $totalWeight
     *
     * @return self
     */
    public function setTotalWeight(string $totalWeight): self
    {
        $this->totalWeight = $totalWeight;
        return $this;
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @return HandlingUnitUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): HandlingUnitUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @param HandlingUnitUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(HandlingUnitUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * Currency code. This value applies to the unit price of all the commodities.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Currency code. This value applies to the unit price of all the commodities.
     *
     * @param string $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(string $currencyCode): self
    {
        $this->currencyCode = $currencyCode;
        return $this;
    }
}