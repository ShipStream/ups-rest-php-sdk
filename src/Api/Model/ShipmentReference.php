<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentReference implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Reference Number Container.
     *
     * @var ReferenceNumber
     */
    public ReferenceNumber $number;
    /**
     * The presence of the tag BarCodeIndicator indicates that the reference at index 1 is bar-coded.
     *
     * @var string
     */
    public string $barCodeIndicator;
    /**
     * Number of cartons attached to this reference.
     * Strongly recommended for ground services.
     *
     * @var string
     */
    public string $numberOfCartons;
    /**
     * Reference Weight Container.
     * Strongly recommended for ground services.Ignored for air services.
     *
     * @var ReferenceWeight
     */
    public ReferenceWeight $weight;
    public function definedProperties(): array
    {
        return ['number' => 'Number', 'barCodeIndicator' => 'BarCodeIndicator', 'numberOfCartons' => 'NumberOfCartons', 'weight' => 'Weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Reference Number Container.
     *
     * @return ReferenceNumber
     */
    public function getNumber(): ReferenceNumber
    {
        return $this->number;
    }
    /**
     * Reference Number Container.
     *
     * @param ReferenceNumber $number
     *
     * @return self
     */
    public function setNumber(ReferenceNumber $number): self
    {
        $this->number = $number;
        return $this;
    }
    /**
     * The presence of the tag BarCodeIndicator indicates that the reference at index 1 is bar-coded.
     *
     * @return string
     */
    public function getBarCodeIndicator(): string
    {
        return $this->barCodeIndicator;
    }
    /**
     * The presence of the tag BarCodeIndicator indicates that the reference at index 1 is bar-coded.
     *
     * @param string $barCodeIndicator
     *
     * @return self
     */
    public function setBarCodeIndicator(string $barCodeIndicator): self
    {
        $this->barCodeIndicator = $barCodeIndicator;
        return $this;
    }
    /**
     * Number of cartons attached to this reference.
     * Strongly recommended for ground services.
     *
     * @return string
     */
    public function getNumberOfCartons(): string
    {
        return $this->numberOfCartons;
    }
    /**
     * Number of cartons attached to this reference.
     * Strongly recommended for ground services.
     *
     * @param string $numberOfCartons
     *
     * @return self
     */
    public function setNumberOfCartons(string $numberOfCartons): self
    {
        $this->numberOfCartons = $numberOfCartons;
        return $this;
    }
    /**
     * Reference Weight Container.
     * Strongly recommended for ground services.Ignored for air services.
     *
     * @return ReferenceWeight
     */
    public function getWeight(): ReferenceWeight
    {
        return $this->weight;
    }
    /**
     * Reference Weight Container.
     * Strongly recommended for ground services.Ignored for air services.
     *
     * @param ReferenceWeight $weight
     *
     * @return self
     */
    public function setWeight(ReferenceWeight $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}