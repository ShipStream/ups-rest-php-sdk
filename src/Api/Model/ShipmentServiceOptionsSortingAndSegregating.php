<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsSortingAndSegregating implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Quantity of units to be sorted/segregated.
     *
     * @var string
     */
    public string $quantity;
    public function definedProperties(): array
    {
        return ['quantity' => 'Quantity'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Quantity of units to be sorted/segregated.
     *
     * @return string
     */
    public function getQuantity(): string
    {
        return $this->quantity;
    }
    /**
     * Quantity of units to be sorted/segregated.
     *
     * @param string $quantity
     *
     * @return self
     */
    public function setQuantity(string $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }
}